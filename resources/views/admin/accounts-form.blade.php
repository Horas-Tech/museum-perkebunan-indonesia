@extends('layouts.admin')
@section('title', (isset($account) ? 'Edit' : 'Tambah') . ' Akun — Admin Musperin')
@section('breadcrumb', isset($account) ? 'Edit Akun' : 'Tambah Akun')

@section('content')
    @php
        $passwordWrapCls = 'password-container relative flex items-center';
        $passwordInputCls = 'adm-input pr-[44px]';
        $passwordToggleCls = 'toggle-password absolute right-[6px] w-[34px] h-[34px] [border:none] rounded-[8px] bg-transparent text-adm-text-muted inline-flex items-center justify-center cursor-pointer [transition:background_0.18s_ease,color_0.18s_ease] hover:bg-adm-surface-muted hover:text-adm-primary-dark';
    @endphp
    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-users-gear"></i></span>
            <div>
                <h1 class="adm-page-title">{{ isset($account) ? 'Edit Akun' : 'Tambah Akun Baru' }}</h1>
                <p class="adm-page-subtitle">Atur identitas pengguna, peran akses, dan kata sandi akun panel admin.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.accounts.index') }}" class="adm-switch-btn" id="list-tab">
                <i class="fas fa-list"></i> Daftar Akun
            </a>
            <a href="{{ route('admin.accounts.create') }}" class="adm-switch-btn active" id="add-tab">
                <i class="fas fa-{{ isset($account) ? 'user-pen' : 'user-plus' }}"></i>
                {{ isset($account) ? 'Edit Akun' : 'Tambah Akun' }}
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="adm-alert adm-alert-danger" role="alert">
            <i class="fas fa-circle-exclamation adm-alert-icon"></i>
            <div class="adm-alert-body">
                <div class="adm-alert-title">Terjadi kesalahan:</div>
                <ul class="adm-alert-list">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div id="account-form-container" class="adm-card">
        <h2 class="adm-form-section-title">
            <i class="fas fa-id-card"></i> Informasi Akun
        </h2>

        <form id="account-form"
              action="{{ isset($account) ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}"
              method="POST">
            @csrf
            @if(isset($account)) @method('PUT') @endif

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="fullname" class="adm-label">Nama Pemilik <span class="adm-required">*</span></label>
                    <input type="text" name="full_name" id="fullname" class="adm-input"
                           placeholder="Masukkan nama lengkap" value="{{ old('full_name', $account->full_name ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label for="username" class="adm-label">Username <span class="adm-required">*</span></label>
                    <input type="text" name="username" id="username" class="adm-input" placeholder="Masukkan username"
                           value="{{ old('username', $account->username ?? '') }}" required>
                </div>

                <div class="adm-field adm-field-full">
                    <label for="role" class="adm-label">Role Akses <span class="adm-required">*</span></label>
                    <select name="role" id="role" class="adm-select" required>
                        <option value="">Pilih role</option>
                        @foreach($roles as $r)
                            <option value="{{ $r }}" {{ old('role', $account->role ?? '') === $r ? 'selected' : '' }}>
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="password" class="adm-label">
                        Password
                        @if(!isset($account))<span class="adm-required">*</span>@endif
                    </label>
                    <div class="{{ $passwordWrapCls }}">
                        <input type="password" name="password" id="password" class="{{ $passwordInputCls }}"
                               placeholder="Masukkan password" {{ isset($account) ? '' : 'required' }}>
                        <button type="button" class="{{ $passwordToggleCls }}" id="toggle-password-btn" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <span class="adm-hint">
                        Minimal 8 karakter, mengandung huruf dan angka.@if(isset($account)) Kosongkan jika tidak ingin mengubah password.@endif
                    </span>
                </div>

                <div class="adm-field">
                    <label for="confirm-password" class="adm-label">
                        Konfirmasi Password
                        @if(!isset($account))<span class="adm-required">*</span>@endif
                    </label>
                    <div class="{{ $passwordWrapCls }}">
                        <input type="password" name="password_confirmation" id="confirm-password" class="{{ $passwordInputCls }}"
                               placeholder="Ulangi password" {{ isset($account) ? '' : 'required' }}>
                        <button type="button" class="{{ $passwordToggleCls }}" id="toggle-confirm-btn" aria-label="Tampilkan konfirmasi password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="adm-form-footer">
                <a href="{{ route('admin.accounts.index') }}" class="adm-btn adm-btn-secondary" id="cancel-btn">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="adm-btn adm-btn-primary" id="save-btn">
                    <i class="fas fa-save"></i>
                    {{ isset($account) ? 'Perbarui Akun' : 'Simpan Akun' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function wirePasswordToggle(btnId, inputId) {
                const btn = document.getElementById(btnId);
                const input = document.getElementById(inputId);
                if (!btn || !input) return;
                btn.addEventListener('click', function () {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !show);
                        icon.classList.toggle('fa-eye-slash', show);
                    }
                });
            }

            wirePasswordToggle('toggle-password-btn', 'password');
            wirePasswordToggle('toggle-confirm-btn', 'confirm-password');

            const passInput = document.getElementById('password');
            const confirmInput = document.getElementById('confirm-password');
            if (confirmInput && passInput) {
                const syncValidity = () => {
                    if (passInput.value && confirmInput.value && confirmInput.value !== passInput.value) {
                        confirmInput.setCustomValidity('Password tidak cocok');
                    } else {
                        confirmInput.setCustomValidity('');
                    }
                };
                confirmInput.addEventListener('input', syncValidity);
                passInput.addEventListener('input', syncValidity);
            }
        });
    </script>
@endpush
