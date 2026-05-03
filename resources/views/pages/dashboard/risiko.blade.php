@extends('layouts.app')

@section('title', 'Risiko')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Risiko</h1>
            <p class="page-subtitle">Kelola dan pantau risiko</p>
        </div>

        <div class="page-action">
            <button onclick="window.location.href='/risiko/tambah'" class="btn-primary">+ Tambah Risiko</button>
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
                            <th>Nama Sasaran</th>
                            <th>Nama Risiko</th>
                            <th>Uraian Risiko</th>
                            <th>Kode Risiko</th>
                            <th>Kategori</th>
                            <!-- <th>Dampak</th>
                            <th>Kemungkinan</th> -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risks as $risk)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $risk->objective->title }}</td>
                            <td>{{ $risk->name }}</td>
                            <td>{{ $risk->description }}</td>
                            <td>{{ $risk->user->position->code }}</td>
                            <td>{{ $risk->category->name }}</td>
                            <!-- <td><span class="badge badge-high">Tinggi</span></td>
                            <td><span class="badge badge-medium">Sedang</span></td> -->
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/akar-penyebab/{{ $risk->id }}'">Akar Penyebab</button>
                                        <button onclick="window.location.href='/pengendalian-risiko/{{ $risk->id }}'">Pengendalian</button>
                                        <button onclick="window.location.href='/penilaian-risiko/{{ $risk->id }}'">Penilaian</button>
                                        <button onclick="window.location.href='/risiko/{{ $risk->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/risiko/{{ $risk->id }}/hapus')">Hapus</button>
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
        @foreach($risks as $risk)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $risk->name }}
            </div>

            <div class="card-subtitle">
                {{ $risk->description }}
            </div>

            <div class="meta">
                <div><span class="label">Kode</span> {{ $risk->user->position->code }}</div>
                <div><span class="label">Kategori</span> {{ $risk->category->name }}</div>
                <!-- <div><span class="label">Dampak</span> Tinggi</div>
                <div><span class="label">Kemungkinan</span> Sedang</div> -->
                <div><span class="label">Sasaran</span> {{ $risk->objective->title }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/akar-penyebab/{{ $risk->id }}'">Akar Penyebab</button>
                    <button onclick="window.location.href='/pengendalian-risiko/{{ $risk->id }}'">Pengendalian</button>
                    <button onclick="window.location.href='/penilaian-risiko/{{ $risk->id }}'">Penilaian</button>
                    <button onclick="window.location.href='/risiko/{{ $risk->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/risiko/{{ $risk->id }}/hapus')">Hapus</button>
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

    @for ($i = 1; $i <= $risks->lastPage(); $i++)
        <button onclick="window.location.href='{{ $risks->url($i) }}'"
        class="page-btn {{ $i == $risks->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection