@extends('layouts.app')

@section('title', 'Tambah Pengendalian Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Pengendalian Risiko</h1>
        </div>
    </div>

    <form action="/pengendalian-risiko/{{ $risk->id }}" method="POST" class="form-page">
        @csrf

        <div class="form-group">
            <label>Nama Pengendalian Risiko</label>
            <input type="text" name="title">
        </div>

        <div class="form-group">
            <label>Uraian Keterangan</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Hambatan</label>
            <input type="text" name="obstacle">
        </div>

        <div class="form-group">
            <label>Waktu Jatuh Tempo</label>
            <input type="text" name="due_date">
        </div>

        <div class="form-group">
            <label>Waktu Realisasi</label>
            <input type="text" name="realization_date">
        </div>

        <div class="form-actions">
            <a href="/pengendalian-risiko/{{ $risk->id }}" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection