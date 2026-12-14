@extends('layouts.app')
@section('title', 'Detail Admin')

@section('content')
<div class="page-header">
    <h1>Detail Admin</h1>
    <p>Informasi lengkap mengenai admin.</p>
</div>
<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span class="detail-label">Username</span>
            <div class="detail-value">{{ $admin->username_admin }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">Nama Admin</span>
            <div class="detail-value">{{ $admin->nama_admin }}</div>
        </div>
        <div class="detail-item">
            <span class="detail-label">Email</span>
            <div class="detail-value">{{ $admin->email_admin }}</div>
        </div>
    </div>
    <br>
    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection