@extends('layouts.app')

@section('title', 'Data Frame')

@section('content')

    <div class="container">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold">
                🖼️ Gallery Frame
            </h2>

            @if(Auth::user()->role == 'admin')

                <a href="{{ route('frames.create') }}" class="btn btn-primary">
                    + Tambah Frame
                </a>

            @endif

        </div>
        <form action="{{ route('frames.index') }}" method="GET" class="mb-4">

            <div class="input-group">

                <input type="text" name="search" class="form-control" placeholder="Cari nama frame atau kategori..."
                    value="{{ request('search') }}">

                <button class="btn btn-dark">
                    Cari
                </button>

            </div>

        </form>
        <div class="row">

            @forelse($frames as $frame)

                <div class="col-md-4 mb-4">

                    <div class="card border-0 shadow-lg h-100 rounded-4">

                        @if($frame->gambar)

                            <img src="{{ asset('images/frame/' . $frame->gambar) }}" class="card-img-top"
                                style="height:250px; object-fit:cover;">

                        @else

                            <div class="d-flex justify-content-center align-items-center bg-light" style="height:250px;">

                                <h5 class="text-secondary">
                                    No Image
                                </h5>

                            </div>

                        @endif
                        <div class="card-body">

                            <h5>{{ $frame->nama_frame }}</h5>

                            <span class="badge rounded-pill bg-dark">
                                {{ $frame->kategori }}
                            </span>

                            <p class="mt-3">
                                {{ $frame->deskripsi }}
                            </p>

                        </div>

                        <div class="card-footer">

                            @if(Auth::user()->role == 'admin')

                                <a href="{{ route('frames.edit', $frame->id) }}" class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('frames.destroy', $frame->id) }}" method="POST" style="display:inline;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus frame ini?')">

                                        Hapus

                                    </button>

                                </form>

                            @else

                                <a href="{{ route('frames.use', $frame->id) }}" class="btn btn-success w-100">

                                    Gunakan Frame

                                </a>

                            @endif

                        </div>
                    </div>

                </div>

            @empty

                <div class="text-center mt-5">

                    <h5>Belum ada frame.</h5>

                </div>

            @endforelse

        </div>

    </div>

@endsection