@extends('layouts.app')

@section('title','Tambah Mahasiswa')

@section('content')
<div class="card card-elegant">
  <div class="card-header bg-white"><h5 class="mb-0">Tambah Mahasiswa</h5></div>
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" required value="{{ old('nim') }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required value="{{ old('nama') }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Prodi</label>
        <input type="text" name="prodi" class="form-control" required value="{{ old('prodi') }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required value="{{ old('tanggal_lahir') }}">
      </div>
      <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
          </div>

          <button class="btn btn-primary">Simpan</button>
          <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
    @endsection