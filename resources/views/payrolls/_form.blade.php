@php
    $isEdit = isset($payroll);
    $selectedEmp = old('employee_id', $payroll->employee_id ?? ($selectedEmployeeId ?? ''));
@endphp

<div class="form-grid">
    <div class="form-group">
        <label class="form-label" for="employee_id">Pegawai *</label>
        <select id="employee_id" name="employee_id" class="form-control" required>
            <option value="">-- Pilih Pegawai --</option>
            @foreach ($employees as $emp)
                <option
                    value="{{ $emp->id }}"
                    data-gaji="{{ $emp->gaji_pokok_default }}"
                    data-tunjangan="{{ $emp->tunjangan_default }}"
                    {{ (string) $selectedEmp === (string) $emp->id ? 'selected' : '' }}
                >
                    {{ $emp->nip }} - {{ $emp->nama }} ({{ $emp->departemen }})
                </option>
            @endforeach
        </select>
        @error('employee_id') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="periode_bulan">Bulan Periode *</label>
        <select id="periode_bulan" name="periode_bulan" class="form-control" required>
            @foreach ($daftarBulan as $num => $nama)
                <option value="{{ $num }}" {{ (int) old('periode_bulan', $payroll->periode_bulan ?? $defaultBulan) === $num ? 'selected' : '' }}>
                    {{ $nama }}
                </option>
            @endforeach
        </select>
        @error('periode_bulan') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="periode_tahun">Tahun Periode *</label>
        <input type="number" id="periode_tahun" name="periode_tahun" class="form-control" min="2020" max="2100" value="{{ old('periode_tahun', $payroll->periode_tahun ?? $defaultTahun) }}" required>
        @error('periode_tahun') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="gaji_pokok">Gaji Pokok (Rp) *</label>
        <input type="number" id="gaji_pokok" name="gaji_pokok" class="form-control calc-field" min="0" step="1000" value="{{ old('gaji_pokok', $payroll->gaji_pokok ?? 0) }}" required>
        @error('gaji_pokok') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="tunjangan">Tunjangan (Rp) *</label>
        <input type="number" id="tunjangan" name="tunjangan" class="form-control calc-field" min="0" step="1000" value="{{ old('tunjangan', $payroll->tunjangan ?? 0) }}" required>
        @error('tunjangan') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="bonus">Bonus (Rp) *</label>
        <input type="number" id="bonus" name="bonus" class="form-control calc-field" min="0" step="1000" value="{{ old('bonus', $payroll->bonus ?? 0) }}" required>
        @error('bonus') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="lembur">Uang Lembur (Rp) *</label>
        <input type="number" id="lembur" name="lembur" class="form-control calc-field" min="0" step="1000" value="{{ old('lembur', $payroll->lembur ?? 0) }}" required>
        @error('lembur') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="potongan">Potongan (BPJS / Pajak / Lainnya) (Rp) *</label>
        <input type="number" id="potongan" name="potongan" class="form-control calc-field" min="0" step="1000" value="{{ old('potongan', $payroll->potongan ?? 0) }}" required>
        @error('potongan') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="status_pembayaran">Status Pembayaran *</label>
        <select id="status_pembayaran" name="status_pembayaran" class="form-control" required>
            @foreach ($statusList as $status)
                <option value="{{ $status }}" {{ old('status_pembayaran', $payroll->status_pembayaran ?? 'Belum Dibayar') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
        @error('status_pembayaran') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="tanggal_bayar">Tanggal Pembayaran</label>
        <input type="date" id="tanggal_bayar" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', $isEdit && $payroll->tanggal_bayar ? $payroll->tanggal_bayar->format('Y-m-d') : '') }}">
        @error('tanggal_bayar') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="catatan">Catatan</label>
    <textarea id="catatan" name="catatan" rows="2" class="form-control" placeholder="Keterangan tambahan slip gaji (opsional)">{{ old('catatan', $payroll->catatan ?? '') }}</textarea>
    @error('catatan') <span class="form-error">{{ $message }}</span> @enderror
</div>

<div class="alert alert-info" style="display:flex; justify-content:space-between; align-items:center; margin-top:12px;">
    <span>Estimasi Total Gaji Bersih Diterima:</span>
    <strong id="preview-total" class="font-mono" style="font-size:18px;">Rp 0</strong>
</div>

@push('scripts')
<script>
(function () {
    const employeeSelect = document.getElementById('employee_id');
    const gajiInput = document.getElementById('gaji_pokok');
    const tunjanganInput = document.getElementById('tunjangan');
    const bonusInput = document.getElementById('bonus');
    const lemburInput = document.getElementById('lembur');
    const potonganInput = document.getElementById('potongan');
    const previewEl = document.getElementById('preview-total');
    const isEdit = {{ $isEdit ? 'true' : 'false' }};

    function formatRupiah(val) {
        return 'Rp ' + Number(val).toLocaleString('id-ID');
    }

    function updatePreview() {
        const total = Math.max(0,
            (parseInt(gajiInput.value || 0, 10)) +
            (parseInt(tunjanganInput.value || 0, 10)) +
            (parseInt(bonusInput.value || 0, 10)) +
            (parseInt(lemburInput.value || 0, 10)) -
            (parseInt(potonganInput.value || 0, 10))
        );
        previewEl.textContent = formatRupiah(total);
    }

    function applyEmployeeDefaults(force) {
        const opt = employeeSelect.options[employeeSelect.selectedIndex];
        if (!opt || !opt.value) return;
        if (force || (parseInt(gajiInput.value || 0, 10) === 0 && parseInt(tunjanganInput.value || 0, 10) === 0)) {
            gajiInput.value = opt.dataset.gaji || 0;
            tunjanganInput.value = opt.dataset.tunjangan || 0;
            updatePreview();
        }
    }

    employeeSelect.addEventListener('change', function () {
        if (!isEdit) {
            applyEmployeeDefaults(true);
        }
    });

    document.querySelectorAll('.calc-field').forEach(function (el) {
        el.addEventListener('input', updatePreview);
    });

    if (!isEdit) {
        applyEmployeeDefaults(false);
    }
    updatePreview();
})();
</script>
@endpush
