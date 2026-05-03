@extends('layouts.app')

@section('title', 'Daftar Pemantauan')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Daftar Pemantauan</h1>
            <p class="page-subtitle">Kelola respon terhadap risiko yang dipantau</p>
        </div>

        <!-- <div class="page-action">
            <button onclick="window.location.href='/daftar-pemantauan/tambah'" class="btn-primary">+ Tambah Daftar Pemantauan</button>
        </div> -->
    </div>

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
                            <th rowspan="2">Kejadian Risiko 1 Tahun</th>

                            <th colspan="3" class="group-inherent">Inherent Risk</th>
                            <th colspan="3" class="group-residual">Residual Risk</th>

                            <th rowspan="2">Deviasi</th>
                            <th rowspan="2">Rekomendasi</th>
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
                        @php $no = 1; @endphp
                        @foreach($risk as $item)
                            @foreach($item->risk_assessment as $risk_assessment)
                            <tr>
                                <td class="col-center">{{ $no++ }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->riskMonitoringList->risk_event_one_year }}</td>
                                <td>{{ $risk_assessment->inherentrisklikelihood->score }}</td>
                                <td>{{ $risk_assessment->inherentriskimpact->score }}</td>
                                <td>{{ $risk_assessment->inherent_score }}</td>
                                <td>{{ $risk_assessment->residualrisklikelihood->score }}</td>
                                <td>{{ $risk_assessment->residualriskimpact->score }}</td>
                                <td>{{ $risk_assessment->residual_score }}</td>
                                <td class="col-center">{{ abs($risk_assessment->inherent_score - $risk_assessment->residual_score) }}</td>
                                <td class="col-center">{{ $item->riskMonitoringList->recommendations }}</td>
                                <td>
                                    <div class="action-dropdown col-center">
                                        <button class="btn-more">⋮</button>
                                        <div class="dropdown-menu">
                                            <button onclick="window.location.href='/daftar-pemantauan/{{ $item->riskMonitoringList->id }}/ubah'">Edit</button>
                                            <!-- <button class="danger" onclick="openDeleteModal('/penilaian-risiko/{{ $risk_assessment->id }}/hapus')">Hapus</button> -->
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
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
        @foreach($risk as $item)
            @foreach($item->risk_assessment as $risk_assessment)
            <div class="risk-card">

                <div class="risk-card__header">
                    <div class="risk-card__no">#{{ $loop->iteration }}</div>

                    <div class="risk-card__title">
                        {{ $item->name }}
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
                    <div><span class="risk-card__label">Deviasi</span> {{ abs($risk_assessment->inherent_score - $risk_assessment->residual_score) }}</div>
                    <div><span class="risk-card__label">Kejadian Risiko 1 Tahun</span> {{ $item->riskMonitoringList->risk_event_one_year }}</div>
                    <div><span class="risk-card__label">Rekomendasi</span> {{ $item->riskMonitoringList->recommendations }}</div>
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