<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use App\Models\Kategori;
use App\Models\Module;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->pesertaDashboard($user);
    }

    protected function pesertaDashboard(User $user): View
    {
        $modules = Module::query()
            ->with('kategoriRef')
            ->withCount(['questions' => fn ($q) => $q->where('aktif', 'Y')])
            ->where('aktif', 'Y')
            ->orderBy('kategori')
            ->orderBy('module')
            ->get();

        $attemptsByModule = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->orderByDesc('crtdt')
            ->get()
            ->groupBy('module_id');

        $modules->transform(function (Module $module) use ($attemptsByModule) {
            $latest = $attemptsByModule->get($module->id)?->first();
            $module->latest_attempt = $latest;

            if ($latest && $latest->isFinished()) {
                $module->status_ujian = 100;
                $module->status_label = 'Selesai';
            } elseif ($latest) {
                $answeredCount = $latest->examAnswers()->count();
                $totalQ = max(1, (int) ($latest->total_question ?: $module->questions_count));
                $module->status_ujian = min(99, (int) round(($answeredCount / $totalQ) * 100));
                $module->status_label = 'Berlangsung';
            } else {
                $module->status_ujian = 0;
                $module->status_label = 'Belum dimulai';
            }

            return $module;
        });

        $finishedAttempts = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->get();

        $stats = [
            'modul_selesai' => $finishedAttempts->pluck('module_id')->unique()->count(),
            'rata_rata_nilai' => $finishedAttempts->count() > 0
                ? (int) round($finishedAttempts->avg('score'))
                : 0,
            'sertifikat_diterima' => $finishedAttempts->where('score', '>=', ExamAttempt::PASSING_SCORE)->count(),
            'modul_tersedia' => $modules->count(),
        ];

        return view('dashboard.peserta', compact('modules', 'stats'));
    }

    protected function adminDashboard(): View
    {
        $totalPeserta = User::query()->whereRaw("LOWER(role) = 'peserta'")->where('aktif', 'Y')->count();
        $totalModul = Module::query()->where('aktif', 'Y')->count();
        $totalSoal = Question::query()->where('aktif', 'Y')->count();
        $totalKategori = Kategori::query()->where('aktif', 'Y')->count();

        $finishedAttempts = ExamAttempt::query()->whereNotNull('finished_at');
        $totalUjianSelesai = (clone $finishedAttempts)->count();
        $rataRataNilai = $totalUjianSelesai > 0 ? round((clone $finishedAttempts)->avg('score'), 1) : 0;
        $totalLulus = (clone $finishedAttempts)->where('score', '>=', ExamAttempt::PASSING_SCORE)->count();
        $tingkatKelulusan = $totalUjianSelesai > 0 ? round(($totalLulus / $totalUjianSelesai) * 100, 1) : 0;

        $recentAttempts = ExamAttempt::query()
            ->with(['user', 'module'])
            ->whereNotNull('finished_at')
            ->orderByDesc('finished_at')
            ->limit(10)
            ->get();

        $moduleStats = Module::query()
            ->with('kategoriRef')
            ->withCount([
                'questions' => fn ($q) => $q->where('aktif', 'Y'),
                'examAttempts as finished_attempts_count' => fn ($q) => $q->whereNotNull('finished_at'),
            ])
            ->withAvg(['examAttempts as avg_score' => fn ($q) => $q->whereNotNull('finished_at')], 'score')
            ->orderByDesc('crtdt')
            ->get();

        $stats = [
            'total_peserta' => $totalPeserta,
            'total_modul' => $totalModul,
            'total_soal' => $totalSoal,
            'total_kategori' => $totalKategori,
            'total_ujian_selesai' => $totalUjianSelesai,
            'rata_rata_nilai' => $rataRataNilai,
            'tingkat_kelulusan' => $tingkatKelulusan,
        ];

        return view('dashboard.admin', compact('stats', 'recentAttempts', 'moduleStats'));
    }
}
