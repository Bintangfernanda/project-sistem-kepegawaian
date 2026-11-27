@extends('layouts.app')

@section('title', 'Tambah Pegawai - SIMPEG & Payroll')
@section('page_title', 'Tambah Data Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Pegawai Baru</h3>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            @include('employees._form')

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">Simpan Data Pegawai</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
