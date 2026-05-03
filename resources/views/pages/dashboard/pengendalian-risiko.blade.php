@extends('layouts.app')

@section('title', 'Pengendalian Risiko')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Pengendalian Risiko</h1>
            <p class="page-subtitle">Kelola dan pantau pengendalian risiko</p>
        </div>

        <div class="page-action">
            <button class="btn-primary" onclick="window.location.href='/pengendalian-risiko/{{ $risk->id }}/tambah'">+ Tambah Pengendalian</button>
        </div>
    </div>

    <nav class="breadcrumb">
        <a href="/risiko">Risiko</a>
        <span class="separator">/</span>
        <a href="/risiko/{{ $risk->id }}">{{ $risk->name }}</a>
        <span class="separator">/</span>
        <span class="current">Pengendalian Risiko</span>
    </nav>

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
                            <th>Pengendalian</th>
                            <th>Hambatan</th>
                            <th>Keterangan</th>
                            <th>Pemilik Risiko</th>
                            <th>Target Waktu</th>
                            <th>Realisasi Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risk->risk_control as $risk_control)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $risk->name }}</td>
                            <td>{{ $risk_control->title }}</td>
                            <td>{{ $risk_control->obstacle }}</td>
                            <td>{{ $risk_control->description }}</td>
                            <td>{{ $risk->user->name }}</td>
                            <td>{{ $risk_control->due_date }}</td>
                            <td>{{ $risk_control->realization_date }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/pengendalian-risiko/{{ $risk_control->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/pengendalian-risiko/{{ $risk_control->id }}/hapus')">Hapus</button>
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
        @foreach($risk->risk_control as $risk_control)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $risk_control->title }}
            </div>

            <div class="meta">
                <div><span class="label">Hambatan</span> {{ $risk_control->obstacle }}</div>
                <div><span class="label">Pemilik Risiko</span> {{ $risk->user->name }}</div>
                <div><span class="label">Target Waktu</span> {{ $risk_control->due_time }}</div>
                <div><span class="label">Realisasi Waktu</span> {{ $risk_control->realization_time }}</div>
                <div><span class="label">Keterangan</span> {{ $risk_control->description }}</div>
                <div><span class="label">Risiko</span> {{ $risk->name }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/pengendalian-risiko/{{ $risk->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/pengendalian-risiko/{{ $risk->id }}/hapus')">Hapus</button>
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

    {{--
    kalau sudah ada data nya
    @for ($i = 1; $i <= $risikos->lastPage(); $i++)
        <button class="page-btn {{ $i == $risikos->currentPage() ? 'active' : '' }}">
            {{ $i }}
        </button>
    @endfor --}}
</div>

@endsection