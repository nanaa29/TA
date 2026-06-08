@extends('layouts.owner')

@section('content')
    <h2>Data Pelanggan</h2>

    <div class="box premium-box">
        <div style="overflow-x: auto; width: 100%; -webkit-overflow-scrolling: touch;">
            <table class="premium-table" style="width: 100%; min-width: 400px;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Total Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customer->nama }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->total_booking }}</td>
                            <td>
                                <a href="{{ route('owner.customers.detail', $customer->email) }}"
                                    style="background:#d63384; color:white; padding:5px 12px; border-radius:8px; text-decoration:none; font-size:14px;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:20px;">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
