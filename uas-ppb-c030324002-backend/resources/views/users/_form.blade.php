@if($errors->any())
    <div class="form-errors">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php $u = $user ?? null; @endphp

<div class="form-group">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $u->name ?? '') }}" placeholder="Masukkan nama lengkap" required>
</div>

<div class="form-group">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $u->email ?? '') }}" placeholder="contoh@poliban.ac.id" required>
</div>

<div class="form-group">
    <label class="form-label">Role</label>
    <select name="role" class="form-control" required>
        @php $selectedRole = old('role', $u->role ?? 'petugas'); @endphp
        <option value="admin"       {{ $selectedRole === 'admin'       ? 'selected' : '' }}>Admin</option>
        <option value="petugas"     {{ $selectedRole === 'petugas'     ? 'selected' : '' }}>Petugas</option>
        <option value="mobile_user" {{ $selectedRole === 'mobile_user' ? 'selected' : '' }}>Pengguna Mobile</option>
    </select>
</div>

<div class="form-group">
    <label class="form-label">
        Password {{ $u ? '(Kosongkan jika tidak ingin mengubah)' : '' }}
    </label>
    <input type="password" name="password" class="form-control"
           placeholder="{{ $u ? 'Isi hanya jika ingin ganti password' : 'Minimal 8 karakter' }}"
           {{ $u ? '' : 'required' }}>
</div>

<div class="form-group">
    <label class="form-label">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control"
           placeholder="Ulangi password" {{ $u ? '' : 'required' }}>
</div>
