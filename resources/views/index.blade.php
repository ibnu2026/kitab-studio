@extends('layouts.app-modern')

@section('title', 'Dashboard - Kitab Studio')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #0f766e;">
        <i class="fas fa-chart-line me-2"></i>Dashboard
    </h2>
    <p class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-modern stat-card">
            <div class="stat-label">
                <i class="fas fa-book text-primary me-2" style="color: #14b8a6;"></i>Total Dokumentasi
            </div>
            <div class="stat-value">{{ $kitabs->count() }}</div>
            <small class="text-muted">Total kitab yang diunggah</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern stat-card">
            <div class="stat-label">
                <i class="fas fa-check-circle text-success me-2" style="color: #14b8a6;"></i>Upload Bulan Ini
            </div>
            <div class="stat-value">{{ $kitabs->where('created_at', '>=', now()->startOfMonth())->count() }}</div>
            <small class="text-muted">Dokumentasi bulan {{ now()->format('F') }}</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern stat-card">
            <div class="stat-label">
                <i class="fas fa-hourglass-half text-warning me-2" style="color: #14b8a6;"></i>File Hasil
            </div>
            <div class="stat-value">{{ $kitabs->sum(fn($k) => is_array($k->file_hasil) ? count($k->file_hasil) : 1) }}</div>
            <small class="text-muted">Total file yang dihasilkan</small>
        </div>
    </div>
</div>

<!-- Recent Uploads -->
<div class="card-modern">
    <div style="padding: 2rem; border-bottom: 1px solid #e5e7eb;">
        <h4 class="fw-bold" style="color: #0f766e;">
            <i class="fas fa-recent-uploads me-2"></i>Riwayat Terbaru
        </h4>
    </div>

    <div style="padding: 2rem;">
        @if($kitabs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr style="border-bottom: 2px solid #e5e7eb;">
                            <th class="fw-bold" style="color: #0f766e;">Nama Dokumen</th>
                            <th class="fw-bold" style="color: #0f766e;">File Asli</th>
                            <th class="fw-bold" style="color: #0f766e;">Tanggal Upload</th>
                            <th class="fw-bold" style="color: #0f766e;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kitabs->take(5) as $kitab)
                            <tr>
                                <td>
                                    <i class="fas fa-file-pdf me-2" style="color: #ef4444;"></i>
                                    {{ substr($kitab->nama_kitab, 0, 30) }}{{ strlen($kitab->nama_kitab) > 30 ? '...' : '' }}
                                </td>
                                <td class="text-muted">
                                    <small>{{ substr($kitab->file_asli, 0, 25) }}{{ strlen($kitab->file_asli) > 25 ? '...' : '' }}</small>
                                </td>
                                <td class="text-muted">{{ $kitab->created_at->format('d M Y') }}</td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        @if(is_array($kitab->file_hasil))
                                            @foreach($kitab->file_hasil as $index => $file)
                                                <a href="{{ route('download', $file) }}" class="btn btn-sm btn-modern-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                                    <i class="fas fa-download me-1"></i>P{{ $index + 1 }}
                                                </a>
                                            @endforeach
                                        @else
                                            <a href="{{ route('download', $kitab->file_hasil) }}" class="btn btn-sm btn-modern-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                                <i class="fas fa-download me-1"></i>Download
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($kitabs->count() > 5)
                <div class="text-center mt-4 pt-3" style="border-top: 1px solid #e5e7eb;">
                    <a href="{{ route('riwayat') }}" class="btn btn-modern-primary">
                        <i class="fas fa-list me-1"></i>Lihat Semua Kitab
                    </a>
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                <p class="text-muted">Belum ada dokumentasi yang diunggah</p>
                <a href="{{ route('upload.form') }}" class="btn btn-modern-primary mt-2">
                    <i class="fas fa-plus me-1"></i>Upload Kitab
                </a>
            </div>
        @endif
    </div>
</div>

@endsection