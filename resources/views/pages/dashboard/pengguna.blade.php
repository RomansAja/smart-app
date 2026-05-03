@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Pengguna</h1>
            <p class="page-subtitle">Kelola akun pengguna</p>
        </div>

        <div class="page-action">
            <button class="btn-primary" onclick="window.location.href='/pengguna/tambah'">+ Tambah Pengguna</button>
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
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @for ($i = 1; $i <= 5; $i++) --}} 
                        @foreach($users as $user)
                        <tr>
                            <td class="col-center">{{ $loop->iteration }}</td>
                            <td>{{ $user['username'] }}</td>
                            <td>{{ $user['name'] }}</td>
                            <td>{{ $user['role'] }}</td>
                            <td>{{ $user['position']['name'] ?? '-' }}</td>
                            <td>
                                <div class="action-dropdown col-center">
                                    <button class="btn-more">⋮</button>
                                    <div class="dropdown-menu">
                                        <button onclick="window.location.href='/pengguna/{{ $user->id }}/ubah'">Edit</button>
                                        <!-- <button class="danger" onclick="openDeleteModal('/pengguna/{{ $user->id }}/hapus')">Hapus</button> -->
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
        @foreach($users as $user)
        <div class="user-card">

            <div class="user-card__header">
                <div class="user-avatar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                </div>

                <div class="user-info">
                    <div class="user-name">{{ $user['name'] }}</div>
                    <div class="user-email">{{ $user['username'] }}</div>
                </div>

                <!-- <div class="user-status active">Aktif</div> -->
            </div>

            <div class="user-card__body">
                <div><span>Role:</span> {{ $user['role'] }}</div>
                <div><span>Jabatan:</span> {{ $user->position?->name ?? 'Tidak ada jabatan' }}</div>
            </div>

            <div class="user-card__action">
                <button class="btn-secondary" onclick="window.location.href='/pengguna/{{ $user->id }}/ubah'">Edit</button>
                <!-- <button class="btn-delete" onclick="openDeleteModal('/pengguna/{{ $user->id }}/hapus')">Hapus</button> -->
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

    <!-- kalau sudah ada data nya -->    
    @for ($i = 1; $i <= $users->lastPage(); $i++)
        <button onclick="window.location.href='{{ $users->url($i) }}'"
        class="page-btn {{ $i == $users->currentPage() ? 'active btn-primary' : 'btn-secondary' }}">
            {{ $i }}
        </button>
    @endfor
</div>

@endsection