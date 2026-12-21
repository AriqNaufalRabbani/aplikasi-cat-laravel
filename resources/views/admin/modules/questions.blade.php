@extends('layouts.app')

@section('title', 'Bank Soal — ' . $module->module)

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-list-check"></i></div>
        <div>
            <h1 class="cat-page-title">Bank Soal: {{ $module->module }}</h1>
            <p class="cat-page-subtitle">Kategori {{ $module->kategori }} · Durasi {{ $module->durasi }} Menit · Pilih radio button untuk menandai kunci jawaban benar</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.modules.index') }}" class="btn btn-light border btn-sm px-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
        <button type="button" class="btn btn-outline-primary btn-sm px-3 fw-semibold" onclick="addQuestion()">
            <i class="fa-solid fa-plus me-1"></i> Tambah Soal
        </button>
        <button type="button" class="btn btn-success btn-sm px-3 fw-semibold" id="btnSaveAll" onclick="saveAllQuestions()">
            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Semua Soal
        </button>
    </div>
</div>

<div id="questionsContainer"></div>

<div class="text-center my-4">
    <button type="button" class="btn btn-outline-primary fw-semibold px-4" onclick="addQuestion()">
        <i class="fa-solid fa-plus-circle me-1"></i> Tambah Pertanyaan Baru
    </button>
</div>
@endsection

@push('scripts')
@php
    $initialQuestions = $module->questions->map(function ($q) {
        $answers = $q->answers->values();
        $correctIndex = $answers->search(fn ($a) => $a->id === $q->key_answer);
        return [
            'id' => $q->id,
            'question' => $q->question,
            'correct_index' => $correctIndex === false ? 0 : $correctIndex,
            'answers' => $answers->map(fn ($a) => [
                'id' => $a->id,
                'answer' => $a->answer,
            ])->all(),
        ];
    })->values()->all();
@endphp
<script>
let questionsData = @json($initialQuestions);

if (questionsData.length === 0) {
    questionsData.push(createBlankQuestion());
}

function createBlankQuestion() {
    return {
        id: null,
        question: '',
        correct_index: 0,
        answers: [
            { id: null, answer: '' },
            { id: null, answer: '' },
            { id: null, answer: '' },
            { id: null, answer: '' },
        ]
    };
}

function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
}

function renderQuestions() {
    const container = document.getElementById('questionsContainer');
    container.innerHTML = '';

    questionsData.forEach((q, qIdx) => {
        const letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        const answersHtml = q.answers.map((a, aIdx) => `
            <div class="input-group input-group-sm mb-2">
                <div class="input-group-text ${q.correct_index === aIdx ? 'bg-success text-white border-success' : 'bg-light'}">
                    <input class="form-check-input mt-0 me-2" type="radio" name="correct_${qIdx}"
                           ${q.correct_index === aIdx ? 'checked' : ''}
                           onchange="setCorrect(${qIdx}, ${aIdx})" title="Tandai sebagai kunci jawaban">
                    <strong>${letters[aIdx] || (aIdx + 1)}</strong>
                </div>
                <input type="text" class="form-control" maxlength="200"
                       placeholder="Tulis pilihan jawaban ${letters[aIdx] || (aIdx + 1)}..."
                       value="${escapeHtml(a.answer)}"
                       oninput="questionsData[${qIdx}].answers[${aIdx}].answer = this.value">
                ${q.answers.length > 2 ? `
                    <button type="button" class="btn btn-outline-danger" onclick="removeAnswer(${qIdx}, ${aIdx})" title="Hapus opsi">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                ` : ''}
            </div>
        `).join('');

        const card = document.createElement('div');
        card.className = 'cat-panel';
        card.innerHTML = `
            <div class="cat-panel-header">
                <h3 class="cat-panel-title">
                    <span class="badge bg-primary rounded-pill me-1">#${qIdx + 1}</span>
                    Pertanyaan ${qIdx + 1}
                </h3>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addAnswer(${qIdx})">
                        <i class="fa-solid fa-plus me-1"></i> Opsi
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(${qIdx})">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="cat-panel-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Teks Pertanyaan <span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="2" maxlength="200" placeholder="Masukkan pertanyaan ujian..."
                              oninput="questionsData[${qIdx}].question = this.value">${escapeHtml(q.question)}</textarea>
                </div>
                <label class="form-label small fw-semibold text-muted">Pilihan Jawaban (centang radio untuk Kunci Jawaban Benar)</label>
                ${answersHtml}
            </div>
        `;
        container.appendChild(card);
    });
}

function addQuestion() {
    questionsData.push(createBlankQuestion());
    renderQuestions();
    window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
}

function removeQuestion(qIdx) {
    if (questionsData.length <= 1) {
        Swal.fire('Perhatian', 'Minimal harus ada 1 pertanyaan dalam modul.', 'warning');
        return;
    }
    questionsData.splice(qIdx, 1);
    renderQuestions();
}

function addAnswer(qIdx) {
    if (questionsData[qIdx].answers.length >= 6) return;
    questionsData[qIdx].answers.push({ id: null, answer: '' });
    renderQuestions();
}

function removeAnswer(qIdx, aIdx) {
    questionsData[qIdx].answers.splice(aIdx, 1);
    if (questionsData[qIdx].correct_index >= questionsData[qIdx].answers.length) {
        questionsData[qIdx].correct_index = 0;
    }
    renderQuestions();
}

function setCorrect(qIdx, aIdx) {
    questionsData[qIdx].correct_index = aIdx;
    renderQuestions();
}

async function saveAllQuestions() {
    for (let i = 0; i < questionsData.length; i++) {
        const q = questionsData[i];
        if (!q.question.trim()) {
            Swal.fire('Validasi Gagal', `Teks Pertanyaan #${i + 1} wajib diisi.`, 'warning');
            return;
        }
        for (let j = 0; j < q.answers.length; j++) {
            if (!q.answers[j].answer.trim()) {
                Swal.fire('Validasi Gagal', `Pilihan jawaban ke-${j + 1} pada Pertanyaan #${i + 1} wajib diisi.`, 'warning');
                return;
            }
        }
    }

    const btn = document.getElementById('btnSaveAll');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

    try {
        const resp = await fetch("{{ route('admin.modules.questions.save', $module->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ questions: questionsData })
        });
        const result = await resp.json();
        if (!resp.ok) throw new Error(result.message || 'Gagal menyimpan bank soal.');

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: result.message || 'Bank soal berhasil disimpan.',
            timer: 1800,
            showConfirmButton: false
        }).then(() => window.location.reload());
    } catch (err) {
        Swal.fire('Error', err.message, 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan Semua Soal';
    }
}

renderQuestions();
</script>
@endpush
