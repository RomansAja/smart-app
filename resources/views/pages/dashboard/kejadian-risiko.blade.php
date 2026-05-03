@extends('layouts.app')

@section('title', 'Kejadian Risiko')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Kejadian Risiko</h1>
            <p class="page-subtitle">Kelola dan pantau kejadian risiko</p>
        </div>

        <div class="page-action">
            <button onclick="window.location.href='/kejadian-risiko/tambah'" class="btn-primary">+ Tambah Kejadian</button>
        </div>
    </div>

    <!-- =========================
         DESKTOP VIEW (TABLE)
    ========================= -->
    <div class="desktop-view">
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="generic-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Risiko</th>
                            <th>Waktu Kejadian</th>
                            <th>Lokasi Kejadian</th>
                            <th>Akar Penyebab</th>
                            <th>Keterangan Kejadian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riskEvents as $riskEvent)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $riskEvent->risk->name }}</td>
                            <td>{{ $riskEvent->date }}</td>
                            <td>{{ $riskEvent->location }}</td>
                            <td>{{ $riskEvent->riskRootCause->cause }}</td>
                            <td>{{ $riskEvent->description }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/kejadian-risiko/{{ $riskEvent->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/kejadian-risiko/{{ $riskEvent->id }}/hapus')">Hapus</button>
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
        @foreach($riskEvents as $riskEvent)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $riskEvent->risk->name }}
            </div>

            <div class="meta">
                <div><span class="label">Waktu Kejadian</span> {{ $riskEvent->date }}</div>
                <div><span class="label">Lokasi Kejadian</span> {{ $riskEvent->location }}</div>
                <div><span class="label">Keterangan Kejadian</span> {{ $riskEvent->description }}</div>
                <div><span class="label">Akar Penyebab</span> {{ $riskEvent->riskRootCause->cause }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/kejadian-risiko/{{ $riskEvent->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/kejadian-risiko/{{ $riskEvent->id }}/hapus')">Hapus</button>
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

    @for ($i = 1; $i <= $riskEvents->lastPage(); $i++)
        <button onclick="window.location.href='{{ $riskEvents->url($i) }}'"
        class="page-btn {{ $i == $riskEvents->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection