@extends('layouts.app')

@section('title', 'Ubah Akar Penyebab')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Akar Penyebab</h1>
        </div>
    </div>

    <form action="/akar-penyebab/{{ $rootCause->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Akar Penyebab</label>
            <input type="text" name="cause">
        </div>

        <div class="form-group">
            <label>Sumber</label>
            <select name="source" id="source">
                <option value="" disabled selected hidden>Pilih sumber</option>
                <option value="Internal">Internal</option>
                <option value="Eksternal">Eksternal</option>
                <option value="Internal dan Eksternal">Internal dan Eksternal</option>
            </select>
        </div>

        <div class="form-actions">
            <a href="/akar-penyebab/{{ $rootCause->risk_id }}" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection