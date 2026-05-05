@extends('layouts.admin')

@section('title', 'Edit Materi')

@section('content')

<div class="materi-form">
    <div class="simple-header">
        <div class="simple-title">
            <h3>Edit Materi</h3>
            <p>Ubah materi belajar yang sudah ada</p>
        </div>
        <a href="{{ route('admin.materi.index') }}" class="simple-btn-outline">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    <div class="premium-card">
        <div class="premium-card-body">
            <form action="{{ route('admin.materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="form-label">Judul Materi <span class="required">*</span></label>
                    <input type="text" name="judul" class="simple-input" value="{{ old('judul', $materi->judul) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Mata Pelajaran <span class="required">*</span></label>
                    <select name="mapel_id" class="simple-select" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mapel_id', $materi->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }} - {{ $mapel->kelompok_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="simple-textarea" rows="3" placeholder="Deskripsi singkat tentang materi ini...">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                    <div class="form-hint">
                        <i class="bx bx-info-circle"></i> Deskripsi akan tampil di halaman daftar materi
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Konten Materi <span class="required">*</span></label>
                    <textarea name="konten" class="simple-textarea" rows="12" placeholder="Isi materi lengkap di sini...">{{ old('konten', $materi->konten) }}</textarea>
                    <div class="form-hint">
                        <i class="bx bx-code-alt"></i> Support HTML. Bisa tambah gambar, video, atau link.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Link Video (Opsional)</label>
                            <input type="url" name="link_video" class="simple-input" value="{{ old('link_video', $materi->link_video) }}" placeholder="https://youtube.com/embed/...">
                            <div class="form-hint">
                                <i class="bx bx-link"></i> Gunakan link embed YouTube
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" name="urutan" class="simple-input" value="{{ old('urutan', $materi->urutan) }}" placeholder="0">
                            <div class="form-hint">
                                <i class="bx bx-sort"></i> Semakin kecil angka, semakin atas tampilannya
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FILE UPLOAD --}}
                <div class="form-group mb-3">
                    <label class="form-label">File Materi (Opsional)</label>
                    
                    @if($materi->file)
                        <div class="current-file mb-2">
                            <i class="bx bx-file"></i>
                            <span>File saat ini: {{ basename($materi->file) }}</span>
                            <a href="{{ Storage::url($materi->file) }}" class="btn-download-small" target="_blank">
                                <i class="bx bx-download"></i> Download
                            </a>
                        </div>
                    @endif

                    <div class="file-upload-area" id="fileUploadArea">
                        <input type="file" name="file" id="fileInput" class="file-input" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx">
                        <div class="file-upload-placeholder">
                            <i class="bx bx-cloud-upload"></i>
                            <p>Klik atau drag & drop file di sini</p>
                            <span class="file-hint">Support: PDF, DOC, PPT, XLS (Max 10MB)</span>
                        </div>
                        <div class="file-preview" style="display: none;">
                            <i class="bx bx-file"></i>
                            <span class="file-name"></span>
                            <button type="button" class="remove-file"><i class="bx bx-x"></i></button>
                        </div>
                    </div>
                    <div class="form-hint">
                        <i class="bx bx-info-circle"></i> Kosongkan jika tidak ingin mengubah file
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="simple-select">
                        <option value="1" {{ old('is_active', $materi->is_active) == 1 ? 'selected' : '' }}>Aktif (Ditampilkan ke siswa)</option>
                        <option value="0" {{ old('is_active', $materi->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif (Disembunyikan)</option>
                    </select>
                </div>

                <div class="form-footer">
                    <button type="reset" class="simple-btn-reset">
                        <i class="bx bx-reset"></i> Reset
                    </button>
                    <button type="submit" class="simple-btn-primary">
                        <i class="bx bx-save"></i> Update Materi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .materi-form {
        padding: 0;
    }

    .simple-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .simple-title h3 {
        font-size: 20px;
        font-weight: 600;
        margin: 0 0 4px 0;
        color: #1e293b;
    }

    .simple-title p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .simple-btn-outline {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-outline:hover {
        background: #e2e8f0;
    }

    .premium-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }

    .premium-card-body {
        padding: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        margin: 0;
    }

    .required {
        color: #ef4444;
    }

    .simple-input,
    .simple-textarea,
    .simple-select {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        transition: all 0.2s;
        outline: none;
        width: 100%;
    }

    .simple-input:focus,
    .simple-textarea:focus,
    .simple-select:focus {
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }

    .simple-textarea {
        resize: vertical;
        font-family: monospace;
    }

    .form-hint {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }

    /* Current File */
    .current-file {
        background: #f8fafc;
        padding: 10px 14px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        color: #475569;
    }

    .current-file i {
        font-size: 18px;
        color: #0EA5E9;
    }

    .current-file span {
        flex: 1;
        word-break: break-all;
    }

    .btn-download-small {
        background: #0EA5E9;
        color: white;
        padding: 4px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-download-small:hover {
        background: #0284C7;
    }

    /* File Upload Styles */
    .file-upload-area {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        background: #f8fafc;
        transition: all 0.2s;
        cursor: pointer;
        position: relative;
    }

    .file-upload-area:hover {
        border-color: #0EA5E9;
        background: #f0f9ff;
    }

    .file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-placeholder {
        text-align: center;
        padding: 30px 20px;
    }

    .file-upload-placeholder i {
        font-size: 40px;
        color: #94a3b8;
        margin-bottom: 10px;
        display: block;
    }

    .file-upload-placeholder p {
        font-size: 13px;
        color: #475569;
        margin-bottom: 6px;
    }

    .file-hint {
        font-size: 11px;
        color: #94a3b8;
    }

    .file-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: #f1f5f9;
        border-radius: 12px;
        margin: 12px;
    }

    .file-preview i {
        font-size: 28px;
        color: #0EA5E9;
    }

    .file-preview .file-name {
        flex: 1;
        font-size: 13px;
        color: #1e293b;
        word-break: break-all;
    }

    .remove-file {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #94a3b8;
        transition: all 0.2s;
    }

    .remove-file:hover {
        color: #ef4444;
    }

    .form-footer {
        margin-top: 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .simple-btn-primary {
        background: #0EA5E9;
        color: white;
        padding: 10px 24px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-primary:hover {
        background: #0284C7;
        transform: translateY(-1px);
    }

    .simple-btn-reset {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-reset:hover {
        background: #e2e8f0;
    }

    @media (max-width: 768px) {
        .simple-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .form-footer {
            flex-direction: column;
        }
        .form-footer button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('fileInput');
    const fileUploadArea = document.getElementById('fileUploadArea');
    const placeholder = document.querySelector('.file-upload-placeholder');
    const preview = document.querySelector('.file-preview');
    const fileNameSpan = document.querySelector('.file-name');
    const removeFileBtn = document.querySelector('.remove-file');

    fileUploadArea.addEventListener('click', function(e) {
        if (e.target !== removeFileBtn && !removeFileBtn.contains(e.target)) {
            fileInput.click();
        }
    });

    fileInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            fileNameSpan.textContent = file.name;
            placeholder.style.display = 'none';
            preview.style.display = 'flex';
        }
    });

    if (removeFileBtn) {
        removeFileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            fileInput.value = '';
            placeholder.style.display = 'block';
            preview.style.display = 'none';
        });
    }

    // Drag & Drop
    fileUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#0EA5E9';
        this.style.background = '#f0f9ff';
    });

    fileUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = '#e2e8f0';
        this.style.background = '#f8fafc';
    });

    fileUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#e2e8f0';
        this.style.background = '#f8fafc';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            const file = files[0];
            fileNameSpan.textContent = file.name;
            placeholder.style.display = 'none';
            preview.style.display = 'flex';
        }
    });
});
</script>

@endsection