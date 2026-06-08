@extends('layouts.staff')

@section('content')
    <h2>Kalender Booking</h2>

    <div class="box" style="padding: 15px; background: white; border-radius: 15px; margin-bottom: 20px;">
        <div id='calendar'></div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            var calendarEl = document.getElementById('calendar');

            let bookingEvents = [];
            try {
                bookingEvents = await fetch("{{ route('staff.calendar.events') }}")
                    .then(res => res.json());
            } catch (error) {
                console.error("Gagal memuat data booking:", error);
            }

            let holidayEvents = [{
                    title: '🎉 Tahun Baru',
                    start: '2026-01-01',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Isra Miraj',
                    start: '2026-01-16',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Imlek',
                    start: '2026-02-17',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Nyepi',
                    start: '2026-03-19',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Idul Fitri',
                    start: '2026-03-20',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Hari Buruh',
                    start: '2026-05-01',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Hari Kemerdekaan',
                    start: '2026-08-17',
                    color: '#ff4d6d',
                    textColor: '#fff'
                },
                {
                    title: '🎉 Natal',
                    start: '2026-12-25',
                    color: '#ff4d6d',
                    textColor: '#fff'
                }
            ];

            let allEvents = [...bookingEvents, ...holidayEvents];

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth',
                height: 'auto',
                events: allEvents,
                headerToolbar: {
                    left: 'prev',
                    center: 'title',
                    right: 'next'
                },

                windowResize: function(view) {
                    if (window.innerWidth < 768) {
                        calendar.changeView('listMonth');
                    } else {
                        calendar.changeView('dayGridMonth');
                    }
                }
            });

            calendar.render();
        });
    </script>

<style>
        #calendar {
            width: 100%;
            min-height: 400px;
        }

        @media (max-width: 768px) {
            .box {
                padding: 5px !important;
            }

            #calendar {
                min-height: 450px !important;
            }

            .fc .fc-toolbar.fc-header-toolbar {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                margin-bottom: 10px !important;
            }

            .fc .fc-toolbar-title {
                font-size: 0.9rem !important;
                margin: 0 !important;
            }

            .fc .fc-button {
                padding: 2px 8px !important;
                font-size: 0.8rem !important;
                line-height: 1 !important;
            }

            .fc .fc-button-group {
                display: flex !important;
                gap: 2px !important;
            }

            .fc .fc-list-table {
                font-size: 0.85rem !important;
            }
        }
    </style>
@endsection
