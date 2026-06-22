@extends('layouts.app-modern')

@section('title', 'Sukses - Kitab Studio')

@section('content')

<style>
    @keyframes successBounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .success-icon {
        animation: successBounce 0.6s ease-in-out;
    }
</style>

<div style="display: flex; align-items: center; justify-content: center; min-height: 50vh;">
    <div class="card-modern" style="text-align: center; max-width: 500px; padding: 3rem;">
        <!-- Success Icon -->
        <div class="success-icon" style="font-size: 5rem; color: #10b981; margin-bottom: 1rem;">
            <i class="fas fa-check-circle"></i>
        </div>

        <!-- Title -->
        <h2 class="fw-bold mb-2" style="color: #0f766e;">Berhasil Diproses!</h2>
        <p class="text-muted mb-4">File Kitab Anda telah berhasil dikonversi dan siap untuk diunduh</p>

        <!-- File Info -->
        <div style="background: #f0fdfa; border-left: 4px solid #14b8a6; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: left;">
            <p class="text-muted mb-1" style="font-size: 0.9rem;">
                <i class="fas fa-file-pdf me-2" style="color: #ef4444;"></i>File siap diunduh
            </p>
            <p class="fw-bold" style="color: #0f766e; margin: 0;">kitab-output.pdf</p>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('download', $file) }}" class="btn btn-modern-primary" style="flex: 1;">
                <i class="fas fa-download me-1"></i>Unduh Sekarang
            </a>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('riwayat') }}" class="btn btn-modern-secondary" style="flex: 1;">
                <i class="fas fa-history me-1"></i>Lihat Riwayat
            </a>
            <a href="{{ route('upload.form') }}" class="btn btn-modern-secondary" style="flex: 1;">
                <i class="fas fa-plus me-1"></i>Upload Lagi
            </a>
        </div>

        <!-- Info -->
        <p class="text-muted mt-3" style="font-size: 0.9rem;">
            <i class="fas fa-info-circle me-1"></i>File akan tersimpan di server selama 30 hari
        </p>
    </div>
</div>

@endsection