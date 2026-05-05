@extends('layouts.admin')

@section('title', 'Koreksi Uraian - ' . $ulangan->judul)

@section('content')

<div class="koreksi-show">
    <div class="simple-header">
        <div class="simple-title">
            <h3>✏️ Koreksi Jawaban Uraian</h3>
            <p>{{ $ulangan->judul }} • {{ $hasil->user->name }}</p>
        </div>
        <a href="{{ route('admin.koreksi.siswa', $ulangan->id) }}" class="simple-btn-outline">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('admin.koreksi.nilai', [$ulangan->id, $hasil->id]) }}" id="koreksiForm">
        @csrf

        <div class="cards-grid">
            @foreach($jawabans as $index => $jawaban)
                <div class="koreksi-card">
                    <div class="card-header">
                        <span class="soal-badge">Soal Uraian {{ $loop->iteration }}</span>
                    </div>
                    <div class="card-body">
                        <div class="soal-text">
                            <strong>Pertanyaan:</strong>
                            <p>{{ $jawaban->soal->pertanyaan }}</p>
                        </div>
                        <div class="jawaban-text">
                            <strong>Jawaban Siswa:</strong>
                            <div class="jawaban-box">
                                {{ $jawaban->jawaban ?: '<span class="text-muted">Tidak dijawab</span>' }}
                            </div>
                        </div>
                        <div class="nilai-input">
                            <label class="form-label">Nilai (0-100)</label>
                            <input type="text" 
                                   name="nilai_uraian[{{ $jawaban->id }}]" 
                                   id="nilai_{{ $jawaban->id }}"
                                   class="nilai-input-field" 
                                   value="{{ old('nilai_uraian.' . $jawaban->id, $jawaban->nilai_uraian ?? '') }}" 
                                   placeholder="Isi nilai 0-100"
                                   required>
                            <div class="form-hint">
                                <i class="bx bx-info-circle"></i> Beri nilai 0-100 untuk jawaban uraian ini
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-simpan" id="submitBtn">
                <i class="bx bx-save"></i> Simpan Semua Nilai
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('koreksiForm');
    
    form.addEventListener('submit', function(e) {
        const inputs = document.querySelectorAll('.nilai-input-field');
        let hasError = false;
        
        inputs.forEach(input => {
            const value = parseInt(input.value);
            if (input.value.trim() === '') {
                alert('Nilai tidak boleh kosong. Isi nilai 0-100 untuk semua soal.');
                input.focus();
                hasError = true;
                e.preventDefault();
                return false;
            }
            if (isNaN(value) || value < 0 || value > 100) {
                alert('Nilai harus berupa angka antara 0-100');
                input.focus();
                hasError = true;
                e.preventDefault();
                return false;
            }
        });
        
        if (!hasError) {
            // Debug: lihat data yang akan dikirim
            const formData = new FormData(form);
            console.log('Data yang dikirim:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
        }
    });
});
</script>

<style>
    .koreksi-show { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-outline { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; color: #475569; display: inline-flex; align-items: center; gap: 6px; }
    .simple-btn-outline:hover { background: #e2e8f0; }

    .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 24px; margin-bottom: 24px; }
    .koreksi-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .card-header { padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .soal-badge { background: #f59e0b; color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .card-body { padding: 20px; display: flex; flex-direction: column; gap: 16px; }
    .soal-text p { font-size: 14px; color: #1e293b; margin-top: 6px; }
    .jawaban-text strong { display: block; margin-bottom: 6px; font-size: 12px; color: #64748b; }
    .jawaban-box { background: #f8fafc; padding: 14px; border-radius: 12px; font-size: 14px; color: #334155; border-left: 3px solid #0EA5E9; word-break: break-all; }

    .nilai-input { margin-top: 8px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .nilai-input-field { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; }
    .nilai-input-field:focus { outline: none; border-color: #0EA5E9; box-shadow: 0 0 0 3px rgba(14,165,233,0.1); }
    .form-hint { font-size: 11px; color: #94a3b8; display: flex; align-items: center; gap: 4px; margin-top: 6px; }

    .form-footer { display: flex; justify-content: flex-end; margin-top: 24px; }
    .btn-simpan { background: #0EA5E9; color: white; padding: 10px 28px; border-radius: 10px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
    .btn-simpan:hover { background: #0284C7; transform: translateY(-2px); }

    @media (max-width: 768px) { 
        .cards-grid { grid-template-columns: 1fr; } 
        .simple-header { flex-direction: column; align-items: flex-start; }
    }
</style>

@endsection