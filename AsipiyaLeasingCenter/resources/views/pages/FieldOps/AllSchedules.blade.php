@extends('layout.admin')

@section('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.css" />
<style>
    :root {
        --fo-primary: #2563eb;
        --fo-success: #16a34a;
        --fo-warning: #d97706;
        --fo-danger: #dc2626;
        --fo-muted: #6b7280;
        --fo-border: #e5e7eb;
        --fo-bg: #f8fafc;
        --fo-card-bg: #ffffff;
        --fo-radius: 14px;
    }

    .as-page-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        border-radius: 16px;
        padding: 2rem 2.5rem;
        color: #fff;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .as-page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .as-page-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0 0 0.25rem 0;
        letter-spacing: -0.5px;
    }

    .as-page-header p {
        font-size: 0.85rem;
        opacity: 0.85;
        margin: 0;
    }

    .as-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.78rem;
        margin-bottom: 0.75rem;
        opacity: 0.9;
    }

    .as-breadcrumb a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
    }

    .as-breadcrumb a:hover {
        color: #fff;
    }

    .as-breadcrumb .separator {
        color: rgba(255, 255, 255, 0.4);
    }

    .as-breadcrumb .current {
        color: #fff;
        font-weight: 600;
    }

    .as-card {
        background: var(--fo-card-bg);
        border: 1px solid var(--fo-border);
        border-radius: var(--fo-radius);
        overflow: hidden;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.04);
    }

    .as-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--fo-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafbfc;
    }

    .as-card-header h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .as-card-header p {
        font-size: 0.75rem;
        color: var(--fo-muted);
        margin: 2px 0 0;
    }

    .as-card-body {
        padding: 1.5rem;
    }

    /* Summary Stat Cards */
    .as-stat-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .as-stat-card {
        flex: 1;
        min-width: 160px;
        background: #fff;
        border: 1px solid var(--fo-border);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        transition: all 0.2s;
    }

    .as-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
    }

    .as-stat-card .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
    }

    .as-stat-card .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111827;
        line-height: 1;
    }

    .as-stat-card .stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fo-muted);
        margin-top: 0.35rem;
    }

    /* DataTable overrides */
    .as-card table.dataTable thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fo-muted);
        border-bottom: 1px solid var(--fo-border);
        padding: 0.8rem 1rem;
        background: #fafbfc;
    }

    .as-card table.dataTable tbody td {
        font-size: 0.83rem;
        color: #374151;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .as-card table.dataTable tbody tr:hover td {
        background: #f8faff;
    }

    .as-card .dataTables_wrapper .dataTables_filter input {
        border: 1px solid var(--fo-border);
        border-radius: 8px;
        padding: 0.4rem 0.8rem;
        font-size: 0.83rem;
        outline: none;
    }

    .as-card .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--fo-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .as-card .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--fo-border);
        border-radius: 6px;
        padding: 0.3rem 0.5rem;
        font-size: 0.83rem;
    }

    .as-card .dataTables_wrapper .dataTables_info {
        font-size: 0.78rem;
        color: var(--fo-muted);
    }

    .as-card .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px !important;
        font-size: 0.78rem;
        padding: 0.3rem 0.7rem !important;
        margin: 0 2px;
    }

    .as-card .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--fo-primary) !important;
        border-color: var(--fo-primary) !important;
        color: #fff !important;
    }

    /* ---- FullCalendar Custom Overrides ---- */
    .fc-theme-standard .fc-scrollgrid { border: 1px solid var(--fo-border); border-radius: 8px; overflow: hidden; }
    .fc-theme-standard td, .fc-theme-standard th { border-color: var(--fo-border); }
    .fc .fc-day-today { background-color: transparent !important; }
    .fc .fc-col-header-cell.fc-day-today { border-top: 3px solid var(--fo-primary) !important; }
    .fc .fc-col-header-cell.fc-day-today .fc-col-header-cell-cushion { color: var(--fo-primary) !important; font-weight: 700; }
    .fc .fc-col-header-cell-cushion {
        text-transform: uppercase; font-size: 0.75rem; font-weight: 600; color: var(--fo-muted);
        padding: 12px 0 !important; text-decoration: none !important;
    }
    .fc .fc-timegrid-slot-label-cushion { font-size: 0.7rem; font-weight: 600; color: var(--fo-muted); text-transform: uppercase; }
    .fc .fc-timegrid-slot { height: 4.5rem !important; }
    .fc-v-event {
        background-color: transparent !important; border: none !important; box-shadow: none !important;
    }
    .fc-event-main-custom { font-size: 0.75rem; font-weight: 600; line-height: 1.2; }
    .fc-event-time-custom { font-size: 0.65rem; opacity: 0.8; margin-top: 2px; }
</style>
@endsection

@section('content')
<div class="container-fluid py-3">
    {{-- Page Header with Breadcrumb --}}
    <div class="as-page-header">
        <div class="as-breadcrumb">
            <a href="/"><i class="bi bi-house-door"></i></a>
            <span class="separator">/</span>
            <a href="{{ route('field-ops-admin.index') }}">Field Operations</a>
            <span class="separator">/</span>
            <span class="current">All Schedules</span>
        </div>
        <h1><i class="bi bi-calendar2-week me-2"></i>All Center Schedules</h1>
        <p>View schedules across all centers and routes in one place.</p>
    </div>

    {{-- Summary Stats --}}
    <div class="as-stat-row" id="statsRow">
        <div class="as-stat-card">
            <div class="stat-icon" style="background: #dbeafe; color: #2563eb;"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-value" id="statTotal">-</div>
            <div class="stat-label">Total Scheduled</div>
        </div>
        <div class="as-stat-card">
            <div class="stat-icon" style="background: #dcfce7; color: #16a34a;"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value" id="statCompleted">-</div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="as-stat-card">
            <div class="stat-icon" style="background: #fef3c7; color: #d97706;"><i class="bi bi-clock-history"></i></div>
            <div class="stat-value" id="statUpcoming">-</div>
            <div class="stat-label">Upcoming</div>
        </div>
        <div class="as-stat-card">
            <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="bi bi-geo-alt"></i></div>
            <div class="stat-value" id="statRoutes">-</div>
            <div class="stat-label">Routes Covered</div>
        </div>
    </div>

    {{-- Schedule Card with Table/Calendar Toggle --}}
    <div class="as-card">
        <div class="as-card-header">
            <div>
                <h5><i class="bi bi-table me-2" style="color: var(--fo-primary);"></i>Schedule List</h5>
                <p>All scheduled visits across every center</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                {{-- Calendar Navigation (hidden by default) --}}
                <div id="as-calendar-nav" class="d-flex gap-2 align-items-center me-3" style="display: none !important;">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-white border px-2" id="as-cal-prev"><i class="bi bi-chevron-left"></i></button>
                        <button class="btn btn-white border px-3 fw-bold" id="as-cal-today" style="min-width: 60px;">Today</button>
                        <button class="btn btn-white border px-2" id="as-cal-next"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <div class="btn-group btn-group-sm ms-2">
                        <button class="btn btn-white border px-3 as-cal-view-btn active" data-view="timeGridWeek">Week</button>
                        <button class="btn btn-white border px-3 as-cal-view-btn" data-view="timeGridDay">Day</button>
                    </div>
                    <h6 class="mb-0 fw-bold text-dark ms-2" id="as-cal-title" style="font-size: 0.9rem; min-width: 150px;"></h6>
                </div>
                {{-- View Toggle --}}
                <div class="btn-group btn-group-sm p-1 bg-light rounded-pill" role="group">
                    <button type="button" class="btn btn-white rounded-pill px-3 active" id="as-view-table-btn"><i class="bi bi-table me-1"></i> Table</button>
                    <button type="button" class="btn btn-white rounded-pill px-3" id="as-view-calendar-btn"><i class="bi bi-calendar3 me-1"></i> Calendar</button>
                </div>
            </div>
        </div>

        {{-- Calendar View (hidden by default) --}}
        <div class="p-4" id="as-calendar-view-container" style="display: none;">
            <div id="as-calendar"></div>
        </div>

        {{-- Table View --}}
        <div class="as-card-body" id="as-table-view-container">
            <table class="table w-100" id="allSchedulesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Center Name</th>
                        <th>Route</th>
                        <th>Scheduled At</th>
                        <th>Scheduled End</th>
                        <th>Officer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.js"></script>
<script>
$(document).ready(function() {
    const schedulesUrl = '{{ route("field-ops-admin.schedules-table") }}';

    /* ── DataTable ────────────────────────────────── */
    var table = $('#allSchedulesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: schedulesUrl,
            type: 'GET'
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, width: '40px' },
            { data: 'center_name', name: 'center_name' },
            { data: 'route_name', name: 'route.route_name' },
            { data: 'scheduled_at', name: 'scheduled_date_time' },
            { data: 'scheduled_end_at', name: 'scheduled_end_time' },
            { data: 'officer', name: 'id_officer' },
            { data: 'status', name: 'status', orderable: false, searchable: false }
        ],
        order: [[3, 'asc']],
        pageLength: 25,
        autoWidth: false,
        responsive: true,
        language: {
            emptyTable: '<div class="text-center py-4"><i class="bi bi-calendar-x" style="font-size: 2rem; color: #d1d5db;"></i><p class="mt-2 text-muted" style="font-size:0.85rem;">No scheduled visits found.</p></div>',
            processing: '<div class="text-center"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading...</div>'
        },
        drawCallback: function(settings) {
            updateStats();
        }
    });

    function updateStats() {
        var info = table.page.info();
        $('#statTotal').text(info.recordsTotal);

        var completed = 0, upcoming = 0;
        var routes = new Set();

        table.rows().every(function() {
            var data = this.data();
            if (data.status && data.status.indexOf('Completed') !== -1) {
                completed++;
            } else {
                upcoming++;
            }
            if (data.route_name && data.route_name !== '-') {
                routes.add(data.route_name);
            }
        });

        $('#statCompleted').text(completed);
        $('#statUpcoming').text(upcoming);
        $('#statRoutes').text(routes.size);
    }

    /* ── FullCalendar ─────────────────────────────── */
    const calendarEl = document.getElementById('as-calendar');
    const asCalendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        headerToolbar: false,
        dayHeaderFormat: { weekday: 'short' },
        slotLabelFormat: { hour: 'numeric', omitZeroMinute: true, meridiem: 'uppercase' },
        slotMinTime: '06:00:00',
        slotMaxTime: '21:00:00',
        allDaySlot: false,
        height: 'auto',
        expandRows: true,
        nowIndicator: true,
        events: function(info, successCallback, failureCallback) {
            $.ajax({
                url: schedulesUrl,
                data: {
                    start: info.startStr,
                    end: info.endStr,
                    is_calendar: true
                },
                success: function(res) {
                    const events = res.data.map((s, index) => {
                        let bgColor = '#eff6ff';
                        let borderCol = '#3b82f6';
                        let txColor = '#1d4ed8';

                        if (index % 2 !== 0) {
                            bgColor = '#f0fdf4';
                            borderCol = '#22c55e';
                            txColor = '#15803d';
                        }

                        return {
                            id: s.id,
                            title: s.center_name + ' (' + s.officer + ')',
                            start: s.scheduled_at,
                            end: s.scheduled_end_at || null,
                            extendedProps: { ...s, bgColor, borderCol, txColor },
                            backgroundColor: 'transparent',
                            borderColor: 'transparent'
                        };
                    });
                    successCallback(events);
                },
                error: function() {
                    failureCallback();
                }
            });
        },
        eventContent: function(arg) {
            let timeText = arg.timeText;
            let props = arg.event.extendedProps;

            return {
                html: `
                    <div class="h-100 w-100 rounded-1 text-start" style="border-left: 4px solid ${props.borderCol || '#3b82f6'}; background-color: ${props.bgColor || '#eff6ff'}; color: ${props.txColor || '#1d4ed8'}; padding: 8px 10px; overflow: hidden;"
                         data-bs-toggle="tooltip" data-bs-html="true" title="<strong>Center:</strong> ${props.center_name}<br><strong>Officer:</strong> ${props.officer}<br><strong>Route:</strong> ${props.route_name}">
                        <div class="text-truncate fw-bold mb-1" style="font-size:0.9rem; line-height: 1.2;">${props.center_name}</div>
                        <div class="text-truncate" style="font-size:0.75rem; opacity: 0.85; font-weight: 500;">${props.officer}</div>
                        <div class="d-flex align-items-center mt-2" style="font-size:0.7rem; font-weight:600;">
                            <i class="bi bi-clock-history me-1"></i>${timeText}
                        </div>
                    </div>
                `
            };
        },
        eventDidMount: function(info) {
            const el = info.el.querySelector('[data-bs-toggle="tooltip"]');
            if (el) {
                new bootstrap.Tooltip(el, { trigger: 'hover', placement: 'top', container: 'body' });
            }
        },
        eventClick: function(info) {
            asCalendar.changeView('timeGridDay', info.event.start);
            updateCalendarTitle();
        }
    });

    /* ── View Toggle Logic ─────────────────────────── */
    $('#as-view-table-btn').click(function() {
        $(this).addClass('active');
        $('#as-view-calendar-btn').removeClass('active');
        $('#as-calendar-view-container').hide();
        $('#as-table-view-container').show();
        $('#as-calendar-nav').attr('style', 'display: none !important;');
    });

    $('#as-view-calendar-btn').click(function() {
        $(this).addClass('active');
        $('#as-view-table-btn').removeClass('active');
        $('#as-table-view-container').hide();
        $('#as-calendar-view-container').show();
        $('#as-calendar-nav').attr('style', 'display: flex !important;');
        asCalendar.render();
        updateCalendarTitle();
    });

    function updateCalendarTitle() {
        $('#as-cal-title').text(asCalendar.view.title);
    }

    $('#as-cal-prev').click(function() { asCalendar.prev(); updateCalendarTitle(); });
    $('#as-cal-next').click(function() { asCalendar.next(); updateCalendarTitle(); });
    $('#as-cal-today').click(function() { asCalendar.today(); updateCalendarTitle(); });

    $(document).on('click', '.as-cal-view-btn', function() {
        const view = $(this).data('view');
        asCalendar.changeView(view);
        $('.as-cal-view-btn').removeClass('active');
        $(this).addClass('active');
        updateCalendarTitle();
    });
});
</script>
@endsection
