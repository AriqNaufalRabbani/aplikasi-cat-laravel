<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Module;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);
        $attempts = $query->orderByDesc('finished_at')->orderByDesc('crtdt')->get();
        $modules = Module::query()->orderBy('module')->get();

        $summary = [
            'total' => $attempts->count(),
            'lulus' => $attempts->filter(fn ($a) => $a->isPassed())->count(),
            'tidak_lulus' => $attempts->filter(fn ($a) => $a->isFinished() && ! $a->isPassed())->count(),
            'avg_score' => $attempts->count() > 0 ? round($attempts->avg('score'), 1) : 0,
        ];

        return view('admin.results.index', compact('attempts', 'modules', 'summary'));
    }

    public function show(ExamAttempt $attempt): View
    {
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

    public function destroy(ExamAttempt $attempt): RedirectResponse
    {
        DB::transaction(function () use ($attempt) {
            ExamAnswer::where('attempt_id', $attempt->id)->delete();
            $attempt->delete();
        });

        return redirect()->route('admin.results.index')
            ->with('success', 'Data hasil ujian berhasil dihapus (peserta dapat mengulang ujian).');
    }

    public function export(Request $request): StreamedResponse
    {
        $attempts = $this->filteredQuery($request)
            ->orderByDesc('finished_at')
            ->get();

        $filename = 'rekap-hasil-cat-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($attempts) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Peserta',
                'Username',
                'Email',
                'Modul Ujian',
                'Kategori',
                'Total Soal',
                'Benar',
                'Salah',
                'Skor',
                'Status',
                'Waktu Mulai',
                'Waktu Selesai',
            ]);

            foreach ($attempts as $idx => $att) {
                fputcsv($handle, [
                    $idx + 1,
                    $att->user?->fullname ?? '-',
                    $att->user?->username ?? '-',
                    $att->user?->email ?? '-',
                    $att->module?->module ?? '-',
                    $att->module?->kategori ?? '-',
                    $att->total_question,
                    $att->correct_count,
                    $att->wrong_count,
                    $att->score,
                    $att->isPassed() ? 'LULUS' : 'TIDAK LULUS',
                    $att->crtdt?->format('Y-m-d H:i:s'),
                    $att->finished_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function filteredQuery(Request $request)
    {
        $query = ExamAttempt::query()
            ->with(['user', 'module.kategoriRef'])
            ->whereNotNull('finished_at');

        if ($moduleId = $request->query('module_id')) {
            $query->where('module_id', $moduleId);
        }

        if ($status = $request->query('status')) {
            if ($status === 'lulus') {
                $query->where('score', '>=', ExamAttempt::PASSING_SCORE);
            } elseif ($status === 'tidak_lulus') {
                $query->where('score', '<', ExamAttempt::PASSING_SCORE);
            }
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'ilike', "%{$search}%")
                  ->orWhere('username', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        return $query;
    }
}
