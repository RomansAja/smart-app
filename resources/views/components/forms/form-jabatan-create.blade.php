@extends('layouts.app')

@section('title', 'Tambah Jabatan')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Jabatan</h1>
        </div>
    </div>

    <form action="/jabatan" method="POST" class="form-page">
        @csrf

        <div class="form-group">
            <label>Nama Jabatan</label>
            <input type="text" name="name">
        </div>

        <div class="form-group">
            <label>Deskripsi Jabatan</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Kode Jabatan</label>
            <input type="text" name="code">
        </div>

        <div class="form-actions">
            <a href="/jabatan" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection