@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="page-header">
        <h2>Manajemen Pengguna</h2>
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('users.index') }}" class="search-bar">
        <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
        @if(request('search'))
            <a href="{{ route('users.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span style="font-size:11px; background:#fef9c3; color:#854d0e; padding:1px 7px; border-radius:99px; margin-left:6px;">Anda</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @php
                                $roleColors = ['admin' => '#fef08a;color:#713f12', 'petugas' => '#bfdbfe;color:#1e3a5f', 'mobile_user' => '#d1fae5;color:#064e3b'];
                                $rc = $roleColors[$user->role] ?? '#e2e8f0;color:#374151';
                            @endphp
                            <span style="font-size:11px; background:{{ explode(';', $rc)[0] }}; {{ explode(';', $rc)[1] }}; padding:2px 9px; border-radius:99px; font-weight:600;">
                                {{ $user->role_label }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('users.edit', $user->id) }}" class="link-edit">Edit</a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Yakin hapus akun {{ $user->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-delete">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($users->hasPages())
            <div class="pagination-wrap">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
