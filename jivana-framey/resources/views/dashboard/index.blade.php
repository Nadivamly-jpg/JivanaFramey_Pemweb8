@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <section class="py-5">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <span class="hero-badge">

                        ✨ Welcome to Jivana Framey

                    </span>

                    <h1 class="hero-title">

                        Turn Your Photos Into <br>

                        Beautiful Memories.

                    </h1>

                    <p class="hero-text">

                        Discover hundreds of aesthetic frames and create beautiful,
                        memorable photos in just a few clicks.

                    </p>

                    <div class="mt-4 d-flex gap-3">

                        <a href="{{ route('frames.index') }}" class="btn hero-btn">

                            <i class="bi bi-stars me-2"></i>

                            Start Editing

                        </a>

                        <a href="{{ route('frames.index') }}" class="btn hero-btn-outline">

                            Explore Frames

                        </a>

                    </div>

                </div>

                <div class="col-lg-6 text-center">

                    <img src="{{ asset('images/dashboard.png') }}" class="img-fluid" style="max-height:430px;">

                </div>

            </div>

        </div>

    </section>

    <section class="pb-5">

        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2 class="fw-bold">

                    Pilihan Frame

                </h2>

                <a href="{{ route('frames.index') }}" class="btn btn-outline-dark rounded-pill">

                    Lihat Semua

                </a>

            </div>

            <div class="row">

                @forelse($frames as $frame)

                    <div class="col-lg-4 mb-4">

                        <div class="card border-0 shadow rounded-4 h-100">

                            @if($frame->gambar)

                                <img src="{{ asset('images/frame/' . $frame->gambar) }}" class="card-img-top rounded-top-4"
                                    style="height:260px;object-fit:cover;">

                            @else

                                <div class="d-flex align-items-center justify-content-center bg-light" style="height:260px;">

                                    <h5 class="text-secondary">

                                        No Image

                                    </h5>

                                </div>

                            @endif

                            <div class="card-body">

                                <span class="badge rounded-pill" style="background:#FFE7F1;color:#D61B72;">

                                    {{ $frame->kategori }}

                                </span>

                                <h4 class="mt-3">

                                    {{ $frame->nama_frame }}

                                </h4>

                                <p class="text-secondary">

                                    {{ Str::limit($frame->deskripsi, 80) }}

                                </p>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <h4>

                            Belum ada frame.

                        </h4>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

@endsection