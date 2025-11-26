@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<style>
/* ===== ANIMASI ===== */
.animate-on-scroll { opacity: 0; transform: translateY(30px); transition: all 0.6s ease-out; }
.animate-on-scroll.show { opacity: 1; transform: translateY(0); }
</style>

<script>
// Animasi otomatis semua elemen dengan class animate-on-scroll
function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    const windowHeight = window.innerHeight;

    elements.forEach(el => {
        const elTop = el.getBoundingClientRect().top;
        if(elTop < windowHeight - 50) {
            el.classList.add('show');
        }
    });
}

window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);
</script>

<div class="mb-4 animate-on-scroll">
    <h2 class="fw-bold">Dashboard Admin Marketplace Sekolah</h2>
</div>

{{-- NOTIFIKASI USER BELUM DI-APPROVE --}}
@if($pendingUsers > 0)
<div class="alert alert-warning shadow-sm rounded-4 p-3 d-flex justify-content-between align-items-center animate-on-scroll">
    <div class="fw-semibold">
        🔔 Ada <strong>{{ $pendingUsers }}</strong> member baru yang menunggu persetujuan.
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary rounded-3 px-3">
        Lihat Pengguna
    </a>
</div>
@endif

<!-- SUMMARY SECTION -->
<div class="row">
    <!-- Total Pengguna -->
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card shadow-lg p-4 text-center rounded-4 border-0" style="background: #f8f9fa;">
            <h1 class="fw-bold">{{ $totalUser }}</h1>
            <p class="text-muted mb-0">Total Pengguna</p>
        </div>
    </div>

    <!-- Total Toko -->
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card shadow-lg p-4 text-center rounded-4 border-0" style="background: #f8f9fa;">
            <h1 class="fw-bold">{{ $totalToko }}</h1>
            <p class="text-muted mb-0">Total Toko</p>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card shadow-lg p-4 text-center rounded-4 border-0" style="background: #f8f9fa;">
            <h1 class="fw-bold">{{ $totalProduk }}</h1>
            <p class="text-muted mb-0">Total Produk</p>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card shadow-lg p-4 text-center rounded-4 border-0" style="background: #f8f9fa;">
            <h1 class="fw-bold">{{ $totalKategori }}</h1>
            <p class="text-muted mb-0">Total Kategori</p>
        </div>
    </div>
</div>

@endsection
