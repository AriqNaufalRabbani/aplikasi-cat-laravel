<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Kategori;
use App\Models\Module;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Module::query()
            ->with('kategoriRef')
            ->withCount(['questions' => fn ($q) => $q->where('aktif', 'Y')]);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('module', 'ilike', "%{$search}%")
                  ->orWhere('descr', 'ilike', "%{$search}%");
            });
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        $modules = $query->orderByDesc('crtdt')->get();
        $categories = Kategori::query()->where('aktif', 'Y')->orderBy('name')->get();

        return view('admin.modules.index', compact('modules', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'module' => ['required', 'string', 'max:100'],
            'descr' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'integer', 'min:1', 'max:360'],
            'icon' => ['required', 'string', 'max:50'],
            'aktif' => ['required', 'in:Y,N'],
        ]);

        Module::create([
            'id' => (string) Str::uuid(),
            'module' => $data['module'],
            'descr' => $data['descr'] ?? '',
            'kategori' => $data['kategori'],
            'durasi' => $data['durasi'],
            'icon' => $data['icon'],
            'aktif' => $data['aktif'],
            'crtby' => $request->user()->username,
        ]);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    public function update(Request $request, Module $module): RedirectResponse
    {
        $data = $request->validate([
            'module' => ['required', 'string', 'max:100'],
            'descr' => ['nullable', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'integer', 'min:1', 'max:360'],
            'icon' => ['required', 'string', 'max:50'],
            'aktif' => ['required', 'in:Y,N'],
        ]);

        $module->update([
            'module' => $data['module'],
            'descr' => $data['descr'] ?? '',
            'kategori' => $data['kategori'],
            'durasi' => $data['durasi'],
            'icon' => $data['icon'],
            'aktif' => $data['aktif'],
            'updby' => $request->user()->username,
        ]);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(Module $module): RedirectResponse
    {
        DB::transaction(function () use ($module) {
            $questionIds = $module->questions()->pluck('id');
            if ($questionIds->isNotEmpty()) {
                Answer::whereIn('id_question', $questionIds)->delete();
            }
            $module->questions()->delete();
            $module->delete();
        });

        return redirect()->route('admin.modules.index')
            ->with('success', 'Modul beserta seluruh soalnya berhasil dihapus.');
    }

    public function questions(Module $module): View
    {
        $module->load(['questions.answers', 'kategoriRef']);

        return view('admin.modules.questions', compact('module'));
    }

    public function saveQuestions(Request $request, Module $module): JsonResponse
    {
        $payload = $request->validate([
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.id' => ['nullable', 'string'],
            'questions.*.question' => ['required', 'string', 'max:200'],
            'questions.*.correct_index' => ['required', 'integer', 'min:0'],
            'questions.*.answers' => ['required', 'array', 'min:2'],
            'questions.*.answers.*.id' => ['nullable', 'string'],
            'questions.*.answers.*.answer' => ['required', 'string', 'max:200'],
        ]);

        $username = $request->user()->username;

        DB::transaction(function () use ($payload, $module, $username) {
            $existingQuestionIds = $module->questions()->pluck('id')->all();
            $keptQuestionIds = [];

            foreach ($payload['questions'] as $qIdx => $qData) {
                $qId = (! empty($qData['id']) && Str::isUuid($qData['id']))
                    ? $qData['id']
                    : (string) Str::uuid();

                $keptQuestionIds[] = $qId;

                $answerRows = [];
                $keyAnswerId = null;

                foreach ($qData['answers'] as $aIdx => $aData) {
                    $aId = (! empty($aData['id']) && Str::isUuid($aData['id']))
                        ? $aData['id']
                        : (string) Str::uuid();

                    if ($aIdx === (int) $qData['correct_index']) {
                        $keyAnswerId = $aId;
                    }

                    $answerRows[] = [
                        'id' => $aId,
                        'id_question' => $qId,
                        'answer' => trim($aData['answer']),
                        'seqno' => $aIdx + 1,
                        'aktif' => 'Y',
                    ];
                }

                if (! $keyAnswerId && ! empty($answerRows)) {
                    $keyAnswerId = $answerRows[0]['id'];
                }

                Question::updateOrCreate(
                    ['id' => $qId],
                    [
                        'id_module' => $module->id,
                        'question' => trim($qData['question']),
                        'seqno' => $qIdx + 1,
                        'key_answer' => $keyAnswerId,
                        'aktif' => 'Y',
                        'crtby' => $username,
                        'updby' => $username,
                    ]
                );

                $keptAnswerIds = collect($answerRows)->pluck('id')->all();
                Answer::where('id_question', $qId)->whereNotIn('id', $keptAnswerIds)->delete();

                foreach ($answerRows as $row) {
                    Answer::updateOrCreate(
                        ['id' => $row['id']],
                        [
                            'id_question' => $qId,
                            'answer' => $row['answer'],
                            'seqno' => $row['seqno'],
                            'aktif' => 'Y',
                            'crtby' => $username,
                            'updby' => $username,
                        ]
                    );
                }
            }

            $deletedQuestionIds = array_diff($existingQuestionIds, $keptQuestionIds);
            if (! empty($deletedQuestionIds)) {
                Answer::whereIn('id_question', $deletedQuestionIds)->delete();
                Question::whereIn('id', $deletedQuestionIds)->delete();
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Bank soal berhasil disimpan.',
        ]);
    }
}
