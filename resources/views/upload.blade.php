@extends('layouts.app-modern')

@section('title', 'Upload Kitab - Kitab Studio')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #0f766e;">
        <i class="fas fa-cloud-upload-alt me-2"></i>Upload Kitab
    </h2>
    <p class="text-muted">Unggah file DOCX untuk diubah menjadi format siap cetak</p>
</div>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card-modern" style="padding: 3rem;">
            <form id="uploadForm" action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- File Upload -->
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color: #0f766e;">
                        <i class="fas fa-file me-2"></i>File DOCX
                    </label>
                    <label for="kitabFileInput" class="upload-area" id="uploadArea" style="border: 3px dashed #14b8a6; border-radius: 15px; padding: 3rem; text-align: center; cursor: pointer; transition: all 0.3s ease; background: #f0fdfa; display: block; margin: 0;">
                        <i class="fas fa-file-upload" style="font-size: 3rem; color: #14b8a6; margin-bottom: 1rem; display: block;"></i>
                        <p class="fw-bold" style="margin: 0.5rem 0;">Drag & drop file DOCX di sini</p>
                        <p class="text-muted" style="margin: 0;">atau klik untuk memilih</p>
                    </label>
                    <input type="file" name="file" id="kitabFileInput" accept=".docx" required style="display: none;">
                    <small class="text-muted d-block mt-2">Format: DOCX | Ukuran maksimal: 50MB</small>
                    @error('file')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Paper Size -->
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color: #0f766e;">
                        <i class="fas fa-file me-2"></i>Ukuran Kertas
                    </label>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="radio" name="paper_size" value="A4" id="size_A4" class="d-none" checked>
                            <label for="size_A4" class="paper-size-label" style="display: block; padding: 1.5rem; border-radius: 12px; border: 2px solid #e5e7eb; cursor: pointer; transition: all 0.3s ease; background: linear-gradient(135deg, #f0fdfa, #ffffff); text-align: center;">
                                <i class="fas fa-file" style="font-size: 2.5rem; color: #14b8a6; display: block; margin-bottom: 0.75rem;"></i>
                                <strong style="display: block; color: #0f766e; margin-bottom: 0.3rem;">A4</strong>
                                <small style="color: #6b7280; display: block;">210 × 297 mm</small>
                                <small style="color: #9ca3af; display: block; font-size: 0.75rem;">Standar Umum</small>
                            </label>
                        </div>

                        <div class="col-md-4">
                            <input type="radio" name="paper_size" value="F4" id="size_F4" class="d-none">
                            <label for="size_F4" class="paper-size-label" style="display: block; padding: 1.5rem; border-radius: 12px; border: 2px solid #e5e7eb; cursor: pointer; transition: all 0.3s ease; background: linear-gradient(135deg, #f0fdfa, #ffffff); text-align: center;">
                                <i class="fas fa-file" style="font-size: 2.5rem; color: #14b8a6; display: block; margin-bottom: 0.75rem;"></i>
                                <strong style="display: block; color: #0f766e; margin-bottom: 0.3rem;">F4</strong>
                                <small style="color: #6b7280; display: block;">210 × 330 mm</small>
                                <small style="color: #9ca3af; display: block; font-size: 0.75rem;">Folio</small>
                            </label>
                        </div>

                        <div class="col-md-4">
                            <input type="radio" name="paper_size" value="A5" id="size_A5" class="d-none">
                            <label for="size_A5" class="paper-size-label" style="display: block; padding: 1.5rem; border-radius: 12px; border: 2px solid #e5e7eb; cursor: pointer; transition: all 0.3s ease; background: linear-gradient(135deg, #f0fdfa, #ffffff); text-align: center;">
                                <i class="fas fa-file" style="font-size: 2.5rem; color: #14b8a6; display: block; margin-bottom: 0.75rem;"></i>
                                <strong style="display: block; color: #0f766e; margin-bottom: 0.3rem;">A5</strong>
                                <small style="color: #6b7280; display: block;">148 × 210 mm</small>
                                <small style="color: #9ca3af; display: block; font-size: 0.75rem;">Compact</small>
                            </label>
                        </div>
                    </div>
                    
                    <script>
                        const paperSizeInputs = document.querySelectorAll('input[name="paper_size"]');
                        const paperSizeLabels = document.querySelectorAll('.paper-size-label');
                        
                        function updatePaperSizeUI() {
                            paperSizeLabels.forEach(label => {
                                const input = label.previousElementSibling;
                                if (input.checked) {
                                    label.style.borderColor = '#14b8a6';
                                    label.style.background = 'linear-gradient(135deg, #14b8a6, #0f766e)';
                                    label.style.color = '#ffffff';
                                    const elements = label.querySelectorAll('*');
                                    elements.forEach(el => {
                                        if (el.style.color === 'rgb(15, 118, 110)' || el.style.color === '#0f766e') {
                                            el.style.color = '#ffffff';
                                        }
                                        if (el.tagName === 'SMALL') {
                                            el.style.color = '#f0fdfa';
                                        }
                                    });
                                    label.querySelector('strong').style.color = '#ffffff';
                                } else {
                                    label.style.borderColor = '#e5e7eb';
                                    label.style.background = 'linear-gradient(135deg, #f0fdfa, #ffffff)';
                                    label.querySelectorAll('*').forEach(el => {
                                        if (el.tagName === 'STRONG') el.style.color = '#0f766e';
                                        if (el.tagName === 'SMALL') {
                                            if (el.textContent.length < 20) {
                                                el.style.color = '#6b7280';
                                            } else {
                                                el.style.color = '#9ca3af';
                                            }
                                        }
                                    });
                                }
                            });
                        }
                        
                        paperSizeInputs.forEach(input => {
                            input.addEventListener('change', updatePaperSizeUI);
                        });
                        
                        // Initialize on page load
                        updatePaperSizeUI();
                    </script>
                </div>

                <!-- Tafsir Mode -->
                <div class="mb-4">
                    <label class="form-label fw-bold" style="color: #0f766e;">
                        <i class="fas fa-quote-left me-2"></i>Mode Tafsir
                    </label>
                    <div style="display: flex; align-items: center; gap: 1rem; background: #f9fafb; padding: 1.5rem; border-radius: 10px; border: 2px solid #e5e7eb;">
                        <div style="position: relative; display: inline-block; width: 60px; height: 30px;">
                            <input type="checkbox" name="tafsir" id="tafsirCheck" style="display: none;">
                            <label for="tafsirCheck" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #d1d5db; border-radius: 15px; cursor: pointer; transition: all 0.3s ease;" id="tafsirLabel">
                                <span style="position: absolute; top: 2px; left: 2px; width: 26px; height: 26px; background: white; border-radius: 50%; transition: all 0.3s ease;" id="tafsirSlider"></span>
                            </label>
                        </div>
                        <span class="fw-bold" style="color: #6b7280;" id="tafsirText">OFF</span>
                    </div>
                    <small class="text-muted d-block mt-2">Mode tafsir akan menambahkan interpretasi pada setiap ayat</small>
                </div>
                <script>
                    const tafsirCheck = document.getElementById('tafsirCheck');
                    const tafsirLabel = document.getElementById('tafsirLabel');
                    const tafsirSlider = document.getElementById('tafsirSlider');
                    const tafsirText = document.getElementById('tafsirText');
                    
                    tafsirCheck.addEventListener('change', function() {
                        if (this.checked) {
                            tafsirLabel.style.background = '#14b8a6';
                            tafsirSlider.style.left = '32px';
                            tafsirText.textContent = 'ON';
                            tafsirText.style.color = '#14b8a6';
                        } else {
                            tafsirLabel.style.background = '#d1d5db';
                            tafsirSlider.style.left = '2px';
                            tafsirText.textContent = 'OFF';
                            tafsirText.style.color = '#6b7280';
                        }
                    });
                </script>

                <!-- Submit Button -->
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-modern-primary" id="submitBtn" type="button" style="padding: 0.75rem 1.5rem; font-size: 1rem;">
                        <i class="fas fa-magic me-2"></i>Generate Kitab
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('kitabFileInput');
    const uploadForm = document.getElementById('uploadForm');
    const submitBtn = document.getElementById('submitBtn');

    if (!uploadArea || !fileInput || !uploadForm || !submitBtn) {
        console.error('Required elements not found');
        console.error('uploadArea:', uploadArea);
        console.error('fileInput:', fileInput);
        console.error('uploadForm:', uploadForm);
        console.error('submitBtn:', submitBtn);
        return;
    }

    console.log('✓ Upload form initialized successfully');

    // Update display when file is selected
    fileInput.addEventListener('change', function(e) {
        console.log('✓ File selected:', this.files.length);
        if (this.files.length > 0) {
            updateFileDisplay(this.files[0].name);
        }
    });

    // Handle drag over
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#0f766e';
        this.style.background = '#d1f1ed';
        this.style.transform = 'scale(1.02)';
        console.log('Dragging over upload area');
    });

    // Handle drag leave
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#14b8a6';
        this.style.background = '#f0fdfa';
        this.style.transform = 'scale(1)';
        console.log('Dragging left upload area');
    });

    // Handle drop
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#14b8a6';
        this.style.background = '#f0fdfa';
        this.style.transform = 'scale(1)';

        console.log('✓ Drop event detected, files:', e.dataTransfer.files.length);

        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            const droppedFile = e.dataTransfer.files[0];
            console.log('Dropped file:', droppedFile.name);
            
            // Check if file is DOCX
            if (droppedFile.type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' || droppedFile.name.endsWith('.docx')) {
                // Set files on the file input using DataTransfer
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(droppedFile);
                fileInput.files = dataTransfer.files;
                updateFileDisplay(droppedFile.name);
                console.log('✓ File set successfully from drag & drop');
            } else {
                console.error('File is not DOCX format');
                Swal.fire({
                    icon: 'error',
                    title: 'Format File Salah',
                    text: 'Hanya file DOCX yang diterima',
                    confirmButtonColor: '#0f766e'
                });
            }
        }
    });

    // Update file display
    function updateFileDisplay(fileName) {
        uploadArea.innerHTML = `
            <i class="fas fa-check-circle" style="font-size: 3rem; color: #10b981; display: block;"></i>
            <p class="fw-bold mt-2" style="margin: 0; color: #10b981;">${fileName}</p>
        `;
    }

    // Handle submit button click
    submitBtn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Submit button clicked');

        // Validate file
        if (!fileInput.files || fileInput.files.length === 0) {
            console.error('No file selected');
            Swal.fire({
                icon: 'error',
                title: 'File Belum Dipilih',
                text: 'Silakan pilih file DOCX terlebih dahulu',
                confirmButtonColor: '#0f766e'
            });
            return false;
        }

        const fileName = fileInput.files[0].name;
        console.log('Selected file:', fileName);

        // Validate file is DOCX
        if (!fileName.endsWith('.docx')) {
            Swal.fire({
                icon: 'error',
                title: 'Format File Salah',
                text: 'Hanya file DOCX yang diterima',
                confirmButtonColor: '#0f766e'
            });
            return false;
        }

        // Validate paper size
        const paperSize = document.querySelector('input[name="paper_size"]:checked');
        if (!paperSize) {
            console.error('No paper size selected');
            Swal.fire({
                icon: 'error',
                title: 'Ukuran Kertas Belum Dipilih',
                text: 'Silakan pilih ukuran kertas',
                confirmButtonColor: '#0f766e'
            });
            return false;
        }

        console.log('✓ All validations passed');
        console.log('File:', fileName);
        console.log('Paper size:', paperSize.value);

        // Show loading and submit
        Swal.fire({
            title: 'Memproses Kitab...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
                setTimeout(() => {
                    console.log('Submitting form...');
                    uploadForm.submit();
                }, 300);
            }
        });
        
        return false;
    });
});
</script>
</script>

@endsection
