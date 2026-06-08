<table class="premium-table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->nama }}</td>

                <td>
                    {{ optional($booking->service)->nama }}
                </td>

                <td>
                    {{ $booking->tanggal_booking }}
                </td>

                <td>
                    {{ $booking->jam_booking }}
                </td>

                <td>
                    @php
                        $color = match ($booking->status) {
                            'Menunggu' => '#ffc107',
                            'Disetujui' => '#28a745',
                            'Selesai' => '#6c757d',
                            'Ditolak' => '#e74c3c',
                            default => '#999',
                        };
                    @endphp

                    <span
                        style="
                    background:{{ $color }};
                    color:white;
                    padding:6px 12px;
                    border-radius:20px;
                    font-size:12px;
                    margin-right:8px;
                ">
                        @if ($booking->status == 'Menunggu')
                            <i class="fa fa-clock"></i>
                        @elseif($booking->status == 'Disetujui')
                            <i class="fa fa-check"></i>
                        @elseif($booking->status == 'Selesai')
                            <i class="fa fa-flag"></i>
                        @elseif($booking->status == 'Ditolak')
                            <i class="fa fa-times"></i> {{-- ❌ icon --}}
                        @endif

                        {{ $booking->status }}
                    </span>

                    <select name="status" data-id="{{ $booking->id }}"
                        class="status-dropdown
                        @if ($booking->status == 'Menunggu') status-menunggu
                        @elseif($booking->status == 'Disetujui') status-disetujui
                        @elseif($booking->status == 'Selesai') status-selesai
                        @elseif($booking->status == 'Ditolak') status-ditolak @endif
                    "
                        {{ in_array($booking->status, ['Selesai', 'Ditolak']) ? 'disabled' : '' }}>

                        {{-- MENUNGGU --}}
                        @if ($booking->status == 'Menunggu')
                            <option value="Menunggu" selected>Menunggu</option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Ditolak">Ditolak</option>

                            {{-- DISETUJUI --}}
                        @elseif($booking->status == 'Disetujui')
                            <option value="Disetujui" selected>Disetujui</option>
                            <option value="Selesai">Selesai</option>

                            {{-- SELESAI --}}
                        @elseif($booking->status == 'Selesai')
                            <option value="Selesai" selected>Selesai</option>

                            {{-- DITOLAK --}}
                        @elseif($booking->status == 'Ditolak')
                            <option value="Ditolak" selected>Ditolak</option>
                        @endif
                </td>

                <td>
                    <form method="POST" action="{{ route('owner.bookings.destroy', $booking->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:25px; color:#777;">
                    Tidak ada data booking.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="pagination" style="margin-top:15px;">
    {{ $bookings->links() }}
</div>
