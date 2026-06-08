<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Booking Baru - Ova Salon</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f9f9f9; padding:20px;">

    <div
        style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:10px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">

        <h2 style="color:#694b7a; margin-bottom:20px;">
            Booking Baru Masuk 🚀
        </h2>

        <p><strong>Nama:</strong><br> {{ $booking->nama }}</p>

        <p><strong>Email:</strong><br> {{ $booking->email }}</p>

        <p><strong>No HP:</strong><br> {{ $booking->no_hp }}</p>

        <p><strong>Layanan:</strong><br> {{ $booking->layanan }}</p>

        <p><strong>Tanggal Booking:</strong><br> {{ $booking->tanggal_booking }}</p>

        <p><strong>Jam Booking:</strong><br> {{ $booking->jam_booking }}</p>

        @if ($booking->catatan)
            <p><strong>Catatan Tambahan:</strong><br> {{ $booking->catatan }}</p>
        @endif

        <p><strong>Status:</strong> {{ $booking->status }}</p>

        <hr style="margin:30px 0;">

        <p style="color:#777;">
            Silakan login ke sistem untuk memproses booking ini.
        </p>

        <p style="font-size:12px; color:#aaa; margin-top:30px;">
            Email otomatis dari Sistem Booking Ova Salon.
        </p>

    </div>

</body>

</html>
