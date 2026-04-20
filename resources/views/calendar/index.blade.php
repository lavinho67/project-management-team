@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3 fade-in">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-lg overflow-visible bg-transparent">
                <div class="card-header border-0 bg-transparent p-0 mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-xl-6">
                            <div class="d-flex align-items-center">
                                <div class="icon-box-primary me-3">
                                    <i class="fas fa-calendar-alt fa-lg" style="color: var(--accent-primary);"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="mb-0 fw-bold text-truncate">Penjadwalan Tugas</h4>
                                    <p class="text-secondary small mb-0 text-truncate">Kelola dan pantau tenggat waktu tugas Anda secara visual</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6">
                            <div class="d-flex flex-column flex-md-row gap-3 justify-content-xl-end align-items-md-center">
                                <!-- Legend -->
                                <div class="priority-legend d-flex align-items-center gap-3 px-3 py-2 rounded-3">
                                    <span class="legend-item">
                                        <i class="fas fa-circle legend-dot" style="color: #ef4444;"></i> Tinggi
                                    </span>
                                    <span class="legend-item">
                                        <i class="fas fa-circle legend-dot" style="color: #f59e0b;"></i> Sedang
                                    </span>
                                    <span class="legend-item">
                                        <i class="fas fa-circle legend-dot" style="color: #10b981;"></i> Rendah
                                    </span>
                                </div>
                                <!-- Filter -->
                                <div class="flex-grow-1 flex-md-grow-0" style="min-width: 200px;">
                                    <select id="projectFilter" class="form-select border-0 shadow-sm" style="background-color: var(--bg-card) !important; color: var(--text-primary);">
                                        <option value="all">Semua Proyek</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="calendar-container" class="rounded-4 overflow-hidden shadow-sm">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    /* ============ Calendar Page Styles ============ */

    /* Fade-in animation */
    .fade-in {
        animation: calFadeIn 0.5s ease-in-out;
    }
    @keyframes calFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* FullCalendar CSS Variable Overrides */
    :root {
        --fc-border-color: var(--border-dim);
        --fc-daygrid-event-dot-width: 8px;
        --fc-today-bg-color: rgba(56, 189, 248, 0.05);
        --fc-page-bg-color: transparent;
    }

    /* Calendar Container */
    #calendar-container {
        background: var(--bg-card);
        border: 1px solid var(--border-dim);
        height: 75vh;
        min-height: 600px;
    }

    @media (max-width: 991px) {
        #calendar-container {
            height: 600px;
        }
    }

    .fc {
        padding: 1rem;
        font-family: inherit;
    }

    /* Toolbar Title */
    .fc .fc-toolbar-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        text-transform: capitalize;
    }

    /* Toolbar Buttons */
    .fc .fc-button-primary {
        background-color: var(--bg-main);
        border-color: var(--border-bright);
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: capitalize;
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
    }

    .fc .fc-button-primary:hover {
        background-color: var(--border-bright);
        color: var(--text-primary);
    }

    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active {
        background-color: var(--accent-primary);
        color: #000;
        border-color: var(--accent-primary);
    }

    /* Column Headers (SEN, SEL, RAB...) */
    .fc .fc-col-header-cell-cushion {
        padding: 12px 4px;
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Day Numbers */
    .fc .fc-daygrid-day-number {
        padding: 12px;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    /* Today Highlight */
    .fc .fc-day-today .fc-daygrid-day-number {
        color: var(--accent-primary);
        font-weight: bold;
    }

    .fc .fc-daygrid-day.fc-day-today {
        background-color: var(--fc-today-bg-color) !important;
    }

    /* Non-current month dates — visible but subtly different */
    .fc .fc-daygrid-day.fc-day-other {
        background-color: rgba(255, 255, 255, 0.015);
    }

    .fc .fc-daygrid-day.fc-day-other .fc-daygrid-day-number {
        opacity: 0.5;
        color: var(--text-secondary);
    }

    .fc-event {
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        margin: 2px 4px !important;
        border: none !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        cursor: pointer !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        color: #ffffff !important;
    }

    .fc-event:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
    }

    /* "More" Link */
    .fc-daygrid-day-bottom {
        padding: 2px 4px 6px 4px !important; /* Added more bottom padding to lift it up */
    }
    .fc-daygrid-more-link {
        color: var(--accent-primary) !important;
        font-size: 0.7rem !important; /* Slightly smaller */
        font-weight: 700 !important;
        background: rgba(56, 189, 248, 0.15);
        padding: 2px 8px; /* More horizontal padding, less vertical */
        border-radius: 20px; /* Pill shape */
        display: inline-block !important; /* Changed to inline-block for better centering */
        width: auto !important; /* Auto width */
        margin: 0 auto !important;
        position: relative;
        z-index: 4;
        box-sizing: border-box;
        transition: all 0.2s ease;
    }
    .fc .fc-daygrid-day-bottom {
        text-align: center; /* Center the inline-block link */
    }
    .fc-daygrid-more-link:hover {
        background: rgba(56, 189, 248, 0.25);
        color: var(--accent-primary) !important;
        transform: scale(1.05);
        text-decoration: none !important;
    }

    /* Ensure day cells contain their content */
    .fc-daygrid-day-frame {
        overflow: hidden !important;
        display: flex;
        flex-direction: column;
    }

    .fc-daygrid-day-events {
        flex-grow: 1;
    }

    /* FullCalendar Default Popover (when clicking "+X more") */
    .fc-popover {
        background-color: var(--bg-card) !important;
        border: 1px solid var(--border-bright) !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5) !important;
        z-index: 1040 !important; /* Keep below bootstrap popover which is 1060 */
        overflow: hidden;
    }
    .fc-popover-header {
        background-color: rgba(255, 255, 255, 0.05) !important;
        padding: 10px 14px !important;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary) !important;
    }
    .fc-popover-title {
        color: var(--text-primary) !important;
    }
    .fc-popover-close {
        color: var(--text-secondary) !important;
        opacity: 1 !important;
        background: transparent !important;
        border-radius: 4px;
        transition: all 0.2s;
    }
    .fc-popover-close:hover {
        color: var(--text-primary) !important;
        background: rgba(255, 255, 255, 0.1) !important;
    }
    .fc-popover-body {
        padding: 8px !important;
        background-color: var(--bg-card) !important;
    }

    /* ============ Header Elements ============ */

    .icon-box-primary {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(56, 189, 248, 0.1);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 12px;
        flex-shrink: 0;
    }

    /* Priority Legend */
    .priority-legend {
        background: var(--bg-main);
        border: 1px solid var(--border-dim);
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        white-space: nowrap;
    }

    .legend-dot {
        font-size: 0.5rem;
    }

    /* ============ Popover Styling ============ */

    .popover {
        background-color: var(--bg-card) !important;
        border: 1px solid var(--border-bright) !important;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3) !important;
        border-radius: 12px !important;
        z-index: 1060;
        max-width: 280px;
    }

    .popover-header {
        background-color: rgba(255, 255, 255, 0.03) !important;
        border-bottom: 1px solid var(--border-dim) !important;
        color: var(--text-primary) !important;
        font-weight: 700 !important;
        padding: 12px 16px !important;
        border-radius: 12px 12px 0 0 !important;
    }

    .popover-body {
        color: var(--text-secondary) !important;
        padding: 16px !important;
    }

    .popover-arrow::after {
        border-color: var(--bg-card) !important;
    }

    /* Popover internal badge fix — override custom.css transparent bg */
    .popover .status-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 100px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .popover .status-badge.status-completed { background: rgba(74,222,128,0.15); color: #4ade80; }
    .popover .status-badge.status-progress  { background: rgba(56,189,248,0.15); color: #38bdf8; }
    .popover .status-badge.status-review    { background: rgba(139,92,246,0.15); color: #a78bfa; }
    .popover .status-badge.status-pending   { background: rgba(148,163,184,0.15); color: #94a3b8; }

    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* ============ Responsive ============ */

    @media (max-width: 768px) {
        .fc .fc-toolbar {
            flex-direction: column;
            gap: 1rem;
        }
        #calendar-container {
            height: auto;
            min-height: 400px;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var projectFilter = document.getElementById('projectFilter');
        var activePopovers = []; // Track all active popovers

        // Helper: dispose all active popovers
        function disposeAllPopovers() {
            activePopovers.forEach(function(popover) {
                try { popover.dispose(); } catch(e) {}
            });
            activePopovers = [];
            // Also clean any orphaned popover DOM nodes
            document.querySelectorAll('.popover').forEach(function(el) { el.remove(); });
        }

        // Helper: get status badge class
        function getStatusClass(status) {
            status = (status || '').toLowerCase();
            if (status === 'completed') return 'status-completed';
            if (status === 'progress')  return 'status-progress';
            if (status === 'review')    return 'status-review';
            return 'status-pending';
        }

        // Helper: get priority text color
        function getPriorityColor(priority) {
            priority = (priority || '').toLowerCase();
            if (priority === 'high') return '#ef4444';
            if (priority === 'medium') return '#f59e0b';
            return '#10b981';
        }

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            firstDay: 1,
            fixedWeekCount: false,
            showNonCurrentDates: true,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,dayGridWeek,listWeek'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu',
                list: 'Daftar'
            },
            dayMaxEvents: 3,
            eventOrder: 'sortOrder,title',
            moreLinkContent: function(args) {
                return '+' + args.num + ' lainnya';
            },
            eventContent: function(arg) {
                let html = '<div class="fc-event-title-container" style="display:flex; align-items:center; width:100%; overflow:hidden;">';
                if (arg.event.extendedProps.is_due_today) {
                    html += '<i class="fas fa-clock me-1 text-warning" title="Due Today" style="font-size:0.75rem;"></i>';
                } else if (arg.event.extendedProps.is_due_tomorrow) {
                    html += '<i class="fas fa-calendar-day me-1 text-info" title="Due Tomorrow" style="font-size:0.75rem;"></i>';
                }
                html += '<span class="fc-event-title text-truncate" style="flex-grow:1;">' + arg.event.title + '</span></div>';
                return { html: html };
            },
            events: function(fetchInfo, successCallback, failureCallback) {
                var projectId = projectFilter.value;
                var url = '{{ route("calendar.events") }}?project_id=' + projectId;

                fetch(url)
                    .then(function(response) { return response.json(); })
                    .then(function(data) { successCallback(data); })
                    .catch(function(error) { failureCallback(error); });
            },
            eventClick: function(info) {
                info.jsEvent.preventDefault();
                if (info.event.url) {
                    disposeAllPopovers();
                    window.location.href = info.event.url;
                }
            },
            eventDidMount: function(info) {
                var props = info.event.extendedProps;
                var content = '<div style="min-width: 200px; font-size: 0.85rem;">' +
                    '<div class="mb-1 d-flex align-items-baseline">' +
                        '<strong style="color: var(--text-secondary); font-size: 0.75rem; width: 80px; flex-shrink: 0;">PROYEK</strong>' +
                        '<span style="color: var(--text-secondary); margin-right: 8px;">:</span>' +
                        '<span style="color: var(--text-primary); font-weight: 600;">' + (props.project || '-') + '</span>' +
                    '</div>' +
                    '<div class="mb-1 d-flex align-items-baseline">' +
                        '<strong style="color: var(--text-secondary); font-size: 0.75rem; width: 80px; flex-shrink: 0;">STATUS</strong>' +
                        '<span style="color: var(--text-secondary); margin-right: 8px;">:</span>' +
                        '<span class="status-badge ' + getStatusClass(props.status) + '" style="font-size: 0.65rem; padding: 2px 6px;">' + (props.status || '-') + '</span>' +
                        (props.is_overdue ? '<span class="status-badge ms-1" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; font-size: 0.65rem; padding: 2px 6px;"><i class="fas fa-exclamation-circle me-1"></i>OVERDUE</span>' : '') +
                    '</div>' +
                    '<div class="mb-1 d-flex align-items-baseline">' +
                        '<strong style="color: var(--text-secondary); font-size: 0.75rem; width: 80px; flex-shrink: 0;">PRIORITAS</strong>' +
                        '<span style="color: var(--text-secondary); margin-right: 8px;">:</span>' +
                        '<span class="badge ' + (props.priority && props.priority.toLowerCase() === 'high' ? 'bg-danger' : (props.priority && props.priority.toLowerCase() === 'medium' ? 'bg-warning text-dark' : 'bg-success')) + '" style="font-size: 0.65rem; padding: 3px 6px;">' + (props.priority ? props.priority.toUpperCase() : '-') + '</span>' +
                    '</div>' +
                    (props.is_manager ? (
                        '<div class="mb-1 d-flex align-items-baseline">' +
                            '<strong style="color: var(--text-secondary); font-size: 0.75rem; width: 80px; flex-shrink: 0;">TUGAS KE</strong>' +
                            '<span style="color: var(--text-secondary); margin-right: 8px;">:</span>' +
                            '<span style="color: var(--text-primary);">' + (props.assigned_to || '-') + '</span>' +
                        '</div>'
                    ) : '') +
                    (props.description ? (
                        '<div class="mt-2 pt-2" style="border-top: 1px dashed var(--border-dim);">' +
                            '<strong style="color: var(--text-secondary); font-size: 0.75rem; display: block; margin-bottom: 4px;">DESKRIPSI:</strong>' +
                            '<p class="small mb-0 text-truncate-2" style="color: var(--text-secondary); line-height: 1.4;">' + props.description + '</p>' +
                        '</div>'
                    ) : '') +
                '</div>';

                var popover = new bootstrap.Popover(info.el, {
                    title: info.event.title,
                    content: content,
                    html: true,
                    trigger: 'hover',
                    placement: 'top',
                    container: 'body',
                    delay: { "show": 300, "hide": 150 }
                });
                activePopovers.push(popover);
            },
            eventWillUnmount: function(info) {
                // Dispose popover when event element is removed from DOM
                var popoverInstance = bootstrap.Popover.getInstance(info.el);
                if (popoverInstance) {
                    popoverInstance.dispose();
                    // Remove from tracking array
                    var idx = activePopovers.indexOf(popoverInstance);
                    if (idx > -1) activePopovers.splice(idx, 1);
                }
            },
            // Dispose popovers before re-render on navigation
            datesSet: function() {
                disposeAllPopovers();
            },
            height: '100%',
            dayMaxEvents: true,
            displayEventTime: false,
            themeSystem: 'standard'
        });

        calendar.render();

        // Filter change — dispose popovers first, then refetch
        projectFilter.addEventListener('change', function() {
            disposeAllPopovers();
            calendar.refetchEvents();
        });
    });
</script>
@endpush