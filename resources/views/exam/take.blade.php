<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>Ujian CAT — {{ $module->module }}</title>
<link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"/>

<style>
:root{
  --blue-dark:#1e3a8a; --blue-main:#2563eb; --blue-mid:#3b82f6;
  --blue-pale:#dbeafe; --blue-bg:#eff6ff; --cyan:#06b6d4;
  --white:#ffffff; --text:#1e293b; --text2:#475569; --muted:#94a3b8;
  --border:#bfdbfe; --border2:#e2e8f0;
  --green:#16a34a; --green-pale:#dcfce7;
  --amber:#d97706; --amber-pale:#fef3c7;
  --red:#dc2626; --red-pale:#fee2e2;
  --shadow:0 1px 4px rgba(37,99,235,.08),0 4px 16px rgba(37,99,235,.06);
  --radius:14px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:var(--blue-bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column}

.topbar{
  background:var(--white);border-bottom:1.5px solid var(--border);
  padding:0 24px;height:64px;display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:100;box-shadow:0 2px 12px rgba(37,99,235,.07);gap:12px;
}
.top-left{display:flex;align-items:center;gap:12px;min-width:0}
.top-logo{width:38px;height:38px;border-radius:10px;overflow:hidden;border:1.5px solid var(--border);flex-shrink:0}
.top-logo img{width:100%;height:100%;object-fit:cover}
.top-title{font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:.95rem;color:var(--blue-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.top-sub{font-size:.75rem;color:var(--muted);font-weight:500}

.timer-pill{
  display:flex;align-items:center;gap:8px;background:var(--blue-pale);
  border:1.5px solid var(--border);border-radius:999px;padding:7px 20px;flex-shrink:0;
}
.timer-val{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:800;color:var(--blue-dark);letter-spacing:1px}
.timer-val.warn{color:var(--amber);animation:blink 1s ease-in-out infinite}
.timer-val.danger{color:var(--red);animation:blink .6s ease-in-out infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.45}}

.btn-submit-top{
  display:flex;align-items:center;gap:8px;padding:10px 20px;border:none;border-radius:10px;
  background:linear-gradient(135deg,var(--blue-dark),var(--blue-main));color:#fff;
  font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.86rem;cursor:pointer;
  box-shadow:0 4px 14px rgba(37,99,235,.3);transition:all .15s;flex-shrink:0;
}
.btn-submit-top:hover{filter:brightness(1.08);transform:translateY(-1px)}

.layout{display:flex;flex:1;max-width:1280px;margin:0 auto;width:100%;padding:24px 20px;gap:20px}
.q-area{flex:1;min-width:0;display:flex;flex-direction:column;gap:16px}

.q-meta{background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);padding:16px 22px;box-shadow:var(--shadow)}
.q-meta-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;flex-wrap:wrap;gap:8px}
.q-counter{font-family:'Plus Jakarta Sans',sans-serif;font-size:.9rem;font-weight:600;color:var(--text2)}
.q-counter strong{font-size:1.2rem;color:var(--blue-main);font-weight:800}
.q-status-chips{display:flex;gap:8px}
.chip{display:flex;align-items:center;gap:5px;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700}
.chip-green{background:var(--green-pale);color:var(--green)}
.chip-amber{background:var(--amber-pale);color:var(--amber)}
.prog-bar-wrap{height:7px;background:var(--blue-pale);border-radius:999px;overflow:hidden}
.prog-bar{height:100%;background:linear-gradient(90deg,var(--blue-main),var(--cyan));border-radius:999px;transition:width .35s ease;width:0%}

.q-card{background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);padding:28px;box-shadow:var(--shadow);flex:1}
.q-head-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:8px}
.q-num-badge{display:inline-flex;align-items:center;gap:6px;background:var(--blue-pale);color:var(--blue-main);border-radius:8px;padding:5px 12px;font-size:.78rem;font-weight:700}
.btn-flag{
  display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:8px;
  border:1.5px solid var(--border2);background:var(--white);color:var(--text2);
  font-size:.78rem;font-weight:700;cursor:pointer;transition:all .15s;
}
.btn-flag.flagged{background:var(--amber-pale);border-color:#fbbf24;color:var(--amber)}
.q-text{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:700;color:var(--text);line-height:1.55;margin-bottom:22px}

.options{display:flex;flex-direction:column;gap:10px}
.opt{
  display:flex;align-items:center;gap:14px;padding:14px 18px;border:2px solid var(--border2);
  border-radius:12px;background:var(--blue-bg);cursor:pointer;transition:all .16s ease;user-select:none;
}
.opt:hover{border-color:var(--blue-mid);background:var(--blue-pale);transform:translateX(3px)}
.opt.selected{border-color:var(--blue-main);background:linear-gradient(135deg,var(--blue-pale),#e0f2fe);box-shadow:0 0 0 3px rgba(37,99,235,.1);transform:translateX(4px)}
.opt-key{
  width:36px;height:36px;flex-shrink:0;border-radius:9px;border:2px solid var(--border2);background:var(--white);
  display:grid;place-items:center;font-family:'Plus Jakarta Sans',sans-serif;font-size:.88rem;font-weight:800;color:var(--text2);
}
.opt.selected .opt-key{background:linear-gradient(135deg,var(--blue-main),var(--cyan));border-color:transparent;color:#fff}
.opt-text{font-size:.95rem;font-weight:500;color:var(--text);flex:1}
.opt.selected .opt-text{color:var(--blue-dark);font-weight:700}
.opt-check{color:var(--blue-main);opacity:0;transition:opacity .15s}
.opt.selected .opt-check{opacity:1}

.saved-toast{
  display:none;align-items:center;gap:7px;background:var(--green-pale);border:1px solid #86efac;
  border-radius:8px;padding:8px 14px;font-size:.8rem;font-weight:700;color:var(--green);margin-top:14px;
}
.saved-toast.show{display:flex}

.q-nav{display:flex;justify-content:space-between;align-items:center;gap:12px}
.btn-nav{
  display:flex;align-items:center;gap:8px;padding:12px 24px;border-radius:10px;
  font-family:'Plus Jakarta Sans',sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;border:none;transition:all .15s;
}
.btn-prev{background:var(--white);color:var(--text2);border:2px solid var(--border2)}
.btn-prev:disabled{opacity:.4;cursor:not-allowed}
.btn-next{background:linear-gradient(135deg,var(--blue-main),var(--blue-mid));color:#fff;box-shadow:0 4px 14px rgba(37,99,235,.28)}
.btn-finish{background:linear-gradient(135deg,var(--green),#22c55e);color:#fff;box-shadow:0 4px 14px rgba(22,163,74,.28)}

.sidebar{width:290px;flex-shrink:0;display:flex;flex-direction:column;gap:16px}
.side-card{background:var(--white);border-radius:var(--radius);border:1.5px solid var(--border);padding:20px;box-shadow:var(--shadow)}
.side-title{font-family:'Plus Jakarta Sans',sans-serif;font-size:.75rem;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:var(--blue-dark);margin-bottom:14px}
.stat-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
.stat-box{border-radius:10px;padding:12px 10px;text-align:center}
.stat-box-ans{background:var(--green-pale);border:1.5px solid #86efac;color:var(--green)}
.stat-box-rem{background:var(--amber-pale);border:1.5px solid #fcd34d;color:var(--amber)}
.stat-box-num{font-family:'Plus Jakarta Sans',sans-serif;font-size:1.6rem;font-weight:800;line-height:1}
.stat-box-lbl{font-size:.68rem;font-weight:700;margin-top:3px;text-transform:uppercase}

.legend{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.leg-item{display:flex;align-items:center;gap:5px;font-size:.73rem;font-weight:600;color:var(--text2)}
.leg-dot{width:12px;height:12px;border-radius:4px}
.leg-current{background:var(--blue-main)}
.leg-done{background:var(--green)}
.leg-flag{background:var(--amber)}
.leg-empty{background:var(--border2)}

.num-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:7px}
.num-btn{
  aspect-ratio:1;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:.82rem;font-weight:700;cursor:pointer;transition:all .15s;
  background:var(--blue-pale);color:var(--text2);border:1.5px solid var(--border);
}
.num-btn.answered{background:var(--green-pale);color:var(--green);border-color:#86efac}
.num-btn.flagged{background:var(--amber-pale);color:var(--amber);border-color:#fbbf24}
.num-btn.current{background:linear-gradient(135deg,var(--blue-main),var(--blue-mid));color:#fff;border-color:transparent;transform:scale(1.08)}

@media(max-width:900px){
  .layout{flex-direction:column}
  .sidebar{width:100%}
  .num-grid{grid-template-columns:repeat(8,1fr)}
}
</style>
</head>
<body>

<header class="topbar">
  <div class="top-left">
    <div class="top-logo">
      <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
    </div>
    <div style="min-width:0">
      <div class="top-title">{{ $module->module }}</div>
      <div class="top-sub">{{ auth()->user()->fullname }} · {{ $module->kategori }}</div>
    </div>
  </div>

  <div class="timer-pill">
    <i class="fa-regular fa-clock text-primary"></i>
    <span class="timer-val" id="timer">--:--</span>
  </div>

  <button class="btn-submit-top" onclick="confirmSubmit()">
    <i class="fa-solid fa-paper-plane"></i> Kumpulkan
  </button>
</header>

<div class="layout">
  <div class="q-area">
    <div class="q-meta">
      <div class="q-meta-top">
        <div class="q-counter">Soal <strong id="cur-num">1</strong> / {{ count($questionsPayload) }}</div>
        <div class="q-status-chips">
          <div class="chip chip-green"><i class="fa-solid fa-check"></i> <span id="chip-ans">0</span> Dijawab</div>
          <div class="chip chip-amber"><i class="fa-solid fa-circle-exclamation"></i> <span id="chip-rem">{{ count($questionsPayload) }}</span> Belum</div>
        </div>
      </div>
      <div class="prog-bar-wrap"><div class="prog-bar" id="prog-bar"></div></div>
    </div>

    <div class="q-card">
      <div class="q-head-row">
        <div class="q-num-badge"><i class="fa-solid fa-circle-question"></i> Pertanyaan <span id="q-badge-num">1</span> dari {{ count($questionsPayload) }}</div>
        <button type="button" class="btn-flag" id="btn-flag" onclick="toggleFlag()">
          <i class="fa-solid fa-flag"></i> Ragu-ragu
        </button>
      </div>
      <div class="q-text" id="q-text">Memuat pertanyaan...</div>
      <div class="options" id="opts"></div>
      <div class="saved-toast" id="saved-toast">
        <i class="fa-solid fa-cloud-check"></i> <span id="saved-toast-text">Jawaban tersimpan otomatis</span>
      </div>
    </div>

    <div class="q-nav">
      <button type="button" class="btn-nav btn-prev" id="btn-prev" onclick="navigate(-1)">
        <i class="fa-solid fa-arrow-left"></i> Sebelumnya
      </button>
      <button type="button" class="btn-nav btn-next" id="btn-next" onclick="navigate(1)">
        Selanjutnya <i class="fa-solid fa-arrow-right"></i>
      </button>
    </div>
  </div>

  <div class="sidebar">
    <div class="side-card">
      <div class="side-title">Status Pengerjaan</div>
      <div class="stat-row">
        <div class="stat-box stat-box-ans">
          <div class="stat-box-num" id="s-ans">0</div>
          <div class="stat-box-lbl">Dijawab</div>
        </div>
        <div class="stat-box stat-box-rem">
          <div class="stat-box-num" id="s-rem">{{ count($questionsPayload) }}</div>
          <div class="stat-box-lbl">Belum</div>
        </div>
      </div>
      <div class="legend">
        <div class="leg-item"><div class="leg-dot leg-current"></div>Aktif</div>
        <div class="leg-item"><div class="leg-dot leg-done"></div>Dijawab</div>
        <div class="leg-item"><div class="leg-dot leg-flag"></div>Ragu</div>
        <div class="leg-item"><div class="leg-dot leg-empty"></div>Belum</div>
      </div>
    </div>

    <div class="side-card">
      <div class="side-title">Navigasi Soal</div>
      <div class="num-grid" id="num-grid"></div>
    </div>

    <div class="side-card" style="background:var(--blue-pale);">
      <div style="font-size:.78rem;color:var(--blue-dark);line-height:1.55;">
        <strong><i class="fa-solid fa-shield-halved me-1"></i> Auto-Save Aktif</strong><br>
        Setiap jawaban langsung tersimpan ke server PostgreSQL. Jika koneksi terputus, Anda dapat melanjutkan dari posisi terakhir selama waktu masih tersedia.
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const questions = @json($questionsPayload);
const savedAnswers = @json($savedAnswers); // { question_id: answer_id }
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const saveUrl = "{{ route('exam.save', $attempt->id) }}";
const submitUrl = "{{ route('exam.submit', $attempt->id) }}";

const flaggedSet = new Set();
let current = 0;
let remainingSec = {{ (int) $remainingSeconds }};
let isSubmitting = false;

// Timer
const timerEl = document.getElementById('timer');
function formatTime(sec) {
    const h = Math.floor(sec / 3600);
    const m = Math.floor((sec % 3600) / 60);
    const s = sec % 60;
    if (h > 0) return `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    return `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
}
function tickTimer() {
    timerEl.textContent = formatTime(Math.max(0, remainingSec));
    timerEl.className = 'timer-val' + (remainingSec <= 60 ? ' danger' : remainingSec <= 300 ? ' warn' : '');
    if (remainingSec <= 0) {
        clearInterval(timerInterval);
        doSubmit(true);
        return;
    }
    remainingSec--;
}
tickTimer();
const timerInterval = setInterval(tickTimer, 1000);

function buildGrid() {
    const grid = document.getElementById('num-grid');
    grid.innerHTML = '';
    questions.forEach((q, idx) => {
        const b = document.createElement('button');
        b.type = 'button';
        let cls = 'num-btn';
        if (flaggedSet.has(q.id)) cls += ' flagged';
        else if (savedAnswers[q.id]) cls += ' answered';
        if (idx === current) cls += ' current';
        b.className = cls;
        b.textContent = idx + 1;
        b.onclick = () => { current = idx; renderQ(); };
        grid.appendChild(b);
    });
}

function updateStats() {
    const ansCount = Object.keys(savedAnswers).length;
    const remCount = questions.length - ansCount;
    const pct = Math.round((ansCount / Math.max(1, questions.length)) * 100);
    document.getElementById('chip-ans').textContent = ansCount;
    document.getElementById('chip-rem').textContent = remCount;
    document.getElementById('s-ans').textContent = ansCount;
    document.getElementById('s-rem').textContent = remCount;
    document.getElementById('prog-bar').style.width = pct + '%';
}

function renderQ() {
    const q = questions[current];
    document.getElementById('cur-num').textContent = current + 1;
    document.getElementById('q-badge-num').textContent = current + 1;
    document.getElementById('q-text').textContent = q.question;

    const flagBtn = document.getElementById('btn-flag');
    flagBtn.classList.toggle('flagged', flaggedSet.has(q.id));

    const optsEl = document.getElementById('opts');
    optsEl.innerHTML = '';
    const selectedId = savedAnswers[q.id] || null;

    q.answers.forEach(a => {
        const div = document.createElement('div');
        div.className = 'opt' + (selectedId === a.id ? ' selected' : '');
        div.innerHTML = `
            <div class="opt-key">${a.label}</div>
            <div class="opt-text"></div>
            <i class="fa-solid fa-circle-check opt-check"></i>
        `;
        div.querySelector('.opt-text').textContent = a.answer;
        div.onclick = () => selectAnswer(q.id, a.id);
        optsEl.appendChild(div);
    });

    document.getElementById('btn-prev').disabled = current === 0;
    const nextBtn = document.getElementById('btn-next');
    if (current === questions.length - 1) {
        nextBtn.className = 'btn-nav btn-finish';
        nextBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Kumpulkan Ujian';
        nextBtn.onclick = confirmSubmit;
    } else {
        nextBtn.className = 'btn-nav btn-next';
        nextBtn.innerHTML = 'Selanjutnya <i class="fa-solid fa-arrow-right"></i>';
        nextBtn.onclick = () => navigate(1);
    }

    buildGrid();
    updateStats();
}

let toastTimer = null;
async function selectAnswer(questionId, answerId) {
    savedAnswers[questionId] = answerId;
    renderQ();

    const toast = document.getElementById('saved-toast');
    const toastTxt = document.getElementById('saved-toast-text');
    toastTxt.textContent = 'Menyimpan jawaban...';
    toast.classList.add('show');

    try {
        const resp = await fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ question_id: questionId, answer_id: answerId })
        });
        if (!resp.ok) throw new Error('Gagal menyimpan jawaban');
        toastTxt.textContent = 'Jawaban tersimpan ke server';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 1800);
    } catch (e) {
        toastTxt.textContent = 'Gagal menyimpan — periksa koneksi!';
    }
}

function toggleFlag() {
    const qId = questions[current].id;
    if (flaggedSet.has(qId)) flaggedSet.delete(qId);
    else flaggedSet.add(qId);
    renderQ();
}

function navigate(dir) {
    current = Math.max(0, Math.min(questions.length - 1, current + dir));
    renderQ();
}

function confirmSubmit() {
    const ansCount = Object.keys(savedAnswers).length;
    const remCount = questions.length - ansCount;
    const msg = remCount > 0
        ? `Masih ada <strong>${remCount} soal</strong> yang belum dijawab. Yakin ingin mengumpulkan ujian sekarang?`
        : `Seluruh <strong>${questions.length} soal</strong> telah dijawab. Klik "Ya, Kumpulkan" untuk menyelesaikan ujian.`;

    Swal.fire({
        title: 'Kumpulkan Jawaban?',
        html: msg,
        icon: remCount > 0 ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'Ya, Kumpulkan',
        cancelButtonText: 'Periksa Lagi'
    }).then(r => {
        if (r.isConfirmed) doSubmit(false);
    });
}

async function doSubmit(autoTimeUp) {
    if (isSubmitting) return;
    isSubmitting = true;
    clearInterval(timerInterval);

    Swal.fire({
        title: autoTimeUp ? 'Waktu Habis!' : 'Memproses Hasil...',
        text: 'Sedang menghitung skor ujian Anda...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    try {
        const resp = await fetch(submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        });
        const data = await resp.json();
        window.location.href = data.redirect_url;
    } catch (e) {
        isSubmitting = false;
        Swal.fire('Error', 'Gagal mengumpulkan ujian. Silakan coba lagi.', 'error');
    }
}

renderQ();
</script>
</body>
</html>
