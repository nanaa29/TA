@extends('layouts.staff')

@section('content')
    <div class="header-section">
        <h2 class="main-title">Manajemen Booking</h2>
        <h3 class="sub-title">Booking Hari Ini</h3>
    </div>

    <div class="booking-container">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->nama }}</td>
                            <td>{{ optional($booking->service)->nama }}</td>
                            <td>{{ $booking->tanggal_booking }}</td>
                            <td>
                                <span class="status-badge"
                                    style="background: {{ $booking->status == 'Menunggu'
                                        ? '#ffc107'
                                        : ($booking->status == 'Disetujui'
                                            ? '#0d6efd'
                                            : ($booking->status == 'Selesai'
                                                ? '#28a745'
                                                : '#dc3545')) }}; padding:6px 12px; border-radius:20px; color:white; font-size:13px;">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('staff.bookings.updateStatus', $booking->id) }}"
                                    class="form-aksi">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="status-select" data-id="{{ $booking->id }}"
                                        {{ in_array($booking->status, ['Selesai', 'Ditolak']) ? 'disabled' : '' }}>
                                        @if ($booking->status == 'Menunggu')
                                            <option value="Menunggu" selected>Menunggu</option>
                                            <option value="Disetujui">Disetujui</option>
                                            <option value="Ditolak">Ditolak</option>
                                        @elseif($booking->status == 'Disetujui')
                                            <option value="Disetujui" selected>Disetujui</option>
                                            <option value="Selesai">Selesai</option>
                                        @else
                                            <option value="{{ $booking->status }}" selected>{{ $booking->status }}</option>
                                        @endif

                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.querySelectorAll('.status-select').forEach(select => {

            select.addEventListener('change', function() {

                let bookingId = this.dataset.id;
                let status = this.value;

                fetch(`/staff/bookings/${bookingId}/status`, {

                        method: 'PATCH',

                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({
                            status: status
                        })

                    })

                    .then(response => response.json())

                    .then(data => {

                        if (!data.success) {

                            alert(data.message);
                            return;

                        }

                        let row = select.closest('tr');

                        let badge = row.querySelector('.status-badge');

                        badge.innerText = data.status;

                        if (data.status == 'Menunggu') {

                            badge.style.background = '#ffc107';

                        } else if (data.status == 'Disetujui') {

                            badge.style.background = '#0d6efd';

                        } else if (data.status == 'Selesai') {

                            badge.style.background = '#28a745';

                            select.disabled = true;

                        } else if (data.status == 'Ditolak') {

                            badge.style.background = '#dc3545';

                            select.disabled = true;
                        }

                        let toast = document.getElementById('toastSuccess');

                        toast.innerHTML = data.message + ' ✔';

                        toast.style.display = 'block';

                        setTimeout(() => {

                            toast.style.display = 'none';

                        }, 2000);

                    });

            });

        });
    </script>

<style>
        .form-aksi {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .booking-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .booking-container:hover {
            transform: translateY(-3px);
        }

        .premium-table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 20px;
        }

        .premium-table th {
            background: #ead8f8;
            padding: 18px;
            font-size: 15px;
        }

        .premium-table td {
            padding: 18px;
            background: white;
            border-bottom: 1px solid #f1f1f1;
        }

        .premium-table tr:hover td {
            background: #faf5ff;
            transition: 0.3s;
        }

        .status-select {
            padding: 10px 14px;
            border: none;
            border-radius: 12px;
            background: #f3e0ff;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: 0.3s;
        }

        .status-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(180, 100, 220, 0.2);
        }

        .status-select:disabled {
            background: #ddd;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            display: none;
            z-index: 9999;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: fadeToast 0.4s ease;
        }

        @keyframes fadeToast {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-section {
            margin-bottom: 25px;
            padding: 0 10px;
            text-align: left;
        }

        .main-title {
            font-size: 28px;
            font-weight: 800;
            color: #333;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .sub-title {
            font-size: 16px;
            font-weight: 500;
            color: #aa60d0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ========================= */
        /* RESPONSIVE MOBILE STAFF */
        /* ========================= */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 10px;
        }

        @media (max-width: 768px) {
            .premium-table {
                display: table;
                min-width: 600px;
            }

            .premium-table td,
            .premium-table th {
                display: table-cell;
                white-space: nowrap;
            }

            .premium-table td:nth-child(n)::before {
                content: none !important;
            }
        }
    </style>

    <div class="toast" id="toastSuccess">
        Status berhasil diupdate ✔
    </div>
@endsection
