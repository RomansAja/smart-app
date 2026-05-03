@extends('layouts.app')

@section('title', 'Ubah Penilaian Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Penilaian Risiko</h1>
        </div>
    </div>

    <form action="/penilaian-risiko/{{ $riskAssessment->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kemungkinan Inherent</label>
            <select name="inherent_likelihood_id" id="inherent_likelihood_id">
                <option value="" disabled selected hidden>Pilih kemungkinan</option>
                @foreach($risk_likelihood as $likelihood)
                <option value="{{ $likelihood->score }}">{{ $likelihood->score }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Dampak Inherent</label>
            <select name="inherent_impact_id" id="inherent_impact_id">
                <option value="" disabled selected hidden>Pilih dampak</option>
                @foreach($risk_impact as $impact)
                <option value="{{ $impact->score }}">{{ $impact->score }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kemungkinan Residual</label>
            <select name="residual_likelihood_id" id="residual_likelihood_id">
                <option value="" disabled selected hidden>Pilih kemungkinan</option>
                @foreach($risk_likelihood as $likelihood)
                <option value="{{ $likelihood->score }}">{{ $likelihood->score }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Dampak Residual</label>
            <select name="residual_impact_id" id="residual_impact_id">
                <option value="" disabled selected hidden>Pilih dampak</option>
                @foreach($risk_impact as $impact)
                <option value="{{ $impact->score }}">{{ $impact->score }}</option>
                @endforeach
            </select>
        </div>

        <!-- <div class="form-group"> -->
            <label class="checkbox-wrapper">
                <input type="hidden" name="risk_control_is_adequate" value="0">
                <input type="checkbox" name="risk_control_is_adequate" value="1">
                <span class="checkbox-custom"></span>
                Apakah Pengendalian Risiko memadai?
            </label>
        <!-- </div> -->

        <div class="form-actions">
            <a href="/penilaian-risiko/{{ $riskAssessment->risk_id }}" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection