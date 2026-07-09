@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="page-header">
        <h2>Edit Data Mahasiswa: {{ $mahasiswa->nama }}</h2>
        <a href="{{ route('mahasiswa.index') }}" style="color:#64748b; font-size:14px;">← Kembali</a>
    </div>

    <div class="form-card">
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('mahasiswa._form', ['mahasiswa' => $mahasiswa])
            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('mahasiswa.index') }}" style="padding:8px 16px; color:#64748b; font-size:14px; text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>
@endsection

