
@extends('layouts.admin.app')

@section('content')
    {{-- Start Main Content --}}

    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 011-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('user.index') }}">User</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Tambah User
                </li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4">Tambah User</h1>
                <p class="mb-0">Form untuk menambahkan data user baru.</p>
            </div>

            <div>
                <a href="{{ route('user.index') }}" class="btn btn-dark">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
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

        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">

                    <form action="{{ route('user.store') }}" method="POST">
                        @csrf

                        <div class="row mb-4">

                            {{-- Kolom Name dan Email --}}
                            <div class="col-lg-4 col-sm-6">

                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" class="form-control"
                                        name="name" value="{{ old('name') }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" class="form-control"
                                        name="email" value="{{ old('email') }}" required>
                                </div>

                            </div>

                            {{-- Kolom Password --}}
                            <div class="col-lg-4 col-sm-6">

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" class="form-control"
                                        name="password" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">
                                        Confirm Password
                                    </label>
                                    <input type="password" id="password_confirmation"
                                        class="form-control" name="password_confirmation" required>
                                </div>

                            </div>

                            {{-- Kolom Role --}}
                            <div class="col-lg-4 col-sm-6">

                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>

                                    <select name="role" id="role" class="form-select" required>
                                        <option value="">Pilih Role</option>

                                        <option value="Super Admin"
                                            @selected(old('role') == 'Super Admin')>
                                            Super Admin
                                        </option>

                                        <option value="Pelanggan"
                                            @selected(old('role') == 'Pelanggan')>
                                            Pelanggan
                                        </option>

                                        <option value="Mitra"
                                            @selected(old('role') == 'Mitra')>
                                            Mitra
                                        </option>
                                    </select>

                                    @error('role')
                                        <div class="text-danger mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                        {{-- Buttons --}}
                        <div>
                            <button type="submit" class="btn btn-dark">
                                Simpan
                            </button>

                            <a href="{{ route('user.index') }}"
                                class="btn btn-outline-warning ms-2">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- End Main Content --}}
@endsection
