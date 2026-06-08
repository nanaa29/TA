@extends('layouts.owner')

@section('content')
    <h2 class="title">Galeri Salon</h2>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <form action="{{ route('owner.gallery.store') }}" method="POST" enctype="multipart/form-data" class="form-upload">
            @csrf
            <input type="text" name="judul" placeholder="Judul Foto" class="form-input" required>

            <div class="file-input-wrapper">
                <input type="file" name="foto" id="file-upload" class="form-file" required>
            </div>

            <button type="submit" class="btn-upload">Upload Foto</button>
        </form>
    </div>

    <div class="gallery-grid">
        @foreach ($galleries as $g)
            <div class="gallery-card">
                <img src="{{ asset('storage/' . $g->foto) }}">
                <div class="gallery-info">
                    <p>{{ $g->judul }}</p>
                    <form action="{{ route('owner.gallery.destroy', $g->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div id="imageModal" class="modal">
        <span class="close">&times;</span>
        <img class="modal-content" id="fullImage">
        <div id="caption"></div>
    </div>

<style>
        .card {
            max-width: 400px;
            width: 100%;
            margin-bottom: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .form-upload {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 15px;
        }

        .form-input {
            padding: 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
            text-align: left;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: #b56ed6;
        }

        .form-file {
            width: 100%;
            padding: 10px;
            background: #f9f9f9;
            border: 1.5px dashed #ccc;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            box-sizing: border-box;
        }

        .btn-upload {
            background: #b56ed6;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-upload:hover {
            background: #9a52be;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            padding: 10px;
        }

        .gallery-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .gallery-card img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            display: block;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85em;
            width: 100%;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 80%;
            margin-top: 50px;
            border-radius: 8px;
        }

        .close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }

        .gallery-card img {
            cursor: pointer;
            transition: 0.3s;
        }
    </style>

    <script>
        const modal = document.getElementById("imageModal");
        const modalImg = document.getElementById("fullImage");
        const closeBtn = document.getElementsByClassName("close")[0];

        document.querySelectorAll('.gallery-card img').forEach(img => {
            img.onclick = function() {
                modal.style.display = "block";
                modalImg.src = this.src;
            }
        });

        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
@endsection
