@extends('layouts.app')

@section('title', 'Tinjauan Risiko')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Tinjauan Risiko</h1>
            <p class="page-subtitle">Pantau dan tinjau risiko</p>
        </div>

        <div class="page-action">
            <button onclick="window.location.href='/tinjauan-risiko/tambah'" class="btn-primary">+ Tambah Tinjauan Risiko</button>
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
                            <th>Pemilik Risiko Pengusul</th>
                            <th>Status Reviu</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riskReviews as $riskReview)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $riskReview->risk->name }}</td>
                            <td>{{ $riskReview->risk->user->position->name }}</td>
                            <td>{{ $riskReview->status }}</td>
                            <td>{{ $riskReview->description }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/tinjauan-risiko/{{ $riskReview->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/tinjauan-risiko/{{ $riskReview->id }}/ubah')">Hapus</button>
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
        @foreach($riskReviews as $riskReview)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $riskReview->status }}
            </div>

            <div class="meta">
                <div><span class="label">Keterangan</span> {{ $riskReview->description }}</div>
                <div><span class="label">Pemilik Risiko Pengusul</span> {{ $riskReview->risk->user->position->name }}</div>
                <div><span class="label">Risiko</span> {{ $riskReview->risk->name }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/tinjauan-risiko/{{ $riskReview->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/tinjauan-risiko/{{ $riskReview->id }}/hapus')">Hapus</button>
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

    @for ($i = 1; $i <= $riskReviews->lastPage(); $i++)
        <button onclick="window.location.href='{{ $riskReviews->url($i) }}'"
        class="page-btn {{ $i == $riskReviews->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection