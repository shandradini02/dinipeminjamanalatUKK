@extends('layouts.app')

@section('content')

<div class="container">
    <h1>Data Alat</h1>

    <a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">
        Tambah Alat
    </a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Stok</th>
        </tr>

        @foreach($alat as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a->nama_alat }}</td>
            <td>{{ $a->stok }}</td>
        </tr>
        @endforeach
    </table>
</div>

@endsection