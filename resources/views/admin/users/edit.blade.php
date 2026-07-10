@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; }
    .form-control:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
</style>

<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted fw-medium small">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <h3 class="fw-bold mb-1 text-dark mt-2">Edit <span class="text-brand-orange">User</span></h3>
        <span class="text-muted small">Perbarui data user: {{ $user->name }}</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card card-modern p-4">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold text-dark">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- No. Telp -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold text-dark">No. Telp <span class="text-muted">(Opsional)</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $user->phone_number) }}">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold text-dark">Role <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                            <option value="kasir" @selected(old('role', $user->role) == 'kasir')>Kasir</option>
                            <option value="owner" @selected(old('role', $user->role) == 'owner')>Owner</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <!-- Password Baru (Opsional) -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold text-dark">Password Baru <span class="text-muted">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Minimal 8 karakter">
                        <small class="text-muted">Minimal 8 karakter, gunakan kombinasi huruf dan angka</small>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold text-dark">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary fw-bold px-4 flex-grow-1 rounded-pill">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-brand-orange fw-bold px-4 flex-grow-1 rounded-pill">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
