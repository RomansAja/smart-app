@extends('layouts.app')

@section('title', 'Akar Penyebab')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Akar Penyebab Risiko</h1>
            <p class="page-subtitle">Kelola dan pantau akar penyebab dari risiko yang ada</p>
        </div>

        <div class="page-action">
            <button class="btn-primary" onclick="window.location.href='/akar-penyebab/{{ $risk->id }}/tambah'">+ Tambah Penyebab</button>
        </div>
    </div>

    <nav class="breadcrumb">
        <a href="/risiko">Risiko</a>
        <span class="separator">/</span>
        <a href="/risiko/{{ $risk->id }}">{{ $risk->name }}</a>
        <span class="separator">/</span>
        <span class="current">Akar Penyebab</span>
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
                            <th>Penyebab</th>
                            <th>Sumber</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risk->root_cause as $cause)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $cause->risk->name }}</td>
                            <td>{{ $cause->cause }}</td>
                            <td>{{ $cause->source }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/akar-penyebab/{{ $cause->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/akar-penyebab/{{ $cause->id }}/hapus')">Hapus</button>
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
        @foreach($risk->root_cause as $cause)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $cause->cause }}
            </div>

            <div class="meta">
                <div><span class="label">Sumber</span> {{ $cause->source }}</div>
                <div><span class="label">Risiko</span> {{ $cause->risk->name }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/akar-penyebab/{{ $cause->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/akar-penyebab/{{ $cause->id }}/hapus')">Hapus</button>
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>

@endsection