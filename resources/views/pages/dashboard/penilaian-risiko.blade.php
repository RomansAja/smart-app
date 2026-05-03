@extends('layouts.app')

@section('title', 'Penilaian Risiko')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Penilaian Risiko</h1>
            <p class="page-subtitle">Penilaian terhadap risiko</p>
        </div>

        <div class="page-action">
            <button class="btn-primary" onclick="window.location.href='/penilaian-risiko/{{ $risk->id }}/tambah'">+ Tambah Penilaian</button>
        </div>
    </div>

    <nav class="breadcrumb">
        <a href="/risiko">Risiko</a>
        <span class="separator">/</span>
        <a href="/risiko/{{ $risk->id }}">{{ $risk->name }}</a>
        <span class="separator">/</span>
        <span class="current">Penilaian Risiko</span>
    </nav>

    <!-- =========================
         DESKTOP VIEW (TABLE)
    ========================= -->
    <div class="desktop-view">
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="generic-table risk-assessment-table">
                    <thead>
                        <tr class="group-header">
                            <th rowspan="2">No</th>
                            <th rowspan="2">Nama Risiko</th>

                            <th colspan="3" class="group-inherent">Inherent Risk</th>
                            <th colspan="3" class="group-residual">Residual Risk</th>

                            <th rowspan="2">Pengendalian</th>
                            <th rowspan="2">Memadai / Belum Memadai</th>
                            <th rowspan="2">Aksi</th>
                        </tr>

                        <tr class="sub-header">
                            <th>Kemungkinan</th>
                            <th>Dampak</th>
                            <th>Skor</th>

                            <th>Kemungkinan</th>
                            <th>Dampak</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risk->risk_assessment as $risk_assessment)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $risk->name }}</td>
                            <td>{{ $risk_assessment->inherentrisklikelihood->score }}</td>
                            <td>{{ $risk_assessment->inherentriskimpact->score }}</td>
                            <td>{{ $risk_assessment->inherent_score }}</td>
                            <td>{{ $risk_assessment->residualrisklikelihood->score }}</td>
                            <td>{{ $risk_assessment->residualriskimpact->score }}</td>
                            <td>{{ $risk_assessment->residual_score }}</td>
                            <td>{{ $risk_assessment->risk_control->title }}</td>
                            <td class="col-center">{{ $risk_assessment->risk_control_is_adequate ? '✓' : '✗' }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/penilaian-risiko/{{ $risk_assessment->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/penilaian-risiko/{{ $risk_assessment->id }}/hapus')">Hapus</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- =========================
         MOBILE VIEW (CARD)
    ========================= -->
    <div class="mobile-view">
        @foreach($risk->risk_assessment as $risk_assessment)
        <div class="risk-card">

            <div class="risk-card__header">
                <div class="risk-card__no">#{{ $loop->iteration }}</div>

                <div class="risk-card__title">
                    {{ $risk->name }}
                </div>
            </div>

            <div class="risk-card__block">
                <div class="risk-card__block-title">Inherent Risk</div>

                <div class="risk-card__grid">
                    <div>Kemungkinan: <b>{{ $risk_assessment->inherentrisklikelihood->score }}</b></div>
                    <div>Dampak: <b>{{ $risk_assessment->inherentriskimpact->score }}</b></div>
                </div>

                <div class="risk-card__score">Skor: {{ $risk_assessment->inherent_score }}</div>
            </div>

            <div class="risk-card__block">
                <div class="risk-card__block-title">Residual Risk</div>

                <div class="risk-card__grid">
                    <div>Kemungkinan: <b>{{ $risk_assessment->residualrisklikelihood->score }}</b></div>
                    <div>Dampak: <b>{{ $risk_assessment->residualriskimpact->score }}</b></div>
                </div>

                <div class="risk-card__score">Skor: {{ $risk_assessment->residual_score }}</div>
            </div>

            <div class="risk-card__meta">
                <div><span class="risk-card__label">Pengendalian</span> {{ $risk_assessment->risk_control->title }}</div>
                <div><span class="risk-card__label">Memadai / Belum Memadai</span> {{ $risk_assessment->risk_control_is_adequate ? '✓' : '✗' }}</div>
            </div>

            <div class="risk-card__action">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/penilaian-risiko/{{ $risk_assessment->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/penilaian-risiko/{{ $risk_assessment->id }}/hapus')">Hapus</button>
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>

<div class="pagination">
    <!-- <button class="page-btn disabled">Prev</button>

    <button class="page-btn active">1</button>
    <button class="page-btn">2</button>
    <button class="page-btn">3</button>
    <button class="page-btn">4</button>

    <button class="page-btn">Next</button> -->

    <!-- {{--
    kalau sudah ada data nya
    @for ($i = 1; $i <= $risikos->lastPage(); $i++)
        <button class="page-btn {{ $i == $risikos->currentPage() ? 'active' : '' }}">
            {{ $i }}
        </button>
    @endfor --}} -->
</div>

@endsection