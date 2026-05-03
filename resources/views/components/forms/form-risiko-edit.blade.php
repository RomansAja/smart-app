@extends('layouts.app')

@section('title', 'Ubah Risiko')

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Ubah Risiko</h1>
        </div>
    </div>

<form action="/risiko/{{ $risk->id }}" method="POST" class="form-page">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Sasaran</label>
            <select name="objective_id" id="objective_id">
                <option value="" disabled selected hidden>Pilih sasaran</option>
                @foreach($objectives as $objective)
                <option value="{{ $objective->id }}" {{isset($objective) && $risk->objective->id == $objective->id ? 'selected' : ''}}>{{ $objective->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nama Risiko</label>
            <input type="text" name="name" value="{{ $risk->name }}">
        </div>

        <div class="form-group">
            <label>Uraian Risiko</label>
            <textarea name="description">{{ $risk->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" id="category_id">
                <option value="" disabled selected hidden>Pilih kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{isset($category) && $risk->category->id == $category->id ? 'selected' : ''}}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <a href="/risiko" class="btn-secondary">Kembali</a>
            <button class="btn-primary">Simpan</button>
        </div>

    </form>
</div>
@endsection