@extends('layouts.siswa')

@section('content')
<div class="container-fluid px-2 px-md-4 py-3">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tanggapan & Feedback Laporan</h3>
        <p class="text-muted mb-0">Lihat tindak lanjut admin dan berikan penilaian atau komentar Anda.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Laporan & Kategori</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Tanggapan Admin</th>
                            <th class="py-3">Feedback Anda</th>
                            <th class="py-3 px-4 text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($feedbacks as $feedback)
                            <tr>
                                <td class="px-4 fw-medium">{{ $loop->iteration }}</td>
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
                                        <span class="text-muted fst-italic">Belum dikirim</span>
                                    @endif
                                </td>
                                <td class="px-4 text-center">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#feedbackModal{{ $feedback->id }}">
                                        <i class="bi bi-chat-dots me-1"></i> {{ $feedback->comment ? 'Ubah' : 'Beri Feedback' }}
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="feedbackModal{{ $feedback->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('siswa.feedback.update', $feedback->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Feedback Laporan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label text-muted small mb-1">Laporan:</label>
                                                    <div class="fw-semibold">{{ $feedback->transaksi?->transaction ?? '-' }}</div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label text-muted small mb-1">Tanggapan Admin:</label>
                                                    <div class="p-2 bg-light rounded border">{{ $feedback->response ?? '-' }}</div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="comment{{ $feedback->id }}" class="form-label fw-bold">Komentar / Feedback Anda <span class="text-danger">*</span></label>
                                                    <textarea class="form-control" id="comment{{ $feedback->id }}" name="comment" rows="4" placeholder="Tulis tanggapan Anda terkait penanganan laporan ini..." required>{{ old('comment', $feedback->comment) }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Kirim Feedback</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada tanggapan dari admin untuk laporan Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection