@extends('layouts.app')

@section('title', 'Tambah Daftar Pemantauan')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Daftar Pemantauan</h1>
        </div>
    </div>

    <form action="/daftar-pemantauan/{{ $riskMonitoringList->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kejadian Risiko Dalam Setahun</label>
            <input type="text" name="risk_event_one_year" value="{{ $riskMonitoringList->risk_event_one_year }}">
        </div>

        <div class="form-group">
            <label>Rekomendasi</label>
            <textarea name="recommendations">{{ $riskMonitoringList->recommendations }}</textarea>
        </div>

        <div class="form-actions">
            <a href="/daftar-pemantauan" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection