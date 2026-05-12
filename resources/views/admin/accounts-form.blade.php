@extends('layouts.admin')
@section('title', (isset($account) ? 'Edit' : 'Tambah') . ' Akun - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_account.css') }}">
@endpush

@section('content')

    <div class="main-content">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="header-title">
                <i class="fas fa-users-cog header-icon"></i>
                <span>Manajemen Akun</span>
            </div>
            <div class="header-divider"></div>
        </div>

        {{-- Tab Navigasi (Daftar Akun link, Tambah/Edit aktif) --}}
        <div class="account-tabs">
            <a href="{{ route('admin.accounts.index') }}" class="tab-button" id="list-tab" style="text-decoration:none;">
                <i class="fas fa-list"></i>
                <span>Daftar Akun</span>
            </a>
            <a href="{{ route('admin.accounts.create') }}" class="tab-button active" id="add-tab"
                style="text-decoration:none;">
                <i class="fas fa-{{ isset($account) ? 'user-edit' : 'user-plus' }}"></i>
                <span>{{ isset($account) ? 'Edit Akun' : 'Tambah Akun' }}</span>
            </a>
        </div>

        {{-- Form Container --}}
        <div id="account-form-container" class="account-form-container fade-in" style="display:block;">

            <h2 class="form-title">{{ isset($account) ? 'Edit Akun' : 'Tambah Akun Baru' }}</h2>

            {{-- Error Display --}}
            @if($errors->any())
                <div
                    style="background:#fff3f3; border-left:4px solid #f44336; border-radius:8px; padding:14px 18px; margin-bottom:20px;">
                    <div style="color:#f44336; font-weight:600; margin-bottom:8px;">
                        <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:
                    </div>
                    <ul style="margin:0; padding-left:20px; color:#666;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form id="account-form"
                action="{{ isset($account) ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}"
                method="POST">
                @csrf
                @if(isset($account)) @method('PUT') @endif

                <div class="form-grid">

                    {{-- Nama Pemilik --}}
                    <div class="form-group">
                        <label for="fullname" class="form-label">Nama Pemilik</label>
                        <input type="text" name="full_name" id="fullname" class="form-input"
                            placeholder="Masukkan nama lengkap" value="{{ old('full_name', $account->full_name ?? '') }}"
                            required>
                    </div>

                    {{-- Username --}}
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-input" placeholder="Masukkan username"
                            value="{{ old('username', $account->username ?? '') }}" required>
                    </div>

                    {{-- Role --}}
                    <div class="form-group">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Pilih role</option>
                            @foreach($roles as $r)
                                <option value="{{ $r }}" {{ old('role', $account->role ?? '') === $r ? 'selected' : '' }}>
                                    {{ ucfirst($r) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password
                            @if(isset($account))
                                <span style="font-weight:400; font-size:13px; color:#888;">(kosongkan jika tidak diubah)</span>
                            @endif
                        </label>
                        <div class="password-container">
                            <input type="password" name="password" id="password" class="form-input"
                                placeholder="Masukkan password" {{ isset($account) ? '' : 'required' }}>
                            <button type="button" class="toggle-password" id="toggle-password-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="form-group">
                        <label for="confirm-password" class="form-label">Konfirmasi Password</label>
                        <div class="password-container">
                            <input type="password" name="password_confirmation" id="confirm-password" class="form-input"
                                placeholder="Konfirmasi password" {{ isset($account) ? '' : 'required' }}>
                        </div>
                    </div>

                </div>

                {{-- Form Footer --}}
                <div class="form-footer">
                    <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary" id="cancel-btn"
                        style="text-decoration:none;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary" id="save-btn">
                        <i class="fas fa-save"></i>
                        {{ isset($account) ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ===== TOGGLE PASSWORD VISIBILITY =====
            const toggleBtn = document.getElementById('toggle-password-btn');
            const passInput = document.getElementById('password');

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }

            // ===== VALIDASI KONFIRMASI PASSWORD CLIENT-SIDE =====
            const confirmInput = document.getElementById('confirm-password');
            if (confirmInput && passInput) {
                confirmInput.addEventListener('input', function () {
                    if (passInput.value && this.value && this.value !== passInput.value) {
                        this.setCustomValidity('Password tidak cocok');
                    } else {
                        this.setCustomValidity('');
                    }
                });

                passInput.addEventListener('input', function () {
                    if (confirmInput.value) {
                        if (this.value !== confirmInput.value) {
                            confirmInput.setCustomValidity('Password tidak cocok');
                        } else {
                            confirmInput.setCustomValidity('');
                        }
                    }
                });
            }

            // ===== WARNA SELECT ROLE =====
            const roleSelect = document.getElementById('role');
            function updateSelectColor(sel) {
                sel.style.color = sel.value ? '#43a047' : '#757575';
            }
            if (roleSelect) {
                updateSelectColor(roleSelect);
                roleSelect.addEventListener('change', function () { updateSelectColor(this); });
            }

            // ===== AUTO-HIDE FLASH =====
            const flash = document.getElementById('flashNotif');
            if (flash) {
                setTimeout(() => {
                    flash.style.opacity = '0';
                    setTimeout(() => flash.remove(), 300);
                }, 3000);
            }
        });
    </script>
@endpush