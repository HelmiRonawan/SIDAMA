@php
    $m = $mahasiswa ?? null;
@endphp

@if ($errors->any())
    <div class="form-errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" class="form-control"
           value="{{ old('nim', $m->nim ?? '') }}" placeholder="Contoh: C030324002">
</div>

<div class="form-group">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control"
           value="{{ old('nama', $m->nama ?? '') }}" placeholder="Nama lengkap mahasiswa">
</div>

<div class="form-group">
    <label class="form-label">Jenis Kelamin</label>
    <div style="display:flex; gap:20px; margin-top:4px;">
        <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
            <input type="radio" name="jenis_kelamin" value="Laki-Laki"
                {{ old('jenis_kelamin', $m->jenis_kelamin ?? '') == 'Laki-Laki' ? 'checked' : '' }}>
            Laki-Laki
        </label>
        <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
            <input type="radio" name="jenis_kelamin" value="Perempuan"
                {{ old('jenis_kelamin', $m->jenis_kelamin ?? '') == 'Perempuan' ? 'checked' : '' }}>
            Perempuan
        </label>
    </div>
</div>

<div class="form-group">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" class="form-control"
           value="{{ old('tanggal_lahir', isset($m->tanggal_lahir) ? $m->tanggal_lahir->format('Y-m-d') : '') }}">
</div>

<div class="form-group">
    <label class="form-label">Tempat Lahir</label>
    <input type="text" name="tempat_lahir" class="form-control"
           value="{{ old('tempat_lahir', $m->tempat_lahir ?? '') }}" placeholder="Kota tempat lahir">
</div>

<div class="form-group">
    <label class="form-label">Jurusan</label>
    <select name="jurusan" class="form-control">
        @php
            $jurusanList = ['Teknik Informatika', 'Teknik Elektro', 'Teknik Mesin', 'Akuntansi', 'Administrasi Bisnis'];
            $selected = old('jurusan', $m->jurusan ?? '');
        @endphp
        @foreach ($jurusanList as $j)
            <option value="{{ $j }}" {{ $selected == $j ? 'selected' : '' }}>{{ $j }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label class="form-label">Tahun Masuk</label>
    <input type="number" name="tahun_masuk" class="form-control"
           min="2000" max="{{ date('Y') }}"
           value="{{ old('tahun_masuk', $m->tahun_masuk ?? date('Y')) }}">
</div>

