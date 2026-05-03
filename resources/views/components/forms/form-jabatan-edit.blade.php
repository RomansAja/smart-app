@extends('layouts.app')

@section('title', 'Ubah Jabatan')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Jabatan</h1>
        </div>
    </div>

    <form action="/jabatan/{{ $position->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Jabatan</label>
            <input type="text" name="name" value="{{ $position->name }}">
        </div>

        <div class="form-group">
            <label>Deskripsi Jabatan</label>
            <textarea name="description">{{ $position->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Kode Jabatan</label>
            <input type="text" name="code" value="{{ $position->code }}">
        </div>

        <div class="form-actions">
            <a href="/jabatan" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection