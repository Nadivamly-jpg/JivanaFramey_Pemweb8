@extends('layouts.app')

@section('title', 'Tambah Frame')

@section('content')

    <div class="container">

        <div class="card shadow">

            <div class="card-header">
                <h3>Tambah Frame</h3>
            </div>

            <div class="card-body">

                <form action="{{ route('frames.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label>Nama Frame</label>

                        <input type="text" name="nama_frame" class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label>Kategori</label>

                        <select name="kategori" class="form-select">

                            <option value="Cute">Cute</option>
                            <option value="Estetik">Estetik</option>
                            <option value="Floral">Floral</option>

                        </select>

                    </div>
                    <div class="mb-3">

                        <label>Upload Frame</label>

                        <input type="file" name="gambar" id="gambar" class="form-control">

                    </div>

                    <div class="mb-4">

                        <div id="cropper-container">

                            <img id="previewFrame" class="img-fluid rounded shadow">

                        </div>

                    </div>

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea name="deskripsi" class="form-control" rows="4"></textarea>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Photo X</label>

                    <input type="number" name="photo_x" class="form-control" value="40" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Photo Y</label>

                    <input type="number" name="photo_y" class="form-control" value="40" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Photo Width</label>

                    <input type="number" name="photo_width" class="form-control" value="420" required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Photo Height</label>

                    <input type="number" name="photo_height" class="form-control" value="420" required>

                </div>

            </div>

            <button class="btn btn-success">

                Simpan

            </button>

            <a href="{{ route('frames.index') }}" class="btn btn-secondary">

                Kembali

            </a>

            </form>

        </div>

    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

    <script>

        const input = document.getElementById('gambar');

        const preview = document.getElementById('previewFrame');

        const wrapper = document.getElementById('previewWrapper');

        input.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (e) {

                preview.src = e.target.result;

                wrapper.style.display = 'inline-block';

            }

            reader.readAsDataURL(file);

        });

    </script>

    CDN Cropper.js
@endsection