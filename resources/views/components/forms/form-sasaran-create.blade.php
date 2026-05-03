@extends('layouts.app')

@section('title', 'Tambah Sasaran')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Sasaran</h1>
        </div>
    </div>

    <form action="/sasaran" method="POST" class="form-page">
        @csrf

        <div class="form-group">
            <label>Nama Sasaran</label>
            <input type="text" name="title">
        </div>

        <div class="form-group">
            <label>Deskripsi Sasaran</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Tahun Sasaran</label>
            <input type="number" min="1900" max="2100" step="1" name="year">
        </div>

        <div class="form-actions">
            <a href="/sasaran" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection