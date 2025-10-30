@extends('layouts.app')

@section('title','Edit Mahasiswa')

@section('content')
<div class="card card-elegant">
  <div class="card-header bg-white"><h5 class="mb-0">Edit Mahasiswa</h5></div>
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

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" required value="{{ old('nim', $mahasiswa->nim) }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required value="{{ old('nama', $mahasiswa->nama) }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Prodi</label>
        <input type="text" name="prodi" class="form-control" required value="{{ old('prodi', $mahasiswa->prodi) }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}">
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
      </div>

      <button class="btn btn-warning">Update</button>
      <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
@endsection
