@extends('layouts.app')

@section('title', 'Jabatan')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Jabatan</h1>
            <p class="page-subtitle">Kelola jabatan yang tersedia</p>
        </div>

        <div class="page-action">
            <button class="btn-primary" onclick="window.location.href='/jabatan/tambah'">+ Tambah Jabatan</button>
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
                            <th>Jabatan</th>
                            <th>Keterangan</th>
                            <th>Kode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @for ($i = 1; $i <= 5; $i++) --}}
                        @foreach ($positions as $position)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $position['name'] }}</td>
                            <td>{{ $position['description'] }}</td>
                            <td class="col-center">{{ $position['code'] }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/jabatan/{{ $position->id }}/ubah'">Edit</button>
                                        <button class="danger" onclick="openDeleteModal('/jabatan/{{ $position->id }}/hapus')">Hapus</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        {{-- @endfor --}}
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
        @foreach ($positions as $position)
        <div class="role-card">

            <div class="role-title">
                {{ $position['name'] }}
            </div>

            <div class="role-meta">
                {{ $position['description'] }}
            </div>

            <div class="role-meta">
                Kode Jabatan: {{ $position['code'] }}
            </div>

            <div class="role-action">
                <button class="btn-secondary" onclick="window.location.href='/jabatan/{{ $position->id }}/ubah'">Edit</button>
                <button class="btn-delete" onclick="openDeleteModal('jabatan/{{ $position->id }}/hapus')">Hapus</button>
            </div>

        </div>
        @endforeach
    </div>

</div>

<div class="pagination">    
    @for ($i = 1; $i <= $positions->lastPage(); $i++)
        <button onclick="window.location.href='{{ $positions->url($i) }}'"
        class="page-btn {{ $i == $positions->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection