@extends('layouts.app')

@section('title','Beranda')

@section('content')
<div class="row align-items-center">
  <div class="col-md-7">
    <div class="card card-elegant p-4">
      <h1 class="fw-bold">Selamat Datang</h1>
      <p class="lead text-secondary">Sistem Informasi Data Mahasiswa Universitas Hindu Negeri I Gusti Bagus Sugriwa.</p>
      <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Lihat Data Mahasiswa</a>
    </div>
  </div>
  <div class="col-md-5 text-center">
    <img src="{{ asset('logo.png') }}" class="img-fluid" style="max-height:260px">
  </div>
</div>
@endsection
