@extends('layouts.app')

@section('title', 'Sasaran')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Sasaran</h1>
            <p class="page-subtitle">Kelola dan pantau sasaran</p>
        </div>

        <div class="page-action">
            <button onclick="window.location.href='/sasaran/tambah'" class="btn-primary">+ Tambah Sasaran</button>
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
                            <th>Uraian Sasaran</th>
                            <th>Target Tahun</th>
                            <th>Pengusul</th>
                            <th>Jabatan Pengusul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($objectives as $obj)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $obj->title }}</td>
                            <td>{{ $obj->description }}</td>
                            <td>{{ $obj->year }}</td>
                            <td>{{ $obj->user->name }}</td>
                            <td>{{ $obj->user->position->name }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/sasaran/{{ $obj->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/sasaran/{{ $obj->id }}/hapus')">Hapus</button>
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
        @foreach($objectives as $obj)
        <div class="mobile-card">

            <div class="no-badge">#{{ $loop->iteration }}</div>

            <div class="card-title">
                {{ $obj->title }}
            </div>

            <div class="card-subtitle">
                {{ $obj->description }}
            </div>

            <div class="meta">
                <div><span class="label">Target Tahun</span> {{ $obj->year }}</div>
                <div><span class="label">Pengusul</span> {{ $obj->user->name }}</div>
                <div><span class="label">Jabatan</span> {{ $obj->user->position->name }}</div>
            </div>

            <div class="action-dropdown">
                <button class="btn-more">⋮</button>
                <div class="dropdown-menu">
                    <button onclick="window.location.href='/sasaran/{{ $obj->id }}/ubah'">Edit</button>
                    <button class="danger" onclick="openDeleteModal('/sasaran/{{ $obj->id }}/hapus')">Hapus</button>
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

    @for ($i = 1; $i <= $objectives->lastPage(); $i++)
        <button onclick="window.location.href='{{ $objectives->url($i) }}'"
        class="page-btn {{ $i == $objectives->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection