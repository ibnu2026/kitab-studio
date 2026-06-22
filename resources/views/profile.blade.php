@extends('layouts.app-modern')

@section('title', 'Profil - Kitab Studio')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #0f766e;">
        <i class="fas fa-user-circle me-2"></i>Profil Saya
    </h2>
    <p class="text-muted">Kelola informasi akun dan pengaturan profil Anda</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-modern" style="padding: 3rem;">
            <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf

                <!-- Avatar Section -->
                <div class="text-center mb-4">
                    <label for="photoInput" class="d-inline-block" style="cursor: pointer;">
                        <div class="user-avatar-large" style="width: 120px; height: 120px; margin: 0 auto 1rem; position: relative; display: inline-block;">
                            @if (auth()->user()->photo)
                                <img id="avatar-preview" src="{{ asset('storage/' . auth()->user()->photo) }}"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                                <div id="avatar-preview" class="user-avatar" style="font-size: 3rem;">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif

                            <!-- Overlay -->
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); border-radius: 50%; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; cursor: pointer;" class="avatar-overlay-hover">
                                <i class="fas fa-camera" style="color: white; font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    </label>

                    <input type="file" name="photo" id="photoInput" hidden accept="image/*">

                    <h5 class="fw-bold mt-2" style="color: #0f766e;">{{ auth()->user()->name }}</h5>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                </div>

                <!-- Divider -->
                <hr style="border-top: 2px solid #e5e7eb; margin: 2rem 0;">

                <!-- Form Fields -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold" style="color: #0f766e;">
                            <i class="fas fa-user me-1"></i>Nama Lengkap
                        </label>
                        <input type="text" name="name" class="form-control edit-field" value="{{ auth()->user()->name }}" disabled style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 0.75rem; transition: all 0.3s ease;">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold" style="color: #0f766e;">
                            <i class="fas fa-envelope me-1"></i>Email
                        </label>
                        <input type="email" name="email" class="form-control edit-field" value="{{ auth()->user()->email }}" disabled style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 0.75rem; transition: all 0.3s ease;">
                    </div>
                </div>

                <!-- Password Section (Hidden) -->
                <div id="password-section" class="d-none" style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-top: 2rem;">
                    <h6 class="fw-bold mb-3" style="color: #0f766e;">
                        <i class="fas fa-lock me-1"></i>Ubah Password
                    </h6>

                    <div class="mb-3">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control edit-field" style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 0.75rem;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control edit-field" style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 0.75rem;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control edit-field" style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 0.75rem;">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-modern-primary" id="editBtn" onclick="toggleEdit()" style="flex: 1;">
                        <i class="fas fa-edit me-1"></i><span id="btn-text">Edit Profil</span>
                    </button>
                    <button type="button" class="btn btn-modern-secondary d-none" id="cancelBtn" onclick="cancelEdit()" style="flex: 1;">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    let isEditing = false;

    // Hover effect on avatar
    document.querySelector('.user-avatar-large').addEventListener('mouseover', function() {
        const overlay = this.querySelector('.avatar-overlay-hover');
        if (overlay) overlay.style.opacity = '1';
    });

    document.querySelector('.user-avatar-large').addEventListener('mouseout', function() {
        const overlay = this.querySelector('.avatar-overlay-hover');
        if (overlay) overlay.style.opacity = '0';
    });

    function toggleEdit() {
        const form = document.getElementById('profile-form');
        const editBtn = document.getElementById('editBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const fields = document.querySelectorAll('.edit-field');
        const passwordSection = document.getElementById('password-section');

        if (isEditing) {
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            form.submit();
            return;
        }

        isEditing = true;
        editBtn.classList.add('d-none');
        cancelBtn.classList.remove('d-none');
        editBtn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan Perubahan';
        editBtn.classList.remove('d-none');
        editBtn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan Perubahan';

        fields.forEach(f => {
            f.disabled = false;
            f.style.background = '#ffffff';
            f.style.borderColor = '#14b8a6';
        });
        passwordSection.classList.remove('d-none');
    }

    function cancelEdit() {
        location.reload();
    }

    // Photo input change
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();

        reader.onload = function(e) {
            let preview = document.getElementById('avatar-preview');

            if (preview.tagName !== 'IMG') {
                const img = document.createElement('img');
                img.id = 'avatar-preview';
                img.style.cssText = 'width: 100%; height: 100%; object-fit: cover; border-radius: 50%;';
                preview.replaceWith(img);
                preview = img;
            }

            preview.src = e.target.result;
        };

        reader.readAsDataURL(file);

        // AUTO UPLOAD
        Swal.fire({
            title: 'Mengunggah foto...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
                document.getElementById('profile-form').submit();
            }
        });
    });
</script>

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#0f766e'
            });
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
@endif

@endsection
