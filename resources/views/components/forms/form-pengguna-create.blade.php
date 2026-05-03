@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Pengguna</h1>
        </div>
    </div>

    <form action="/pengguna" method="POST" class="form-page">
        @csrf

        <div class="form-group">
            <label>Nama Pengguna</label>
            <input type="text" name="username">
        </div>

        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="text" name="password">
        </div>

        <div class="form-group">
            <label>Nama Asli</label>
            <input type="text" name="name">
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" id="role">
                <option value="" disabled selected hidden>Pilih role</option>
                <option value="admin">Admin</option>
                <option value="spi">SPI</option>
                <option value="user">User</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <select name="position_id" id="position_id">
                <option value="" disabled selected hidden>Pilih jabatan</option>
                @foreach($positions as $position)
                <option value="{{ $position->id }}">{{ $position->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <a href="/pengguna" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection