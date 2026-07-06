@extends('layouts.app')

@section('title', 'My Photos')

@section('content')

    <div class="container py-5">

        <h2 class="mb-4 fw-bold">
            My Photos
        </h2>

        <div class="row">

            @forelse($photos as $photo)

                <div class="col-md-4 mb-4">

                    <div class="card shadow border-0 rounded-4">

                        <img src="{{ asset('storage/edited/' . $photo->image) }}" class="card-img-top">

                        <div class="card-body">

                            <small class="text-muted">
                                {{ $photo->created_at->format('d M Y H:i') }}
                            </small>

                            <div class="d-grid mt-3">

                                <a href="{{ asset('storage/edited/' . $photo->image) }}" download class="btn btn-success">

                                    Download

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info">

                        Belum ada hasil edit.

                    </div>

                </div>

            @endforelse

        </div>

    </div>

@endsection