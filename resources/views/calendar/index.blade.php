@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto mb-10">
        <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#E8E4DC] pb-6 mb-6">
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm flex items-center justify-center mr-4">
                        <i class="fas fa-calendar-alt text-[#1a1a18] text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-serif font-bold text-[#1a1a18] mb-1">Penjadwalan Tugas</h4>
                        <p class="text-[#6b6860] text-sm">Kelola dan pantau tenggat waktu tugas secara visual</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    <!-- Legend -->
                    <!-- <div class="flex items-center gap-4 bg-[#FAFAF8] border border-[#E8E4DC] px-4 py-2 rounded-sm text-xs font-semibold text-[#6b6860]">
                        <span class="flex items-center gap-2"><i class="fas fa-circle text-[#ef4444] text-[8px]"></i> Tinggi</span>
                        <span class="flex items-center gap-2"><i class="fas fa-circle text-[#f59e0b] text-[8px]"></i> Sedang</span>
                        <span class="flex items-center gap-2"><i class="fas fa-circle text-[#10b981] text-[8px]"></i> Rendah</span>
                    </div> -->
                    <!-- Filter -->
                    <select id="projectFilter"
                        class="bg-white border border-[#E8E4DC] text-[#1a1a18] text-sm rounded-sm px-4 py-2 focus:ring-0 focus:border-[#1a1a18] transition min-w-[200px]">
                        <option value="all">Semua Proyek</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="calendar-container" class="rounded-sm overflow-hidden border border-[#E8E4DC] bg-[#FAFAF8]">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <style>
        /* ============ Calendar Page Styles (Editorial Update) ============ */
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        /* FullCalendar CSS Variable Overrides */
        :root {
            --fc-border-color: #E8E4DC;
            --fc-daygrid-event-dot-width: 6px;
            --fc-today-bg-color: #FAFAF8;
            --fc-page-bg-color: transparent;
        }

        #calendar-container {
            border-radius: 2px;
            height: 65vh;
            min-height: 500px;
        }

        @media (max-width: 991px) {
            #calendar-container {
                height: 500px;
            }
        }

        .fc {
            padding: 1rem;
            font-family: 'Inter', sans-serif;
        }

        /* Toolbar Title */
        .fc .fc-toolbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a18;
        }

        /* Toolbar Buttons */
        .fc .fc-button-primary {
            background-color: #ffffff;
            border: 1px solid #E8E4DC;
            color: #6b6860;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.65rem;
            padding: 0.4rem 0.8rem;
            border-radius: 2px;
            transition: all 0.2s ease;
            box-shadow: none !important;
        }

        .fc .fc-button-primary:hover {
            background-color: #FAFAF8;
            color: #1a1a18;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
            background-color: #1a1a18;
            color: #ffffff;
            border-color: #1a1a18;
        }

        /* Column Headers (SEN, SEL, RAB...) */
        .fc .fc-col-header-cell-cushion {
            padding: 12px 4px;
            color: #6b6860;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Day Numbers */
        .fc .fc-daygrid-day-number {
            padding: 8px 12px;
            color: #6b6860;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Today Highlight */
        .fc .fc-day-today .fc-daygrid-day-number {
            color: #1a1a18;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-thickness: 2px;
            text-decoration-color: #1a1a18;
        }

        .fc .fc-daygrid-day.fc-day-today {
            background-color: var(--fc-today-bg-color) !important;
        }

        /* Events Styling (Editorial Pill Update) */
        .fc-event {
            background-color: #ffffff !important;
            border: 1px solid #E8E4DC !important;
            border-radius: 2px !important;
            padding: 3px 6px !important;
            margin: 2px 4px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02) !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            overflow: hidden;
        }

        .fc-event:hover {
            border-color: #1a1a18 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05) !important;
        }

        /* Completed Event Styling */
        .fc-event.event-completed {
            background-color: #FAFAF8 !important;
            border: 1px dashed #E8E4DC !important;
            opacity: 0.65 !important;
            box-shadow: none !important;
        }

        .fc-event.event-completed:hover {
            opacity: 0.9 !important;
            border-style: solid !important;
            border-color: #c8c4b8 !important;
        }

        /* Overdue Event Styling */
        .fc-event.event-overdue {
            background-color: #fef2f2 !important;
            /* red-50 */
            border: 1px solid #fca5a5 !important;
            /* red-300 */
        }

        .fc-event.event-overdue:hover {
            border-color: #ef4444 !important;
            /* red-500 */
        }

        /* Event Content Container inside defined by JS */
        .fc-event-title-container {
            display: flex;
            align-items: center;
        }

        /* "More" Link */
        .fc-daygrid-more-link {
            color: #6b6860 !important;
            font-size: 0.65rem !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: transparent !important;
            padding: 2px 4px !important;
            border-radius: 2px;
            transition: all 0.2s ease;
        }

        .fc-daygrid-more-link:hover {
            color: #1a1a18 !important;
            background: #FAFAF8 !important;
            text-decoration: none !important;
        }

        /* FullCalendar Default Popover (when clicking "+X more") */
        .fc-popover {
            background-color: #ffffff !important;
            border: 1px solid #E8E4DC !important;
            border-radius: 2px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            z-index: 1040 !important;
            font-family: 'Inter', sans-serif !important;
        }

        .fc-popover-header {
            background-color: #FAFAF8 !important;
            padding: 8px 12px !important;
            border-bottom: 1px solid #E8E4DC !important;
        }

        .fc-popover-title {
            font-family: 'Playfair Display', serif !important;
            font-size: 0.9rem !important;
            font-weight: 700 !important;
            color: #1a1a18 !important;
            letter-spacing: -0.02em;
        }

        .fc-popover-close {
            color: #6b6860 !important;
            opacity: 1 !important;
            background: transparent !important;
            transition: all 0.2s;
        }

        .fc-popover-close:hover {
            color: #1a1a18 !important;
        }

        .fc-popover-body {
            padding: 8px !important;
            background-color: #ffffff !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .fc .fc-toolbar {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var projectFilter = document.getElementById('projectFilter');

            // Custom Tooltip Element
            var tooltipEl = document.createElement('div');
            tooltipEl.className = 'fixed z-[9999] bg-white border border-[#E8E4DC] p-4 rounded-sm shadow-xl text-xs max-w-xs transition-opacity duration-200 pointer-events-none opacity-0 hidden';
            document.body.appendChild(tooltipEl);

            // Helper: get status badge class
            function getStatusStyling(status) {
                status = (status || '').toLowerCase();
                if (status === 'completed') return 'bg-[#FAFAF8] border border-[#a3b89e] text-[#81967c]';
                if (status === 'progress') return 'bg-[#FAFAF8] border border-[#91b3c9] text-[#7093a8]';
                if (status === 'review') return 'bg-[#FAFAF8] border border-[#b39ebd] text-[#90799c]';
                return 'bg-[#FAFAF8] border border-[#c8c4b8] text-[#9a957e]';
            }

            // Helper: get priority bg class
            function getPriorityBadge(priority) {
                priority = (priority || '').toLowerCase();
                if (priority === 'high') return 'bg-[#c78b8b] text-white';
                if (priority === 'medium') return 'bg-[#d6ceb5] text-[#1a1a18]';
                return 'bg-[#a3b89e] text-white';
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
                moreLinkContent: function (args) {
                    return '+' + args.num + ' lainnya';
                },
                moreLinkClick: function(arg) {
                    setTimeout(function() {
                        var popover = document.querySelector('.fc-popover');
                        var container = document.getElementById('calendar-container');
                        if (popover && container) {
                            var popRect = popover.getBoundingClientRect();
                            var conRect = container.getBoundingClientRect();
                            
                            // Jika popover terpotong di bagian bawah calendar-container
                            if (popRect.bottom > conRect.bottom) {
                                // Hitung seberapa banyak overflow ke bawah, lalu geser ke atas
                                var overflowAmount = popRect.bottom - conRect.bottom;
                                popover.style.transform = 'translateY(-' + (overflowAmount + 20) + 'px)';
                            }
                            
                            // Pastikan jika task banyak banget, ada scroller didalam popovernya (task slider)
                            var body = popover.querySelector('.fc-popover-body');
                            if (body) {
                                body.style.maxHeight = '220px';
                                body.style.overflowY = 'auto';
                            }
                        }
                    }, 10);
                    return 'popover';
                },
                eventClassNames: function (arg) {
                    var status = arg.event.extendedProps.status?.toLowerCase() || '';
                    var isOverdue = arg.event.extendedProps.is_overdue || false;

                    var classes = [];
                    if (status === 'completed') {
                        classes.push('event-completed');
                    } else if (isOverdue) {
                        classes.push('event-overdue');
                    }
                    return classes;
                },
                eventContent: function (arg) {
                    var priority = arg.event.extendedProps.priority?.toLowerCase() || 'low';
                    var status = arg.event.extendedProps.status?.toLowerCase() || '';
                    var isCompleted = status === 'completed';

                    var colorDot = '#a3b89e'; // low
                    if (priority === 'high') colorDot = '#c78b8b';
                    else if (priority === 'medium') colorDot = '#d6ceb5';

                    let html = '<div class="fc-event-title-container" style="display:flex; align-items:center; width:100%; overflow:hidden;">';

                    if (isCompleted) {
                        html += '<i class="fas fa-check text-[#c8c4b8] mr-1.5 flex-shrink-0" style="font-size: 8px;"></i>';
                    } else {
                        // Add tiny colored dot for priority indicator
                        html += '<div style="width: 6px; height: 6px; border-radius: 50%; background-color: ' + colorDot + '; margin-right: 6px; flex-shrink: 0;"></div>';
                    }

                    if (arg.event.extendedProps.is_due_today) {
                        html += '<i class="fas fa-clock mr-1 text-[#6b6860] title="Due Today" style="font-size:0.65rem;"></i>';
                    } else if (arg.event.extendedProps.is_due_tomorrow) {
                        html += '<i class="fas fa-calendar-day mr-1 text-[#6b6860]" title="Due Tomorrow" style="font-size:0.65rem;"></i>';
                    }

                    var isOverdue = arg.event.extendedProps.is_overdue && status !== 'completed';

                    var textStyle = isCompleted ? 'text-decoration: line-through; color: #9a957e;' :
                        (isOverdue ? 'color: #dc2626; font-weight: 600;' : 'color: #1a1a18;');
                    html += '<span class="fc-event-title truncate" style="flex-grow:1; ' + textStyle + '">' + arg.event.title + '</span></div>';
                    return { html: html };
                },
                events: function (fetchInfo, successCallback, failureCallback) {
                    var projectId = projectFilter.value;
                    var url = '{{ route("calendar.events") }}?project_id=' + projectId;

                    fetch(url)
                        .then(function (response) { return response.json(); })
                        .then(function (data) { successCallback(data); })
                        .catch(function (error) { failureCallback(error); });
                },
                eventClick: function (info) {
                    info.jsEvent.preventDefault();
                    if (info.event.url) {
                        tooltipEl.classList.add('hidden');
                        window.location.href = info.event.url;
                    }
                },
                eventDidMount: function (info) {
                    var props = info.event.extendedProps;

                    var content = '<div class="min-w-[200px]">' +
                        '<div class="mb-3 border-b border-[#E8E4DC] pb-2">' +
                        '<h5 class="text-sm font-bold text-[#1a1a18] font-serif">' + info.event.title + '</h5>' +
                        '</div>' +
                        '<div class="mb-2 flex items-center">' +
                        '<strong class="text-[9px] uppercase tracking-widest text-[#9a957e] w-[80px] shrink-0">PROYEK</strong>' +
                        '<span class="text-[#6b6860] mx-2">:</span>' +
                        '<span class="text-[#1a1a18] font-medium">' + (props.project || '-') + '</span>' +
                        '</div>' +
                        '<div class="mb-2 flex items-center">' +
                        '<strong class="text-[9px] uppercase tracking-widest text-[#9a957e] w-[80px] shrink-0">STATUS</strong>' +
                        '<span class="text-[#6b6860] mx-2">:</span>' +
                        '<span class="text-[9px] font-bold uppercase tracking-widest rounded-sm px-2 py-0.5 ' + getStatusStyling(props.status) + '">' + (props.status || '-') + '</span>' +
                        (props.is_overdue ? '<span class="ml-2 text-[9px] font-bold uppercase tracking-widest bg-red-50 text-red-600 border border-red-200 px-2 py-0.5 rounded-sm"><i class="fas fa-exclamation-circle mr-1"></i>OVERDUE</span>' : '') +
                        '</div>' +
                        '<div class="mb-2 flex items-center">' +
                        '<strong class="text-[9px] uppercase tracking-widest text-[#9a957e] w-[80px] shrink-0">PRIORITAS</strong>' +
                        '<span class="text-[#6b6860] mx-2">:</span>' +
                        '<span class="text-[9px] font-bold uppercase tracking-widest rounded-sm px-2 py-0.5 ' + getPriorityBadge(props.priority) + '">' + (props.priority ? props.priority : '-') + '</span>' +
                        '</div>' +
                        (props.is_manager ? (
                            '<div class="mb-2 flex items-center">' +
                            '<strong class="text-[9px] uppercase tracking-widest text-[#9a957e] w-[80px] shrink-0">TUGAS KE</strong>' +
                            '<span class="text-[#6b6860] mx-2">:</span>' +
                            '<span class="text-[#1a1a18]">' + (props.assigned_to || '-') + '</span>' +
                            '</div>'
                        ) : '') +
                        (props.description ? (
                            '<div class="mt-3 pt-3 border-t border-[#E8E4DC]">' +
                            '<strong class="text-[9px] uppercase tracking-widest text-[#9a957e] block mb-1">DESKRIPSI:</strong>' +
                            '<p class="text-[11px] text-[#6b6860] line-clamp-2">' + props.description + '</p>' +
                            '</div>'
                        ) : '') +
                        '</div>';

                    info.el.addEventListener('mouseenter', function (e) {
                        tooltipEl.innerHTML = content;
                        tooltipEl.classList.remove('hidden');

                        var rect = info.el.getBoundingClientRect();
                        // Position tooltip above the event
                        var topPos = rect.top - tooltipEl.offsetHeight - 10;
                        if (topPos < 0) topPos = rect.bottom + 10; // flip to bottom if offscreen

                        var leftPos = rect.left + (rect.width / 2) - (tooltipEl.offsetWidth / 2);
                        // Ensure it doesnt fall off left or right edge
                        if (leftPos < 10) leftPos = 10;
                        if (leftPos + tooltipEl.offsetWidth > window.innerWidth - 10) leftPos = window.innerWidth - tooltipEl.offsetWidth - 10;

                        tooltipEl.style.top = topPos + 'px';
                        tooltipEl.style.left = leftPos + 'px';

                        requestAnimationFrame(function () {
                            tooltipEl.style.opacity = '1';
                        });
                    });

                    info.el.addEventListener('mouseleave', function () {
                        tooltipEl.style.opacity = '0';
                        setTimeout(function () {
                            if (tooltipEl.style.opacity === '0') {
                                tooltipEl.classList.add('hidden');
                            }
                        }, 200);
                    });
                },
                height: '100%',
                dayMaxEvents: true,
                dayMaxEvents: true,
                displayEventTime: false,
                themeSystem: 'standard'
            });

            calendar.render();

            projectFilter.addEventListener('change', function () {
                tooltipEl.classList.add('hidden');
                calendar.refetchEvents();
            });
        });
    </script>
@endpush