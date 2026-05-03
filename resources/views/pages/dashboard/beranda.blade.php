@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="container">

    {{-- =========================
        PAGE HEADER
    ========================= --}}
    <div class="page-header">
        <div class="page-title">
            <h1>Beranda</h1>
            <p class="page-subtitle">
                Ringkasan aktivitas manajemen risiko
            </p>
        </div>
    </div>

    {{-- =========================
        KPI CARDS
    ========================= --}}
    <div class="dashboard-kpi">

        <div class="kpi-card">
            <div class="kpi-title">Total Risiko</div>
            <div class="kpi-value">{{ $risikoCount ?? 0 }}</div>
        </div>

        <div class="kpi-card danger">
            <div class="kpi-title">Risiko Tinggi</div>
            <div class="kpi-value">{{ $risikoHigh ?? 0 }}</div>
        </div>

        <div class="kpi-card warning">
            <div class="kpi-title">Dalam Proses</div>
            <div class="kpi-value">0</div>
        </div>

        <div class="kpi-card success">
            <div class="kpi-title">Terkontrol</div>
            <div class="kpi-value">0</div>
        </div>

    </div>

    {{-- =========================
        DASHBOARD GRID
    ========================= --}}
    <div class="dashboard-grid">

        {{-- LEFT: QUICK ACTION --}}
        <div class="card">
            <h3>Quick Action</h3>

            <div class="quick-actions">
                <button class="btn-primary">+ Risiko</button>
                <button class="btn-secondary">+ Akar Penyebab</button>
                <button class="btn-secondary">+ Pengendalian</button>
                <button class="btn-secondary">+ Penilaian</button>
            </div>
        </div>

        {{-- RIGHT: SUMMARY --}}
        <div class="card">
            <h3>Ringkasan Divisi Anda</h3>

            <ul class="summary-list">
                <li>Risiko baru minggu ini: 3</li>
                <li>Penilaian pending: 5</li>
                <li>Akar penyebab belum lengkap: 2</li>
            </ul>
        </div>

    </div>

    {{-- =========================
        RECENT ACTIVITY
    ========================= --}}
    <div class="card full">

        <h3>Aktivitas Terbaru</h3>

        <div class="activity-list">

            <div class="activity-item">
                <span class="dot"></span>
                Risiko baru ditambahkan: “Gangguan distribusi air”
            </div>

            <div class="activity-item">
                <span class="dot"></span>
                Penilaian risiko diperbarui
            </div>

            <div class="activity-item">
                <span class="dot"></span>
                Pengendalian risiko disetujui
            </div>

        </div>

    </div>

</div>

@endsection