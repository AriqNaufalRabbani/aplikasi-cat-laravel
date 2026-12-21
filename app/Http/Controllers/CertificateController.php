<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = ExamAttempt::query()
            ->with(['module.kategoriRef'])
            ->where('user_id', $request->user()->id)
            ->whereNotNull('finished_at')
            ->where('score', '>=', ExamAttempt::PASSING_SCORE)
            ->orderByDesc('finished_at')
            ->get();

        return view('certificates.index', compact('certificates'));
    }

    public function show(Request $request, ExamAttempt $attempt): View
    {
        $user = $request->user();

        if (! $user->isAdmin() && $attempt->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $attempt->isPassed()) {
            abort(404, 'Sertifikat hanya tersedia untuk ujian yang lulus.');
        }

        $attempt->load(['user', 'module.kategoriRef']);

        $certNumber = 'CERT-CAT-' . $attempt->finished_at->format('Ym') . '-' . strtoupper(substr($attempt->id, 0, 8));

        return view('certificates.show', compact('attempt', 'certNumber'));
    }
}
