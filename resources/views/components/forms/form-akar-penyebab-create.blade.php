@extends('layouts.app')

@section('title', 'Tambah Akar Penyebab')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Akar Penyebab</h1>
        </div>
    </div>

    <form action="/akar-penyebab/{{ $risk->id }}" method="POST" class="form-page">
        @csrf

        {{-- <div class="form-group">
            <label>Risiko</label>
            <select name="risk_id" id="risk_id">
                <option value="" disabled selected hidden>Pilih risiko</option>
                @foreach($risks as $risk)
                <option value="{{ $risk->id }}">{{ $risk->name }}</option>
                @endforeach
            </select>
        </div> --}}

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
            <a href="/akar-penyebab/{{ $risk->id }}" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection