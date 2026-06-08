<h2>Laporan Booking Ova Salon</h2>

<table border="1" width="100%" cellspacing="0" cellpadding="5">

    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Layanan</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    @foreach ($reports as $r)
        <tr>
            <td>{{ $r->nama }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ $r->service->name }}</td>
            <td>{{ $r->tanggal_booking }}</td>
            <td>{{ $r->status }}</td>
        </tr>
    @endforeach

</table>
