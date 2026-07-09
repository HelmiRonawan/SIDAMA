@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="page-header">
        <h2>Edit Pengguna: {{ $user->name }}</h2>
        <a href="{{ route('users.index') }}" style="color:#64748b; font-size:14px;">← Kembali</a>
    </div>

    <div class="form-card">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('users._form')
            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('users.index') }}" style="padding:8px 16px; color:#64748b; font-size:14px; text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>
@endsection
