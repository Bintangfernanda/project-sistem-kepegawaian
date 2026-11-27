@extends('layouts.app')

@section('title', 'Edit Pegawai - SIMPEG & Payroll')
@section('page_title', 'Edit Data Pegawai')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Ubah Data: {{ $employee->nama }}</h3>
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            @include('employees._form')

            <div class="actions-row" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
