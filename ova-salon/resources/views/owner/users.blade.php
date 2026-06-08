@extends('layouts.owner')

@section('content')

    <h2>Manajemen User</h2>

    @if ($errors->any())
        <div class="alert-error">

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>
    @endif

    <div class="card-form">
        <h3>Tambah User</h3>

        <form method="POST" action="{{ route('owner.users.store') }}" class="form-user">
            @csrf

            <input type="text" name="name" placeholder="Nama" required>
            <input type="email" name="email" placeholder="Email" required>
            <div class="password-wrapper">

                <input type="password" name="password" id="password" placeholder="Password" required>

                <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>

            </div>

            <select name="role">
                <option value="owner">Owner</option>
                <option value="staff">Staff</option>
            </select>

            <button type="submit" class="btn-simpan">+ Tambah User</button>
        </form>
    </div>

    <br>

    <div class="box" style="padding: 15px;">
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table class="premium-table" style="width: 100%; min-width: 500px; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="padding: 12px; text-align: left;">Nama</th>
                        <th style="padding: 12px; text-align: left;">Email</th>
                        <th style="padding: 12px; text-align: left;">Role</th>
                        <th style="padding: 12px; text-align: left;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td style="padding: 12px;">{{ $user->name }}</td>
                            <td style="padding: 12px;">{{ $user->email }}</td>
                            <td style="padding: 12px;">
                                <span class="role-badge {{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                <form action="{{ route('owner.users.destroy', $user->id) }}" method="POST"
                                    class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" style="cursor: pointer;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function togglePassword() {

            const password = document.getElementById('password');

            if (password.type === 'password') {

                password.type = 'text';

            } else {

                password.type = 'password';
            }
        }

        document.querySelectorAll('.delete-form').forEach(form => {

            form.addEventListener('submit', function(e) {

                e.preventDefault();

                Swal.fire({

                    title: 'Hapus User?',
                    text: "Data user akan dihapus permanen",
                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#aaa',

                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'

                }).then((result) => {

                    if (result.isConfirmed) {

                        form.submit();
                    }
                });

            });

        });

        @if (session('success'))

            Swal.fire({

                toast: true,
                position: 'top-end',

                icon: 'success',

                title: '{{ session('success') }}',

                showConfirmButton: false,

                timer: 2500

            });
        @endif
    </script>

<style>
        .alert-error {
            background: #ffe5e5;
            color: #d90429;
            padding: 15px;
            border-radius: 14px;
            margin-bottom: 20px;
            border: 1px solid #ffccd5;
        }

        .alert-error p {
            margin: 5px 0;
        }

        .password-wrapper {
            position: relative;
            width: 210px;
            margin-right: 10px;
        }

        .password-wrapper input {
            width: 210px;
        }

        .form-user {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aa60d0;
        }

        @media (max-width: 768px) {
            .form-user input,
            .form-user select,
            .password-wrapper,
            .password-wrapper input {
                width: 100% !important;
                margin-right: 0 !important;
            }

            .form-user {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>

@endsection
