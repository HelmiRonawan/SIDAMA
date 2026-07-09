@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="page-header">
        <h2>Tambah Pengguna Baru</h2>
        <a href="{{ route('users.index') }}" style="color:#64748b; font-size:14px;">← Kembali</a>
    </div>

    <div class="form-card">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            @include('users._form')
            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" style="padding:8px 16px; color:#64748b; font-size:14px; text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>
@endsection
