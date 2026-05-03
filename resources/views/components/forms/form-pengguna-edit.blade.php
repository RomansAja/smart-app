@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Pengguna</h1>
        </div>
    </div>

    <form action="/pengguna/{{ $user->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pengguna</label>
            <input type="text" name="username" value="{{ $user->username }}">
        </div>

        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="text" name="password">
        </div>

        <div class="form-group">
            <label>Nama Asli</label>
            <input type="text" name="name" value="{{ $user->name }}">
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" id="role">
                <option value="" disabled selected hidden>Pilih role</option>
                <option value="admin" {{isset($user) && $user->role == 'admin' ? 'selected' : ''}}>Admin</option>
                <option value="spi" {{isset($user) && $user->role == 'spi' ? 'selected' : ''}}>SPI</option>
                <option value="user" {{isset($user) && $user->role == 'user' ? 'selected' : ''}}>User</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <select name="position_id" id="position_id">
                <option value="" disabled selected hidden>Pilih jabatan</option>
                @foreach($positions as $position)
                <option value="{{ $position->id }}" {{isset($user) && $user->position_id == $position->id ? 'selected' : ''}}>{{ $position->name }}</option>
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