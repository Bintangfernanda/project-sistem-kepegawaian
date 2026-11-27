@php
    $isEdit = isset($employee);
@endphp

<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="nip">NIP (Nomor Induk Pegawai) *</label>
        <input type="text" id="nip" name="nip" class="form-control" value="{{ old('nip', $employee->nip ?? '') }}" placeholder="Contoh: PEG-2026-009" required>
        @error('nip') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="nama">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $employee->nama ?? '') }}" placeholder="Nama lengkap pegawai" required>
        @error('nama') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="email">Email *</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $employee->email ?? '') }}" placeholder="nama@perusahaan.test" required>
        @error('email') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="telepon">Nomor Telepon</label>
        <input type="text" id="telepon" name="telepon" class="form-control" value="{{ old('telepon', $employee->telepon ?? '') }}" placeholder="08xxxxxxxxxx">
        @error('telepon') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="jabatan">Jabatan *</label>
        <input type="text" id="jabatan" name="jabatan" class="form-control" value="{{ old('jabatan', $employee->jabatan ?? '') }}" placeholder="Contoh: Staff Keuangan" required>
        @error('jabatan') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="departemen">Departemen *</label>
        <select id="departemen" name="departemen" class="form-control" required>
            <option value="">-- Pilih Departemen --</option>
            @foreach ($departemenList as $dept)
                <option value="{{ $dept }}" {{ old('departemen', $employee->departemen ?? '') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
        @error('departemen') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="status_kepegawaian">Status Kepegawaian *</label>
        <select id="status_kepegawaian" name="status_kepegawaian" class="form-control" required>
            @foreach ($statusList as $status)
                <option value="{{ $status }}" {{ old('status_kepegawaian', $employee->status_kepegawaian ?? 'Tetap') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
        @error('status_kepegawaian') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="tanggal_masuk">Tanggal Masuk *</label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $isEdit ? $employee->tanggal_masuk->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('tanggal_masuk') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="gaji_pokok_default">Gaji Pokok Acuan (Rp) *</label>
        <input type="number" id="gaji_pokok_default" name="gaji_pokok_default" class="form-control" min="0" step="1000" value="{{ old('gaji_pokok_default', $employee->gaji_pokok_default ?? 5000000) }}" required>
        @error('gaji_pokok_default') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="tunjangan_default">Tunjangan Tetap Acuan (Rp) *</label>
        <input type="number" id="tunjangan_default" name="tunjangan_default" class="form-control" min="0" step="1000" value="{{ old('tunjangan_default', $employee->tunjangan_default ?? 0) }}" required>
        @error('tunjangan_default') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3" class="form-control" placeholder="Alamat domisili pegawai">{{ old('alamat', $employee->alamat ?? '') }}</textarea>
    @error('alamat') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="form-group">
    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-weight:600;">
        <input type="checkbox" name="aktif" value="1" {{ old('aktif', $employee->aktif ?? true) ? 'checked' : '' }}>
        Pegawai berstatus aktif bekerja
    </label>
</div>
