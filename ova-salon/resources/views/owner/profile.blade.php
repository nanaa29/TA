@extends('layouts.owner')

@section('content')

    <div class="profile-wrapper">

        <div class="profile-card">

            <h2>Profile Owner</h2>

            @if ($errors->any())
                <div
                    style="
                background:#ffe5e5;
                color:#d63031;
                padding:15px;
                border-radius:10px;
                margin-bottom:20px;
            ">

                    <ul>

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif

            @if (session('success'))
                <div
                    style="
            background:#d4edda;
            color:#155724;
            padding:15px;
            border-radius:12px;
            margin-bottom:20px;
            font-weight:600;
        ">

                    {{ session('success') }}

                </div>
            @endif

            <form method="POST" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data">

                @csrf

                <div class="photo-section">

                    <div class="photo-wrapper">

                        <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/default-profile.png') }}"
                            class="profile-photo">

                    </div>

                </div>

                <div class="input-group">
                    <label>Foto Profile</label>
                    <input type="file" id="imageInput" accept="image/*">

                    <input type="hidden" name="cropped_image" id="croppedImage">
                </div>

                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}">
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}">
                </div>

                <div class="input-group">

                    <label>Password Lama</label>

                    <div class="password-box">

                        <input type="password" name="old_password" id="oldPassword" placeholder="Masukkan password lama">

                        <span class="toggle-password" onclick="togglePassword('oldPassword', this)">
                            👁
                        </span>

                    </div>

                </div>

                <div class="input-group">

                    <label>Password Baru</label>

                    <div class="password-box">

                        <input type="password" name="password" id="newPassword" placeholder="Minimal 8 karakter">

                        <span class="toggle-password" onclick="togglePassword('newPassword', this)">
                            👁
                        </span>

                    </div>

                </div>

                <button type="submit" class="btn-save">
                    Simpan Profile
                </button>

            </form>

            <div id="cropModal" class="crop-modal">

                <div class="crop-box">

                    <img id="cropImage">

                    <button type="button" id="cropBtn" class="btn-save">

                        Crop Foto

                    </button>

                </div>

            </div>

        </div>

    </div>

<style>
        .profile-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            animation: fadeIn 1s ease;
        }

        .profile-card {
            width: 100%;
            max-width: 600px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(15px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: 0.4s;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }

        .profile-card h2 {
            font-size: 36px;
            margin-bottom: 30px;
            color: #aa60d0;
        }

        .photo-section {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        .photo-wrapper {
            position: relative;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #ead8f8;
            transition: 0.4s;
            box-shadow: 0 10px 30px rgba(180, 100, 220, 0.3);
        }

        .profile-photo:hover {
            transform: scale(1.08) rotate(3deg);
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            box-sizing: border-box;
            border: none;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            font-size: 15px;
            transition: 0.3s;
        }

        .input-group input:focus {
            outline: none;
            transform: scale(1.02);
            box-shadow: 0 0 0 3px rgba(180, 100, 220, 0.2);
        }

        .btn-save {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg,
                    #aa60d0,
                    #deb8f8);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 10px 20px rgba(180, 100, 220, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(180, 100, 220, 0.4);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width:768px) {
            .profile-card {
                padding: 25px;
            }

            .profile-card h2 {
                font-size: 28px;
                text-align: center;
            }

            .profile-photo {
                width: 120px;
                height: 120px;
            }
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            width: 100%;
            padding-right: 50px;
            box-sizing: border-box;
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #aa60d0;
            user-select: none;
        }

        .crop-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .crop-box {
            background: white;
            padding: 20px;
            border-radius: 20px;
            width: 400px;
        }

        #cropImage {
            max-width: 100%;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function togglePassword(id, element) {

            const input = document.getElementById(id);

            if (input.type === 'password') {

                input.type = 'text';

                element.innerHTML = '🙈';

            } else {

                input.type = 'password';

                element.innerHTML = '👁';
            }
        }
    </script>

    <script>
        @if (session('success'))

            Swal.fire({

                toast: true,

                position: 'top-end',

                icon: 'success',

                title: '{{ session('success') }}',

                showConfirmButton: false,

                timer: 3000,

                timerProgressBar: true

            });
        @endif

        @if ($errors->any())

            Swal.fire({

                icon: 'error',

                title: 'Oops...',

                html: `

        @foreach ($errors->all() as $error)
            {{ $error }} <br>
        @endforeach

    `

            });
        @endif
    </script>

    <script>
        let cropper;

        const imageInput = document.getElementById('imageInput');

        const cropImage = document.getElementById('cropImage');

        const cropModal = document.getElementById('cropModal');

        const croppedImage = document.getElementById('croppedImage');

        imageInput.addEventListener('change', function(e) {

            const file = e.target.files[0];

            const reader = new FileReader();

            reader.onload = function(event) {

                cropImage.src = event.target.result;

                cropModal.style.display = 'flex';

                cropper = new Cropper(cropImage, {

                    aspectRatio: 1,

                    viewMode: 1
                });
            }

            reader.readAsDataURL(file);
        });

        document.getElementById('cropBtn')
            .addEventListener('click', function() {

                const canvas = cropper.getCroppedCanvas({

                    width: 300,

                    height: 300

                });

                croppedImage.value = canvas.toDataURL();

                cropModal.style.display = 'none';
            });
    </script>

@endsection
