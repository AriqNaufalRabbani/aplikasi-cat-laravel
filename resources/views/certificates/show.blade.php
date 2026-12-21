<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sertifikat — {{ $attempt->user?->fullname }}</title>
<link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
    @page { size: A4 landscape; margin: 10mm; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #e2e8f0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 24px;
    }
    .actions {
        margin-bottom: 18px;
        display: flex;
        gap: 10px;
    }
    .btn {
        padding: 10px 20px; border-radius: 10px; border: none; font-weight: 700;
        font-size: 14px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-print { background: #1e3a8a; color: #fff; }
    .btn-back { background: #fff; color: #334155; border: 1px solid #cbd5e1; }
    .cert {
        width: 100%; max-width: 1040px; min-height: 680px;
        background: #fff;
        border: 14px solid #1e3a8a;
        outline: 3px solid #d97706;
        outline-offset: -22px;
        padding: 48px 64px;
        position: relative;
        box-shadow: 0 20px 50px rgba(15, 23, 42, .18);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: center;
    }
    .cert-header { display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .cert-logo { width: 68px; height: 68px; border-radius: 14px; object-fit: cover; border: 2px solid #dbeafe; }
    .org-name { font-size: 14px; font-weight: 800; letter-spacing: 2.5px; color: #1e3a8a; text-transform: uppercase; }
    .cert-title { font-family: 'Playfair Display', serif; font-size: 46px; font-weight: 800; color: #0f172a; letter-spacing: 2px; margin-top: 8px; }
    .cert-num { font-size: 12px; color: #64748b; font-weight: 600; letter-spacing: 1px; }
    .cert-body { margin: 26px 0; }
    .presented { font-size: 14px; color: #475569; margin-bottom: 10px; }
    .recipient {
        font-family: 'Playfair Display', serif; font-size: 38px; font-weight: 700; color: #1e3a8a;
        border-bottom: 2px solid #d97706; display: inline-block; padding: 0 32px 6px; margin-bottom: 18px;
    }
    .desc { font-size: 15px; color: #334155; line-height: 1.7; max-width: 720px; margin: 0 auto; }
    .module-name { font-size: 20px; font-weight: 800; color: #0f172a; margin: 10px 0; }
    .score-pill {
        display: inline-block; margin-top: 12px; padding: 8px 22px; border-radius: 999px;
        background: #dcfce7; color: #15803d; font-weight: 800; font-size: 14px; border: 1px solid #86efac;
    }
    .cert-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 28px; padding-top: 16px; }
    .sign-box { text-align: center; min-width: 220px; }
    .sign-line { border-top: 1.5px solid #334155; margin-top: 52px; padding-top: 6px; font-weight: 700; font-size: 13px; color: #0f172a; }
    .sign-role { font-size: 11px; color: #64748b; }
    @media print {
        body { background: #fff; padding: 0; }
        .actions { display: none; }
        .cert { box-shadow: none; max-width: none; height: 100vh; }
    }
</style>
</head>
<body>
    <div class="actions">
        <a href="{{ url()->previous() }}" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <button type="button" class="btn btn-print" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak / Simpan PDF</button>
    </div>

    <div class="cert">
        <div class="cert-header">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="cert-logo">
            <div class="org-name">Perumda Tirta Benteng Kota Tangerang</div>
            <div class="cert-title">SERTIFIKAT KELULUSAN</div>
            <div class="cert-num">Nomor: {{ $certNumber }}</div>
        </div>

        <div class="cert-body">
            <div class="presented">Diberikan dengan bangga kepada:</div>
            <div class="recipient">{{ $attempt->user?->fullname }}</div>
            <div class="desc">
                Telah berhasil menyelesaikan dan dinyatakan <strong>LULUS</strong> dalam pelaksanaan
                Computer Assisted Test (CAT) pada modul:
            </div>
            <div class="module-name">{{ $attempt->module?->module }}</div>
            <div class="score-pill">
                <i class="fa-solid fa-award"></i>
                Nilai Akhir: {{ $attempt->score }} / 100 ({{ $attempt->correct_count }}/{{ $attempt->total_question }} Benar)
            </div>
        </div>

        <div class="cert-footer">
            <div class="sign-box">
                <div style="font-size:12px;color:#475569;">Tangerang, {{ $attempt->finished_at?->translatedFormat('d F Y') }}</div>
                <div class="sign-line">Panitia Pelaksana CAT</div>
                <div class="sign-role">Perumda Tirta Benteng Kota Tangerang</div>
            </div>
            <div style="font-size:11px;color:#94a3b8;">
                Terverifikasi Digital · Sistem CAT PostgreSQL<br>
                ID Attempt: {{ substr($attempt->id, 0, 13) }}
            </div>
            <div class="sign-box">
                <div style="font-size:12px;color:#475569;">Mengetahui,</div>
                <div class="sign-line">Bagian SDM &amp; Umum</div>
                <div class="sign-role">Perumda Tirta Benteng Kota Tangerang</div>
            </div>
        </div>
    </div>
</body>
</html>
