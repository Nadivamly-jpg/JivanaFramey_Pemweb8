@extends('layouts.app')

@section('title', 'Gunakan Frame')

@section('content')

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body">

                        <h3 class="fw-bold mb-4">
                            {{ $frame->nama_frame }}
                        </h3>

                        <div class="text-center">

                            <canvas id="canvas" style="border:1px solid #ddd;border-radius:15px;max-width:100%;">
                            </canvas>

                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body">

                        <h5 class="mb-3">
                            Upload Foto
                        </h5>

                        <input type="file" class="form-control mb-3" id="photoInput" accept="image/*">

                        <div class="d-grid gap-2">

                            <button class="btn btn-primary" id="zoomIn">
                                Zoom +
                            </button>

                            <button class="btn btn-primary" id="zoomOut">
                                Zoom -
                            </button>

                            <button id="saveBtn" class="btn btn-primary">
                                Simpan
                            </button>

                            <button class="btn btn-secondary" id="resetBtn">
                                Reset
                            </button>

                            <button class="btn btn-success" id="downloadBtn">
                                Download PNG
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>

    <script>

        const canvas = new fabric.Canvas('canvas', {
            preserveObjectStacking: true,
            selection: false
        });

        let frameImage = null;
        let userPhoto = null;

        const photoX = {{ $frame->photo_x }};
        const photoY = {{ $frame->photo_y }};
        const photoWidth = {{ $frame->photo_width }};
        const photoHeight = {{ $frame->photo_height }};

        // Load Frame
        fabric.Image.fromURL(
            "{{ asset('images/frame/' . $frame->gambar) }}",
            function (img) {

                frameImage = img;

                canvas.setWidth(img.width);
                canvas.setHeight(img.height);
                console.log("Frame:", img.width, img.height);

                img.set({
                    left: 0,
                    top: 0,
                    selectable: false,
                    evented: false
                });

                canvas.add(img);
                canvas.sendToBack(img);

                canvas.renderAll();

            },
            {
                crossOrigin: 'anonymous'
            }
        );

        // Membatasi foto agar tidak keluar area
        function limitPhoto() {

            if (!userPhoto) return;

            const imgW = userPhoto.getScaledWidth();
            const imgH = userPhoto.getScaledHeight();

            if (userPhoto.left > photoX)
                userPhoto.left = photoX;

            if (userPhoto.top > photoY)
                userPhoto.top = photoY;

            if (userPhoto.left + imgW < photoX + photoWidth)
                userPhoto.left = photoX + photoWidth - imgW;

            if (userPhoto.top + imgH < photoY + photoHeight)
                userPhoto.top = photoY + photoHeight - imgH;

        }

        // Upload Foto
        document.getElementById('photoInput').addEventListener('change', function (e) {

            const file = e.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (ev) {

                if (userPhoto) {
                    canvas.remove(userPhoto);
                }

                fabric.Image.fromURL(ev.target.result, function (img) {

                    userPhoto = img;
                    console.log("Photo asli:", img.width, img.height);
                    console.log("Area frame:", photoWidth, photoHeight);

                    // Scale agar memenuhi area frame
                    const scaleX = photoWidth / img.width;
                    const scaleY = photoHeight / img.height;

                    const scale = Math.max(scaleX, scaleY);

                    img.scale(scale);

                    // Posisi di tengah area
                    img.set({

                        originX: 'left',
                        originY: 'top',

                        left: photoX,
                        top: photoY,

                        cornerStyle: 'circle',
                        cornerColor: '#0d6efd',
                        transparentCorners: false,

                        lockRotation: true

                    });
                    // img.clipPath = new fabric.Rect({
                    //     left: photoX,
                    //     top: photoY,
                    //     width: photoWidth,
                    //     height: photoHeight,
                    //     absolutePositioned: true
                    // });
                    img.clipPath = new fabric.Rect({

                        left: photoX,
                        top: photoY,
                        width: photoWidth,
                        height: photoHeight,
                        absolutePositioned: true

                    });

                    img.on('moving', function () {

                        limitPhoto();

                    });

                    canvas.insertAt(img, 0);

                    canvas.bringToFront(frameImage);

                    limitPhoto();

                    canvas.renderAll();

                });

            };

            reader.readAsDataURL(file);

        });

        // Zoom Scroll
        canvas.on('mouse:wheel', function (opt) {

            if (!userPhoto) return;

            let zoom = userPhoto.scaleX;

            zoom *= opt.e.deltaY > 0 ? 0.95 : 1.05;

            zoom = Math.max(0.2, Math.min(5, zoom));

            userPhoto.scale(zoom);

            limitPhoto();

            canvas.renderAll();

            opt.e.preventDefault();
            opt.e.stopPropagation();

        });

        // Zoom +
        document.getElementById('zoomIn').onclick = function () {

            if (!userPhoto) return;

            userPhoto.scale(userPhoto.scaleX * 1.1);

            limitPhoto();

            canvas.renderAll();

        };

        // Zoom -
        document.getElementById('zoomOut').onclick = function () {

            if (!userPhoto) return;

            userPhoto.scale(userPhoto.scaleX * 0.9);

            limitPhoto();

            canvas.renderAll();

        };

        // Reset
        document.getElementById('resetBtn').onclick = function () {

            if (userPhoto) {

                canvas.remove(userPhoto);

                userPhoto = null;

            }

            document.getElementById('photoInput').value = '';

        };

        // Download
        document.getElementById('downloadBtn').onclick = function () {

            const link = document.createElement('a');

            link.download = 'frame.png';

            link.href = canvas.toDataURL({

                format: 'png',
                multiplier: 2

            });

            link.click();

        };

        document.getElementById('saveBtn').addEventListener('click', function () {
            console.log("Save diklik");

            const image = canvas.toDataURL({
                format: 'png',
                quality: 1
            });

            fetch("{{ route('edited-photo.store') }}", {

                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },

                body: JSON.stringify({
                    image: image,
                    frame_id: {{ $frame->id }}
                                })

            })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {

                        alert("Hasil berhasil disimpan!");

                    } else {

                        alert("Gagal menyimpan.");

                    }

                });

        });

    </script>

@endsection