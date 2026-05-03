@extends('layouts.app')

@section('title', 'Ubah Kejadian Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Kejadian Risiko</h1>
        </div>
    </div>

    <form action="/kejadian-risiko/{{ $riskEvent->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Risiko</label>
            <select name="risk_id" id="risk_id">
                <option value="" disabled selected hidden>Pilih risiko</option>
                @foreach($risks as $risk)
                <option value="{{ $risk->id }}">{{ $risk->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Uraian Kejadian</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-group">
            <label>Waktu Kejadian</label>
            <input type="text" name="date">
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="location">
        </div>

        <div class="form-group">
            <label>Akar Penyebab</label>
            <select name="risk_root_cause_id" id="risk_root_cause_id">
                <option value="" disabled selected hidden>Pilih akar penyebab</option>
                @foreach($risk->root_cause as $cause)
                <option value="{{ $cause->id }}">{{ $cause->cause }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <a href="/kejadian-risiko" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection