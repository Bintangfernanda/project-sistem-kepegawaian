@extends('layouts.app')

@section('title', 'Input Gaji - SIMPEG & Payroll')
@section('page_title', 'Input Gaji Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Input Penggajian</h3>
        <a href="{{ route('payrolls.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('payrolls.store') }}" method="POST">
            @csrf
            @include('payrolls._form')

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">Simpan Data Gaji</button>
                <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
