@extends('layouts.app')

@section('title', 'Ubah Pengendalian Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Pengendalian Risiko</h1>
        </div>
    </div>

    <form action="/pengendalian-risiko/{{ $riskControl->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pengendalian Risiko</label>
            <input type="text" name="title" value="{{ $riskControl->title }}">
        </div>

        <div class="form-group">
            <label>Uraian Keterangan</label>
            <textarea name="description">{{ $riskControl->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Hambatan</label>
            <input type="text" name="obstacle" value="{{ $riskControl->obstacle }}">
        </div>

        <div class="form-group">
            <label>Waktu Jatuh Tempo</label>
            <input type="text" name="due_date" value="{{ $riskControl->due_date }}">
        </div>

        <div class="form-group">
            <label>Waktu Realisasi</label>
            <input type="text" name="realization_date" value="{{ $riskControl->realization_date }}">
        </div>

        <div class="form-actions">
            <a href="/pengendalian-risiko/{{ $riskControl->risk_id }}" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection