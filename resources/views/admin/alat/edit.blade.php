@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow p-4">
        <h2 class="mb-4">Edit Data Alat</h2>

        <form action="{{ route('alat.update', $alat->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Nama Alat -->
            <div class="mb-3">
                <label class="form-label">Nama Alat</label>

                <input type="text"
                       name="nama_alat"
                       class="form-control"
                       value="{{ old('nama_alat', $alat->nama_alat) }}"
                       required>

                @error('nama_alat')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- Stok -->
            <div class="mb-3">
                <label class="form-label">Stok</label>

                <input type="number"
                       name="stok"
                       class="form-control"
                       value="{{ old('stok', $alat->stok) }}"
                       required>

                @error('stok')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- Tombol -->
            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('alat.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>

</div>

@endsection