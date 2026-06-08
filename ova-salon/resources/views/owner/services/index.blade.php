@extends('layouts.owner')

@section('content')

    <h2>Data Pelayanan</h2>

    <div class="box premium-box">

        <div style="display:flex; gap:20px; margin-bottom:30px;">


            <div
                style="flex:1; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                <h4>Total Layanan</h4>
                <h2>{{ $totalServices }}</h2>
            </div>


            <div
                style="flex:1; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                <h4>Rata-rata Harga</h4>
                <h2>Rp {{ number_format($averagePrice, 0, ',', '.') }}</h2>
            </div>

            <div
                style="flex:1; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                <h4>Layanan Termahal</h4>
                <h2>
                    {{ optional($mostExpensive)->nama }}
                    <br>
                    <small>
                        Rp {{ number_format(optional($mostExpensive)->harga, 0, ',', '.') }}
                    </small>
                </h2>
            </div>
        </div>



        <div
            style="
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    margin-bottom:30px;
    ">

            <h3 style="margin-bottom:20px;">📊 Layanan Paling Laku</h3>
            <canvas id="popularServicesChart" height="120"></canvas>
        </div>

        <div
            style="
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    margin-bottom:30px;
    ">

            <h3 style="margin-bottom:20px;">📅 Statistik Booking per Layanan</h3>

            <canvas id="bookingStatsChart" height="120"></canvas>
        </div>

        <div style="display:flex; justify-content:space-between; margin-bottom:20px;">

            <form method="GET">

                <input type="text" name="search" placeholder="Cari layanan..." value="{{ request('search') }}"
                    style="padding:8px 12px; border-radius:8px; border:1px solid #ddd; width:250px;">

                <button class="btn">Cari</button>

            </form>

            <button id="btnAddService"
                style="background:#d63384; color:white; border:none; padding:10px 18px; border-radius:8px;">
                + Tambah Layanan
            </button>

        </div>

        <div style="overflow-x: auto; width: 100%; -webkit-overflow-scrolling: touch;">
            <table class="premium-table" style="width: 100%; min-width: 600px;">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                @if ($service->image)
                                    <img src="{{ asset('storage/' . $service->image) }}" width="50"
                                        style="border-radius: 8px;">
                                @endif
                            </td>

                            <td>{{ $service->nama }}</td>

                            <td>Rp {{ number_format($service->harga, 0, ',', '.') }}</td>

                            <td>
                                @php
                                    $badge = match ($service->kategori) {
                                        'Hair' => '#ff69b4',
                                        'Beauty' => '#8a2be2',
                                        'Nails' => '#f1c40f',
                                        default => '#999',
                                    };
                                @endphp
                                <span
                                    style="background:{{ $badge }}; color:white; padding:5px 12px; border-radius:20px; font-size:12px;">
                                    {{ $service->kategori }}
                                </span>
                            </td>

                            <td>{{ $service->deskripsi }}</td>

                            <td>

                                <button type="button" class="btn-edit" data-id="{{ $service->id }}"
                                    data-nama="{{ $service->nama }}" data-harga="{{ $service->harga }}"
                                    data-kategori="{{ $service->kategori }}" data-deskripsi="{{ $service->deskripsi }}"
                                    style="background:#f39c12; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer; font-size:12px; margin-right:5px;">
                                    Edit
                                </button>


                                <button type="button" class="btn-delete" data-id="{{ $service->id }}"
                                    style="background:#e74c3c; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer; font-size:12px;">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:25px;">Tidak ada layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:15px;">
            @if ($services->hasPages())
                <div style="margin-top:25px; text-align:center;">

                    @if ($services->onFirstPage())
                        <span style="margin:0 8px; color:#ccc;">&laquo;</span>
                    @else
                        <a href="{{ $services->previousPageUrl() }}"
                            style="margin:0 8px; text-decoration:none; color:#d63384;">
                            &laquo;
                        </a>
                    @endif

                    @foreach ($services->getUrlRange(1, $services->lastPage()) as $page => $url)
                        @if ($page == $services->currentPage())
                            <span
                                style="
                        margin:0 6px;
                        padding:6px 12px;
                        background:#d63384;
                        color:white;
                        border-radius:8px;
                    ">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                style="
                        margin:0 6px;
                        padding:6px 12px;
                        background:#f8f9fa;
                        text-decoration:none;
                        border-radius:8px;
                        color:#333;
                    ">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($services->hasMorePages())
                        <a href="{{ $services->nextPageUrl() }}"
                            style="margin:0 8px; text-decoration:none; color:#d63384;">
                            &raquo;
                        </a>
                    @else
                        <span style="margin:0 8px; color:#ccc;">&raquo;</span>
                    @endif

                </div>
            @endif
        </div>

    </div>

    <div id="serviceModal" class="service-modal">

        <div class="service-modal-content">

            <div class="modal-header">

                <h3 id="modalTitle">Tambah Layanan</h3>

                <button class="close-btn" onclick="closeModal()">
                    ✕
                </button>

            </div>

            <input type="hidden" id="service_id">

            <div class="input-box">
                <label>Nama Layanan</label>
                <input type="text" id="nama" class="modern-input">
            </div>

            <div class="input-box">
                <label>Harga</label>
                <input type="number" id="harga" class="modern-input">
            </div>

            <div class="input-box">
                <label>Kategori</label>

                <select id="kategori" class="modern-input">

                    <option value="">-- Pilih Kategori --</option>
                    <option value="Hair">Hair</option>
                    <option value="Beauty">Beauty</option>
                    <option value="Nails">Nails</option>

                </select>
            </div>

            <div class="input-box">
                <label>Gambar Layanan</label>

                <input type="file" id="image" class="modern-file">
            </div>

            <div class="input-box">
                <label>Deskripsi</label>

                <textarea id="deskripsi" class="modern-input textarea-modern"></textarea>
            </div>

            <div class="modal-footer">

                <button class="btn-cancel" onclick="closeModal()">
                    Batal
                </button>

                <button id="saveService" class="btn-save-service">
                    Simpan
                </button>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const modal = document.getElementById('serviceModal')

        document.getElementById('btnAddService').onclick = () => {

            document.getElementById('modalTitle').innerText = "Tambah Layanan"

            document.getElementById('service_id').value = ""
            document.getElementById('nama').value = ""
            document.getElementById('harga').value = ""
            document.getElementById('kategori').value = ""
            document.getElementById('deskripsi').value = ""

            modal.style.display = "flex"

        }

        function closeModal() {
            modal.style.display = "none"
        }
    </script>

    <script>
        document.querySelectorAll('.btn-edit').forEach(btn => {

            btn.addEventListener('click', function() {

                document.getElementById('modalTitle').innerText = "Edit Layanan"

                document.getElementById('service_id').value = this.dataset.id
                document.getElementById('nama').value = this.dataset.nama
                document.getElementById('harga').value = this.dataset.harga
                document.getElementById('kategori').value = this.dataset.kategori
                document.getElementById('deskripsi').value = this.dataset.deskripsi

                modal.style.display = "flex"

            })

        })
    </script>

    <script>
        document.getElementById('saveService').onclick = function() {

            const id = document.getElementById('service_id').value

            const formData = new FormData()

            formData.append('nama', document.getElementById('nama').value)
            formData.append('harga', document.getElementById('harga').value)
            formData.append('kategori', document.getElementById('kategori').value)
            formData.append('deskripsi', document.getElementById('deskripsi').value)

            const image = document.getElementById('image')

            if (image.files[0]) {
                formData.append('image', image.files[0])
            }

            if (id) {
                formData.append('_method', 'PUT')
            }

            fetch(id ? `/owner/services/${id}` : '/owner/services', {

                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },

                    body: formData

                })

                .then(res => res.json())
                .then(() => {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil disimpan',
                        timer: 1500,
                        showConfirmButton: false
                    })

                    modal.style.display = "none"

                    setTimeout(() => location.reload(), 800)

                })

        }
    </script>

    <script>
        document.querySelectorAll('.btn-delete').forEach(btn => {

            btn.addEventListener('click', function() {

                const id = this.dataset.id

                Swal.fire({

                    title: 'Hapus layanan?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya hapus'

                }).then(result => {

                    if (result.isConfirmed) {

                        fetch(`/owner/services/${id}`, {

                                method: 'DELETE',

                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }

                            })
                            .then(() => {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil dihapus',
                                    timer: 1200,
                                    showConfirmButton: false
                                })

                                setTimeout(() => location.reload(), 1000)

                            })

                    }

                })

            })

        })
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const serviceLabels = [
            @foreach ($popularServices as $service)
                '{{ $service->nama }}',
            @endforeach
        ];

        const serviceData = [
            @foreach ($popularServices as $service)
                {{ $service->bookings_count }},
            @endforeach
        ];

        new Chart(document.getElementById('popularServicesChart'), {

            type: 'bar',

            data: {
                labels: serviceLabels,
                datasets: [{
                    label: 'Jumlah Booking',
                    data: serviceData
                }]
            },

            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }

        });
    </script>

    <script>
        const bookingLabels = [
            @foreach ($bookingStats as $service)
                '{{ $service->nama }}',
            @endforeach
        ];

        const bookingCounts = [
            @foreach ($bookingStats as $service)
                {{ $service->bookings_count }},
            @endforeach
        ];

        new Chart(document.getElementById('bookingStatsChart'), {

            type: 'bar',

            data: {
                labels: bookingLabels,
                datasets: [{
                    label: 'Total Booking',
                    data: bookingCounts,
                    backgroundColor: '#8a2be2'
                }]
            },

            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }

        });
    </script>

<style>
        .service-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(6px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn .3s ease;
            padding: 20px;
            overflow-y: auto;
        }

        .service-modal-content {
            width: 100%;
            max-width: 540px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 30px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            animation: slideUp .35s ease;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
            margin: 20px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 32px;
            color: #aa60d0;
            margin: 0;
        }

        .close-btn {
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ead8f8;
            color: #aa60d0;
            font-size: 18px;
            cursor: pointer;
            transition: .3s;
        }

        .close-btn:hover {
            transform: rotate(90deg);
            background: #b56ed6;
            color: white;
        }

        .input-box {
            margin-bottom: 20px;
        }

        .input-box label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .modern-input {
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 16px;
            background: white;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
            font-size: 15px;
            transition: .3s;
            box-sizing: border-box;
        }

        .modern-input:focus {
            outline: none;
            transform: scale(1.02);
            box-shadow: 0 0 0 4px rgba(180, 100, 220, 0.2);
        }

        .textarea-modern {
            min-height: 100px;
            resize: none;
        }

        .modern-file {
            width: 100%;
            padding: 12px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save-service {
            background: linear-gradient(135deg,
                    #aa60d0,
                    #deb8f8);
            border: none;
            color: white;
            padding: 13px 24px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 10px 20px rgba(180, 100, 220, .25);
        }

        .btn-save-service:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(180, 100, 220, .35);
        }

        .btn-cancel {
            background: #eee;
            border: none;
            padding: 13px 22px;
            border-radius: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-cancel:hover {
            background: #ddd;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .service-modal-content::-webkit-scrollbar {
            width: 8px;
        }

        .service-modal-content::-webkit-scrollbar-thumb {
            background: #c99ee8;
            border-radius: 20px;
        }
    </style>
    <style>
        @media (max-width: 768px) {
            .box > div[style*="display:flex"] {
                flex-direction: column !important;
                gap: 15px !important;
            }

            div[style*="justify-content:space-between"] {
                flex-direction: column !important;
                gap: 10px;
            }

            #btnAddService {
                width: 100%;
                text-align: center;
            }

            .box {
                padding: 10px !important;
            }
        }
    </style>

@endsection
