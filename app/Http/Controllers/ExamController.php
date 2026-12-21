<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Module;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function start(Request $request, Module $module): View|RedirectResponse
    {
        $user = $request->user();

        if ($module->aktif !== 'Y') {
            return redirect()->route('dashboard')->with('error', 'Modul ujian tidak aktif.');
        }

        $questions = Question::query()
            ->with(['answers' => fn ($q) => $q->where('aktif', 'Y')->orderBy('seqno')])
            ->where('id_module', $module->id)
            ->where('aktif', 'Y')
            ->orderBy('seqno')
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Modul ini belum memiliki soal ujian.');
        }

        $existingFinished = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->whereNotNull('finished_at')
            ->orderByDesc('finished_at')
            ->first();

        if ($existingFinished) {
            return redirect()->route('exam.result', $existingFinished->id)
                ->with('success', 'Anda sudah menyelesaikan ujian untuk modul ini.');
        }

        $attempt = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->whereNull('finished_at')
            ->orderByDesc('crtdt')
            ->first();

        if (! $attempt) {
            $attempt = ExamAttempt::create([
                'id' => (string) Str::uuid(),
                'user_id' => $user->id,
                'module_id' => $module->id,
                'total_question' => $questions->count(),
                'correct_count' => 0,
                'wrong_count' => 0,
                'score' => 0,
                'crtdt' => now(),
                'finished_at' => null,
            ]);
        }

        $deadline = $attempt->crtdt->copy()->addMinutes((int) $module->durasi);
        $remainingSeconds = (int) now()->diffInSeconds($deadline, false);

        if ($remainingSeconds <= 0) {
            $this->finalizeAttempt($attempt);

            return redirect()->route('exam.result', $attempt->id)
                ->with('error', 'Waktu ujian telah habis. Jawaban Anda otomatis dikumpulkan.');
        }

        $savedAnswers = ExamAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->pluck('answer_id', 'question_id')
            ->toArray();

        $questionsPayload = $questions->values()->map(fn (Question $q, int $idx) => [
            'number' => $idx + 1,
            'id' => $q->id,
            'question' => $q->question,
            'answers' => $q->answers->values()->map(fn (Answer $a, int $aIdx) => [
                'id' => $a->id,
                'label' => chr(65 + $aIdx),
                'answer' => $a->answer,
            ])->all(),
        ])->all();

        return view('exam.take', compact(
            'module',
            'attempt',
            'questionsPayload',
            'savedAnswers',
            'remainingSeconds'
        ));
    }

    public function saveAnswer(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if ($attempt->isFinished()) {
            return response()->json(['message' => 'Ujian sudah selesai.'], 422);
        }

        $data = $request->validate([
            'question_id' => ['required', 'uuid'],
            'answer_id' => ['required', 'uuid'],
        ]);

        $question = Question::query()
            ->where('id', $data['question_id'])
            ->where('id_module', $attempt->module_id)
            ->firstOrFail();

        $answer = Answer::query()
            ->where('id', $data['answer_id'])
            ->where('id_question', $question->id)
            ->firstOrFail();

        $isCorrect = $question->key_answer === $answer->id;

        ExamAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],
            [
                'answer_id' => $answer->id,
                'is_correct' => $isCorrect,
                'score' => $isCorrect ? 1 : 0,
                'crtdt' => now(),
            ]
        );

        $answeredCount = ExamAnswer::where('attempt_id', $attempt->id)->count();

        return response()->json([
            'status' => 'saved',
            'answered_count' => $answeredCount,
        ]);
    }

    public function submit(Request $request, ExamAttempt $attempt): JsonResponse
    {
        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if (! $attempt->isFinished()) {
            $this->finalizeAttempt($attempt);
        }

        return response()->json([
            'status' => 'submitted',
            'redirect_url' => route('exam.result', $attempt->id),
        ]);
    }

    public function result(Request $request, ExamAttempt $attempt): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && $attempt->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $attempt->isFinished()) {
            return redirect()->route('exam.start', $attempt->module_id);
        }

        $attempt->load(['user', 'module.kategoriRef']);

        $questions = Question::query()
            ->with(['answers' => fn ($q) => $q->where('aktif', 'Y')->orderBy('seqno')])
            ->where('id_module', $attempt->module_id)
            ->where('aktif', 'Y')
            ->orderBy('seqno')
            ->get();

        $userAnswers = ExamAnswer::query()
            ->where('attempt_id', $attempt->id)
            ->get()
            ->keyBy('question_id');

        return view('exam.result', compact('attempt', 'questions', 'userAnswers'));
    }

    public function history(Request $request): View
    {
        $attempts = ExamAttempt::query()
            ->with(['module.kategoriRef'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('crtdt')
            ->get();

        return view('exam.history', compact('attempts'));
    }

    protected function finalizeAttempt(ExamAttempt $attempt): void
    {
        DB::transaction(function () use ($attempt) {
            $totalQuestions = Question::query()
                ->where('id_module', $attempt->module_id)
                ->where('aktif', 'Y')
                ->count();

            $correctCount = ExamAnswer::query()
                ->where('attempt_id', $attempt->id)
                ->where('is_correct', true)
                ->count();

            $wrongCount = max(0, $totalQuestions - $correctCount);
            $score = $totalQuestions > 0
                ? (int) round(($correctCount / $totalQuestions) * 100)
                : 0;

            $attempt->update([
                'total_question' => $totalQuestions,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'score' => $score,
                'finished_at' => now(),
            ]);
        });
    }
}
