@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; }
    .table th { font-weight: 600; font-size: 0.85rem; color: #555; background-color: #f8f9fa; }
    .badge-role-admin { background-color: #e3effc; color: #1d61d1; }
    .badge-role-kasir { background-color: #e8f5e9; color: #2e7d32; }
    .badge-role-owner { background-color: #fff3e0; color: #e65100; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Manajemen <span class="text-brand-orange">User</span></h3>
            <span class="text-muted small">Kelola akun user admin, kasir, dan owner</span>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-brand-orange btn-sm rounded-pill px-4 fw-bold shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('success') }}</div>
        </div>
    @endif

    <div class="card card-modern p-2">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td class="fw-bold text-muted">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </td>
                            <td>
                                <small class="text-muted">{{ $user->email }}</small>
                            </td>
                            <td>
                                <small class="text-muted">{{ $user->phone_number ?? '-' }}</small>
                            </td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge badge-role-admin px-3 py-2 fw-bold">Admin</span>
                                @elseif($user->role == 'kasir')
                                    <span class="badge badge-role-kasir px-3 py-2 fw-bold">Kasir</span>
                                @elseif($user->role == 'owner')
                                    <span class="badge badge-role-owner px-3 py-2 fw-bold">Owner</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold me-2 shadow-sm" title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fs-2 mb-3 d-block opacity-50"></i>
                                <span>Belum ada user terdaftar</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
