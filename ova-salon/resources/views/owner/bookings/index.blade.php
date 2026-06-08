@extends('layouts.owner')

@section('content')
    <h2>Manajemen Booking</h2>

    @if (session('success'))
        <div style="background:#d4edda; padding:10px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="box premium-box">

        <div class="section-title" style="margin-bottom:20px;">
            <h3 style="font-size:22px;">Manajemen Booking</h3>
        </div>

        <form method="GET" style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px; align-items:end;">

            <div>
                <label style="font-size:12px; color:#777;">Cari Nama</label><br>
                <input type="text" name="search" placeholder="Nama pelanggan..." value="{{ request('search') }}"
                    style="padding:8px 12px; border-radius:8px; border:1px solid #ddd;">
            </div>

            <div>
                <label style="font-size:12px; color:#777;">Periode Tanggal</label><br>
                <div class="date-wrapper">
                    <input type="text" id="daterange" name="daterange" value="{{ request('daterange') }}"
                        placeholder="Pilih rentang tanggal"
                        style="padding:8px 12px; border-radius:8px; border:1px solid #ddd;">
                </div>
            </div>

            <div>
                <label style="font-size:12px; color:#777;">Status</label><br>
                <select name="status" style="padding:8px 12px; border-radius:8px; border:1px solid #ddd;">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <button class="btn" style="height:38px;">Filter</button>
            </div>

            <div>
                <a href="{{ route('owner.bookings') }}"
                    style="height:38px; display:inline-flex; align-items:center; padding:0 15px; background:#6c757d; color:white; text-decoration:none; border-radius:8px;">
                    Reset
                </a>
            </div>

        </form>

        <style>
            .table-container {
                overflow-x: auto;
                width: 100%;
                background: white;
                border-radius: 15px;
                padding: 10px;
            }

            .chart-table-wrapper {
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            @media (min-width: 992px) {
                .chart-table-wrapper {
                    flex-direction: row;
                    align-items: flex-start;
                }
            }
        </style>

        <div class="chart-table-wrapper">
            <div style="flex:0 0 320px; width: 100%;">
                <div style="background:white; padding:25px; border-radius:20px; box-shadow:0 15px 35px rgba(0,0,0,0.06);">
                    <h4 style="margin-bottom:20px; text-align:center;">Status Booking</h4>
                    <div style="width:280px; height:280px; margin:auto;">
                        <canvas id="bookingStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <div style="flex:1; width: 100%;">
                <div id="table-wrapper" class="table-container">
                    @include('owner.bookings.partials.table')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('click', function(e) {

            if (e.target.closest('.btn-delete')) {

                e.preventDefault();

                let form = e.target.closest('form');

                Swal.fire({
                    title: 'Yakin hapus booking?',
                    text: "Data tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d6336c',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });

            }

        });
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />

    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>

    <script>
        new Litepicker({
            element: document.getElementById('daterange'),
            singleMode: false,
            format: 'YYYY-MM-DD',
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        let bookingChart;

        function renderChart(stats) {

            const total =
                stats.Menunggu +
                stats.Disetujui +
                stats.Selesai +
                (stats.Ditolak ?? 0);

            const centerTextPlugin = {
                id: 'centerText',
                afterDraw(chart) {
                    const {
                        ctx
                    } = chart;
                    const centerX = chart.width / 2;
                    const centerY = chart.height / 2;

                    ctx.save();
                    ctx.font = 'bold 22px Poppins';
                    ctx.fillStyle = '#333';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(total + ' Booking', centerX, centerY);
                }
            };

            if (bookingChart) bookingChart.destroy();

            bookingChart = new Chart(document.getElementById('bookingStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'],
                    datasets: [{
                        data: [
                            stats.Menunggu,
                            stats.Disetujui,
                            stats.Selesai,
                            stats.Ditolak ?? 0
                        ],
                        backgroundColor: ['#ffc107', '#28a745', '#6c757d', '#e74c3c']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                },
                plugins: [centerTextPlugin]
            });
        }

        renderChart({
            Menunggu: {{ $statusStats['Menunggu'] ?? 0 }},
            Disetujui: {{ $statusStats['Disetujui'] ?? 0 }},
            Selesai: {{ $statusStats['Selesai'] ?? 0 }},
            Ditolak: {{ $statusStats['Ditolak'] ?? 0 }}
        });
    </script>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const params = new URLSearchParams(formData).toString();

            fetch('/owner/bookings?' + params, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {

                    document.getElementById('table-wrapper').innerHTML = data.table;

                    renderChart(data.stats);
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi error saat load data!');
                });
        });
    </script>

    <script>
        document.addEventListener('change', function(e) {

            if (e.target.classList.contains('status-dropdown')) {

                const id = e.target.dataset.id;
                const value = e.target.value;

                fetch(`/owner/bookings/${id}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status: value
                        })
                    })
                    .then(res => res.json())
                    .then(() => {

                        document.querySelector('form').dispatchEvent(new Event('submit'));

                    })
                    .catch(err => {
                        console.error(err);
                        alert('Gagal update status!');
                    });

            }

        });

        document.addEventListener('click', function(e) {
            if (e.target.closest('.pagination a')) {
                e.preventDefault();

                const url = e.target.getAttribute('href');

                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {

                        document.getElementById('table-wrapper').innerHTML = data.table;

                        renderChart(data.stats);


                        window.history.pushState({}, '', url);
                    })
                    .catch(err => console.error(err));
            }
        });
    </script>
@endsection
