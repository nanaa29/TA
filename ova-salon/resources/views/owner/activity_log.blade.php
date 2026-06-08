@extends('layouts.owner')

@section('content')
    <h2>Activity Log</h2>

    <div class="card-form">
        <h3>Filter Activity Log</h3>

        <form method="GET" class="filter-box">

            <div class="date-group">
                <label>Cari Aktivitas</label>
                <input type="text" name="search" placeholder="Cari aktivitas...">
            </div>

            <div class="date-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date">
            </div>

            <div class="date-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date">
            </div>

            <div class="filter-button-group">
                <button type="submit" class="btn-filter">Filter</button>
                <a href="{{ route('owner.activitylog') }}" class="btn-reset">Reset</a>
            </div>

        </form>
    </div>

    <div class="box">

        <table class="premium-table">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $log->user_name }}</td>

                        <td>
                            <span class="role-badge {{ $log->role }}">
                                {{ ucfirst($log->role) }}
                            </span>
                        </td>

                        <td>
                            <span
                                class="activity
        @if (str_contains($log->activity, 'menambah')) act-add
        @elseif(str_contains($log->activity, 'mengubah')) act-update
        @elseif(str_contains($log->activity, 'menghapus')) act-delete
        @elseif(str_contains($log->activity, 'login')) act-login
        @elseif(str_contains($log->activity, 'export')) act-export
        @elseif(str_contains($log->activity, 'membuka')) act-view @endif
    ">
                                {{ $log->activity }}
                            </span>
                        </td>

                        <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>

                    </tr>
                @endforeach

            </tbody>

        </table>

        <div style="margin-top:20px;">
            {{ $logs->links() }}
        </div>

    </div>
@endsection
