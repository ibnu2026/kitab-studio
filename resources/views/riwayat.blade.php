@extends('layouts.app-modern')

@section('title', 'Riwayat Konversi - Kitab Studio')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold" style="color: #0f766e;">
        <i class="fas fa-history me-2"></i>Riwayat Konversi
    </h2>
    <p class="text-muted">Lihat semua kitab yang telah Anda konversi</p>
</div>

@if($kitabs->count() > 0)
    <div class="card-modern" style="padding: 2rem;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr style="border-bottom: 2px solid #e5e7eb;">
                        <th class="fw-bold" style="color: #0f766e;">Nama Kitab</th>
                        <th class="fw-bold" style="color: #0f766e;">Tanggal</th>
                        <th class="fw-bold" style="color: #0f766e;">Status</th>
                        <th class="fw-bold" style="color: #0f766e; text-align: center;">Download</th>
                        <th class="fw-bold" style="color: #0f766e; text-align: center;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kitabs as $kitab)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <i class="fas fa-file-pdf" style="color: #ef4444; font-size: 1.25rem;"></i>
                                    <span class="fw-500">{{ substr($kitab->nama_kitab ?? $kitab->name, 0, 40) }}</span>
                                </div>
                            </td>

                            <td class="text-muted">
                                <i class="fas fa-calendar me-1" style="color: #14b8a6;"></i>
                                {{ $kitab->created_at->format('d M Y H:i') }}
                            </td>

                            <td>
                                @if($kitab->status === 'completed')
                                    <span class="badge" style="background: #10b981 !important; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-check-circle me-1"></i>Selesai
                                    </span>
                                @elseif($kitab->status === 'processing')
                                    <span class="badge" style="background: #f59e0b !important; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-spinner fa-spin me-1"></i>Diproses
                                    </span>
                                @else
                                    <span class="badge bg-secondary" style="padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>{{ ucfirst($kitab->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                                    @if(is_array($kitab->file_hasil))
                                        @foreach($kitab->file_hasil as $index => $file)
                                            <a href="{{ route('download', $file) }}" class="btn btn-sm btn-modern-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                                <i class="fas fa-download me-1"></i>Bagian {{ $index + 1 }}
                                            </a>
                                        @endforeach
                                    @else
                                        <a href="{{ route('download', $kitab->file_hasil) }}" class="btn btn-sm btn-modern-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    @endif
                                </div>
                            </td>

                            <td style="text-align: center;">
                                <form method="POST" action="{{ route('kitab.destroy', $kitab->id) }}" style="display: inline;" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: #fee2e2; color: #dc2626; border: none; padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; transition: all 0.3s ease; font-size: 0.85rem;">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-inbox" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                <p class="text-muted">Belum ada riwayat konversi</p>
                                <a href="{{ route('upload.form') }}" class="btn btn-modern-primary mt-3">
                                    <i class="fas fa-plus me-1"></i>Upload Kitab
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination if needed -->
    @if($kitabs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $kitabs->links('pagination::bootstrap-4') }}
        </div>
    @endif
@else
    <div class="card-modern" style="padding: 3rem; text-align: center;">
        <i class="fas fa-inbox" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
        <h5 class="text-muted">Belum ada riwayat konversi</h5>
        <p class="text-muted">Mulai dengan mengunggah file DOCX Anda</p>
        <a href="{{ route('upload.form') }}" class="btn btn-modern-primary mt-3">
            <i class="fas fa-cloud-upload-alt me-1"></i>Upload Kitab Pertama
        </a>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteforms = document.querySelectorAll('.delete-form');
    
    deleteforms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const kitabName = this.closest('tr').querySelector('td:first-child span').textContent.trim();
            
            Swal.fire({
                icon: 'warning',
                title: 'Hapus Kitab?',
                text: `Apakah Anda yakin ingin menghapus "${kitabName}"? Tindakan ini tidak dapat dibatalkan.`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@endsection