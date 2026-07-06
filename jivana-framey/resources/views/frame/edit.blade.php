@extends('layouts.app')

@section('title', 'Edit Frame')

@section('content')

    <div class="container">

        <div class="card shadow">

            <div class="card-header">
                <h3>Edit Frame</h3>
            </div>

            <div class="card-body">

                <form action="{{ route('frames.update', $frame->id) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nama Frame</label>
                        <input type="text" name="nama_frame" class="form-control" value="{{ $frame->nama_frame }}" required>
                    </div>

                    <div class="mb-3">

                        <label>Kategori</label>

                        <select name="kategori" class="form-select">

                            <option value="Cute" {{ $frame->kategori == 'Cute' ? 'selected' : '' }}>
                                Cute
                            </option>

                            <option value="Estetik" {{ $frame->kategori == 'Estetik' ? 'selected' : '' }}>
                                Estetik
                            </option>

                            <option value="Floral" {{ $frame->kategori == 'Floral' ? 'selected' : '' }}>
                                Floral
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Preview</label><br>

                        <img src="{{ asset('images/frame/' . $frame->gambar) }}" width="180" class="mb-3 rounded">

                    </div>

                    <div class="mb-3">

                        <label>Ganti Gambar</label>

                        <input type="file" name="gambar" class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi" class="form-control" rows="4">{{ $frame->deskripsi }}</textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Photo X</label>
                            <input type="number" name="photo_x" class="form-control" value="{{ $frame->photo_x }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Photo Y</label>
                            <input type="number" name="photo_y" class="form-control" value="{{ $frame->photo_y }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Photo Width</label>
                            <input type="number" name="photo_width" class="form-control" value="{{ $frame->photo_width }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Photo Height</label>
                            <input type="number" name="photo_height" class="form-control" value="{{ $frame->photo_height }}"
                                required>
                        </div>

                    </div>

                    <button class="btn btn-success">

                        Update

                    </button>

                    <a href="{{ route('frames.index') }}" class="btn btn-secondary">

                        Kembali

                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection