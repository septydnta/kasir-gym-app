@extends(auth()->user()->role === 'kasir' ? 'layouts.kasir' : 'layouts.admin')

@section('title', 'Pengaturan Profil - Hasya Gym')

@section('content')
<style>
    .profile-avatar-container {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 1.5rem;
    }

    .profile-avatar-preview {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        background-color: #f8fafc;
        transition: all 0.3s ease;
    }

    .avatar-upload-overlay {
        position: absolute;
        bottom: 0;
        right: 0;
        background-color: #f26822;
        color: #fff;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(242, 104, 34, 0.4);
        transition: all 0.2s ease;
        border: 3px solid #fff;
    }

    .avatar-upload-overlay:hover {
        background-color: #d95a1c;
        transform: scale(1.05);
    }

    .profile-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        background-color: #ffffff;
    }

    .form-control:focus {
        border-color: #f26822;
        box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.15);
    }

    .btn-brand-orange {
        background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important;
        color: white;
        border: none;
        border-radius: 30px;
        font-weight: 700;
        padding: 10px 30px;
        transition: all 0.3s ease;
    }

    .btn-brand-orange:hover {
        background: linear-gradient(135deg, #d95a1c 0%, #ff803d 100%) !important;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(242, 104, 34, 0.3);
    }
</style>

<div class="container-fluid py-3">
    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bolder text-dark mb-1" style="letter-spacing: -0.5px;">Pengaturan <span class="text-brand-orange">Profil</span></h4>
        <p class="text-muted small">Kelola informasi data diri dan keamanan akun Anda di sini.</p>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Alert Error validation -->
    @if($errors->any() && !($errors->has('current_password') || $errors->has('password')))
        <div class="alert alert-danger d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-times-circle fs-4 me-3"></i>
            <div class="fw-medium">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        @if(!str_contains($error, 'Password') && !str_contains($error, 'password'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Foto Profil -->
        <div class="col-lg-4 col-xl-3">
            <div class="card profile-card p-4 text-center">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    @method('PUT')

                    <div class="profile-avatar-container">
                        @if($user->photo_profile)
                            <img src="{{ \App\Support\MediaStorage::url($user->photo_profile) }}" alt="Foto Profil" class="profile-avatar-preview" id="avatarPreview">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=f26822&color=fff&size=150" alt="Avatar" class="profile-avatar-preview" id="avatarPreview">
                        @endif
                        
                        <label for="photoInput" class="avatar-upload-overlay">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" name="photo" id="photoInput" class="d-none" accept="image/*">
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                    <span class="badge bg-brand-orange-subtle text-brand-orange text-uppercase fw-bold px-3 py-2 rounded-pill small mb-4">
                        {{ $user->role }}
                    </span>

                    <p class="text-muted small text-start border-top pt-3 mb-0" style="line-height: 1.5;">
                        <i class="fas fa-info-circle me-1"></i> Format foto: JPG, JPEG, PNG, atau WEBP. Maksimal ukuran file adalah 2MB.
                    </p>
            </div>
        </div>

        <!-- Kolom Kanan: Detail Biodata & Password -->
        <div class="col-lg-8 col-xl-9">
            <div class="card profile-card p-4 p-md-5">
                <h5 class="fw-bolder text-dark mb-4 pb-2 border-bottom">Informasi Diri</h5>
                
                <div class="row g-3 mb-5">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-bold text-secondary small text-uppercase">Nama Lengkap</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" id="name" class="form-control border-start-0 py-2.5 @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold text-secondary small text-uppercase">Alamat Email</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control border-start-0 py-2.5 @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-bold text-secondary small text-uppercase">Nomor Telepon</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" id="phone" class="form-control border-start-0 py-2.5 @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone_number) }}" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                </div>

                <h5 class="fw-bolder text-dark mb-4 pb-2 border-bottom">Ubah Keamanan Password</h5>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="current_password" class="form-label fw-bold text-secondary small text-uppercase">Password Saat Ini</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" name="current_password" id="current_password" class="form-control border-start-0 py-2.5 @error('current_password') is-invalid @enderror" placeholder="Masukkan password lama...">
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-bold text-secondary small text-uppercase">Password Baru</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-key"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-start-0 py-2.5 @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter...">
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-bold text-secondary small text-uppercase">Konfirmasi Password Baru</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-shield-alt"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-start-0 py-2.5" placeholder="Masukkan ulang password...">
                        </div>
                    </div>
                </div>

                <div class="text-end mt-5">
                    <button type="submit" class="btn btn-brand-orange shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('photoInput');
        const avatarPreview = document.getElementById('avatarPreview');

        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
