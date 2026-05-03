@extends('layouts.app')

@section('title', 'Ubah Tinjauan Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Tinjauan Risiko</h1>
        </div>
    </div>

    <form action="/tinjauan-risiko/{{ $riskReview->id }}" method="POST" class="form-page">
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
            <label>Status</label>
            <select name="status" id="status">
                <option value="" disabled selected hidden>Pilih status</option>
                <option value="OnProgress">OnProgress</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="description"></textarea>
        </div>

        <div class="form-actions">
            <a href="/tinjauan-risiko" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection