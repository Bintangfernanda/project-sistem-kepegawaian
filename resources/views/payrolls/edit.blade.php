@extends('layouts.app')

@section('title', 'Edit Gaji - SIMPEG & Payroll')
@section('page_title', 'Edit Data Penggajian')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ubah Slip Gaji: {{ $payroll->employee->nama }} ({{ $payroll->namaBulan() }} {{ $payroll->periode_tahun }})</h3>
        <a href="{{ route('payrolls.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('payrolls.update', $payroll) }}" method="POST">
            @csrf
            @method('PUT')
            @include('payrolls._form')

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
