@extends('layouts.app')

@section('title', 'Tambah Daftar Pemantauan')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Daftar Pemantauan</h1>
        </div>
    </div>

    <form action="/daftar-pemantauan" method="POST" class="form-page">
        @csrf

        <div class="form-group">
            <label>Nama Daftar Pemantauan</label>
            <input type="text" name="name">
        </div>

        <div class="form-group">
            <label>Deskripsi Daftar Pemantauan</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Kode Daftar Pemantauan</label>
            <input type="text" name="code">
        </div>

        <div class="form-actions">
            <a href="/jabatan" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection