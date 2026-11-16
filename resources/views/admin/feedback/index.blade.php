@extends('layouts.admin')

@section('content')
<div class="container-fluid px-2 px-md-4 py-3">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Daftar Feedback & Tanggapan</h3>
        <p class="text-muted mb-0">Pantau tanggapan laporan dan balasan dari siswa.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Pelapor</th>
                            <th class="py-3">Laporan & Kategori</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Tanggapan Admin</th>
                            <th class="py-3">Feedback Siswa</th>
                            <th class="py-3 px-4 text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($feedbacks as $feedback)
                            <tr>
                                <td class="px-4 fw-medium">{{ $loop->iteration }}</td>
                                <td>{{ $feedback->updated_at->format('d M Y') }}</td>
                                <td class="fw-semibold">
                                    {{ $feedback->user?->name ?? $feedback->transaksi?->user?->name ?? 'Anonim' }}
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $feedback->transaksi?->transaction ?? '-' }}</div>
                                    <small class="text-muted">{{ $feedback->transaksi?->category?->nama ?? '-' }}</small>
                                </td>
                                <td>
                                    @php $status = $feedback->transaksi?->status; @endphp
                                    @if ($status == 'waiting')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif ($status == 'in_progress')
                                        <span class="badge bg-info text-dark">Diproses</span>
                                    @elseif ($status == 'done')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif ($status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>{{ $feedback->response ?? '-' }}</td>
                                <td>
                                    @if ($feedback->comment)
                                        <span>{{ $feedback->comment }}</span>
                                    @else
                                        <span class="text-muted fst-italic">Belum ada balasan</span>
                                    @endif
                                </td>
                                <td class="px-4 text-center">
                                    @if ($feedback->transaksi)
                                        <a href="{{ route('admin.transaksi.show', $feedback->transaksi->id) }}" class="btn btn-sm btn-outline-info" title="Detail Laporan">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data tanggapan atau feedback.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection