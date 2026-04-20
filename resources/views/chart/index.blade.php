@extends('layouts.app')
@section('content')

{{-- ══════════════════════════════════════════════════════════ --}}
            {{-- ANALYTICS CHART SECTION --}}
            {{-- ══════════════════════════════════════════════════════════ --}}
            <div class="card mt-4 shadow-sm border-0" style="background-color: transparent;">
                {{-- Card Header --}}
                <div class="card-header py-3" style="background-color: var(--bg-card); border-bottom: 1px solid var(--border-dim) !important; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; border: 1px solid var(--border-dim);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0 fw-bold" style="color: var(--text-primary);">
                            <i class="fas fa-chart-bar me-2" style="color: var(--accent-primary);"></i>Chart
                        </h5>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <span id="activeTasksBadge" class="badge bg-primary-soft text-primary px-2 py-1 shadow-sm d-flex align-items-center" style="display: none !important; font-size: 0.75rem; border: 1px solid rgba(56, 189, 248, 0.3);">
                                <i class="fas fa-info-circle me-1"></i>Active Tasks Only
                            </span>
                            <select id="projectFilter" class="form-select form-select-sm" style="width: auto; font-size: 0.8rem; padding: 0.35rem 2rem 0.35rem 0.75rem;">
                                <!-- Diisi secara async -->
                            </select>
                            <select id="chartType" class="form-select form-select-sm" style="width: auto; font-size: 0.8rem; padding: 0.35rem 2rem 0.35rem 0.75rem;">
                                <option value="status">Task Status</option>
                                <option value="priority">Task Priority</option>
                                <option value="trend">Completion Trend</option>
                            </select>
                            <select id="priorityGroupBy" class="form-select form-select-sm" style="width: auto; font-size: 0.8rem; padding: 0.35rem 2rem 0.35rem 0.75rem; display: none;">
                                <option value="project">By Project</option>
                                <option value="member">By Member</option>
                            </select>
                        </div>
                    </div>
                </div>
                {{-- Card Body (Chart Canvas) --}}
                <div class="card-body p-3" style="background-color: var(--bg-card); border: 1px solid var(--border-dim); border-top: none; border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem; position: relative; height: 380px;">
                    <div id="chartLoading" style="display:none; position:absolute; inset:0; z-index:5; display:flex; align-items:center; justify-content:center; background: rgba(15,23,42,0.6); border-radius: 0 0 0.5rem 0.5rem;">
                        <div class="spinner-border text-info" role="status" style="width: 2rem; height: 2rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <canvas id="dashboardChart"></canvas>
                </div>
            </div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chart;

    // ── Dark theme defaults for Chart.js ──────────────────────
    const CHART_COLORS = {
        grid:      'rgba(255,255,255,0.06)',
        tick:      '#94a3b8',
        title:     '#94a3b8',
        legendTxt: '#f8fafc',
        tooltipBg: '#1e293b',
        tooltipBorder: '#334155',
        tooltipTitle: '#38bdf8',
        tooltipBody: '#f8fafc',
    };

    const STATUS_PALETTE = {
        pending:   { bg: 'rgba(251,191,36,0.75)', border: '#fbbf24' },
        progress:  { bg: 'rgba(56,189,248,0.75)',  border: '#38bdf8' },
        review:    { bg: 'rgba(139,92,246,0.75)',   border: '#8b5cf6' },
        'awaiting approval': { bg: 'rgba(139,92,246,0.75)', border: '#8b5cf6' },
        'in progress': { bg: 'rgba(56,189,248,0.75)', border: '#38bdf8' },
        completed: { bg: 'rgba(74,222,128,0.75)',   border: '#4ade80' },
    };

    const PRIORITY_PALETTE = {
        high:   { bg: 'rgba(248,113,113,0.75)', border: '#f87171' },
        medium: { bg: 'rgba(251,191,36,0.75)',   border: '#fbbf24' },
        low:    { bg: 'rgba(74,222,128,0.75)',    border: '#4ade80' },
    };

    // ── Shared axis & plugin config builders ──────────────────
    function darkScales(xLabel, yLabel) {
        return {
            x: {
                grid:  { color: CHART_COLORS.grid, drawBorder: false },
                ticks: { color: CHART_COLORS.tick, font: { size: 11 } },
                title: { display: !!xLabel, text: xLabel || '', color: CHART_COLORS.title, font: { size: 12, weight: '600' } },
            },
            y: {
                beginAtZero: true,
                grid:  { color: CHART_COLORS.grid, drawBorder: false },
                ticks: {
                    color: CHART_COLORS.tick,
                    font: { size: 11 },
                    precision: 0,               // integer only
                    stepSize: 1,
                },
                title: { display: !!yLabel, text: yLabel || '', color: CHART_COLORS.title, font: { size: 12, weight: '600' } },
            },
        };
    }

    function darkTooltip(customCb) {
        return {
            backgroundColor: CHART_COLORS.tooltipBg,
            borderColor:     CHART_COLORS.tooltipBorder,
            borderWidth:     1,
            titleColor:      CHART_COLORS.tooltipTitle,
            bodyColor:       CHART_COLORS.tooltipBody,
            titleFont:       { size: 13, weight: '700' },
            bodyFont:        { size: 12 },
            padding:         12,
            cornerRadius:    8,
            displayColors:   true,
            boxPadding:      4,
            callbacks:       customCb,
        };
    }

    function darkLegend(show, pos) {
        return {
            display:  show,
            position: pos || 'top',
            labels: {
                color: CHART_COLORS.legendTxt,
                padding: 16,
                usePointStyle: true,
                pointStyle: 'rectRounded',
                font: { size: 12 },
            },
        };
    }

    // ── Loading helpers ───────────────────────────────────────
    function showLoading() { document.getElementById('chartLoading').style.display = 'flex'; }
    function hideLoading() { document.getElementById('chartLoading').style.display = 'none'; }

    // ── Load projects dropdown ────────────────────────────────
    function loadProjects() {
        fetch('{{ route("chart.projects") }}')
            .then(r => r.json())
            .then(projects => {
                const sel = document.getElementById('projectFilter');
                sel.innerHTML = '';
                if (!projects.length) {
                    sel.innerHTML = '<option value="">Belum ada project</option>';
                } else {
                    projects.forEach(p => {
                        sel.innerHTML += `<option value="${p.id}">${p.nama}</option>`;
                    });
                }
                loadChart();
            });
    }

    // ── Main chart renderer ──────────────────────────────────
    function loadChart() {
        const chartType      = document.getElementById('chartType').value;
        const priorityGroup  = document.getElementById('priorityGroupBy').value;
        const projectId      = document.getElementById('projectFilter').value;

        let url = '';
        if (chartType === 'status') {
            url = '{{ route("chart.task-status") }}?project_id=' + projectId;
        } else if (chartType === 'trend') {
            url = '{{ route("chart.completion-trend") }}?project_id=' + projectId;
        } else {
            url = '{{ route("chart.task-priority") }}?group_by=' + priorityGroup + '&project_id=' + projectId;
        }

        showLoading();
        fetch(url)
            .then(r => r.json())
            .then(data => {
                if (chart) chart.destroy();
                
                // Show/hide priorityGroupBy depending on user role (isManager) from backend response
                if (chartType === 'priority' && data.isManager) {
                    document.getElementById('priorityGroupBy').style.display = 'inline-block';
                } else if (chartType === 'priority' && !data.isManager) {
                    // Force group_by member and hide filter when user is just a member testing their own tasks
                    document.getElementById('priorityGroupBy').style.display = 'none';
                    if(priorityGroup !== 'member') {
                        document.getElementById('priorityGroupBy').value = 'member';
                        loadChart();
                        return; // Halt and reload chart with correct param
                    }
                } else {
                    document.getElementById('priorityGroupBy').style.display = 'none';
                }

                const ctx = document.getElementById('dashboardChart').getContext('2d');

                // Tooltip callback builder
                function tooltipLabel(context) {
                    const idx = context.dataIndex;
                    const dsIdx = context.datasetIndex;
                    let taskList = [];

                    if (chartType === 'status' || chartType === 'trend') {
                        taskList = data.taskDetails ? data.taskDetails[idx] : [];
                    } else {
                        if (dsIdx === 0) taskList = data.highDetails ? data.highDetails[idx] : [];
                        else if (dsIdx === 1) taskList = data.mediumDetails ? data.mediumDetails[idx] : [];
                        else if (dsIdx === 2) taskList = data.lowDetails ? data.lowDetails[idx] : [];
                    }

                    let lines = [context.dataset.label + ': ' + context.formattedValue];
                    if (taskList && taskList.length) {
                        lines.push('');
                        lines.push('📋 Daftar Tugas:');
                        lines = lines.concat(taskList);
                    }
                    return lines;
                }

                const tooltipCb = { label: tooltipLabel };

                // ────── STATUS ──────
                if (chartType === 'status') {
                    const bgColors = data.labels.map(l => (STATUS_PALETTE[l.toLowerCase()] || {}).bg || 'rgba(148,163,184,0.5)');
                    const bdColors = data.labels.map(l => (STATUS_PALETTE[l.toLowerCase()] || {}).border || '#94a3b8');

                    chart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Jumlah Task',
                                data: data.data,
                                backgroundColor: bgColors,
                                borderColor: bdColors,
                                borderWidth: 1.5,
                                borderRadius: 6,
                                borderSkipped: false,
                                maxBarThickness: 60,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 600, easing: 'easeOutQuart' },
                            scales: darkScales('Status', 'Jumlah Task'),
                            plugins: {
                                legend: darkLegend(false),
                                tooltip: darkTooltip(tooltipCb),
                            },
                        },
                    });

                // ────── TREND ──────
                } else if (chartType === 'trend') {
                    chart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Task Selesai',
                                data: data.data,
                                backgroundColor: 'rgba(74,222,128,0.6)',
                                borderColor: '#4ade80',
                                borderWidth: 1.5,
                                borderRadius: 4,
                                borderSkipped: false,
                                maxBarThickness: 36,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 600, easing: 'easeOutQuart' },
                            scales: darkScales('Tanggal', 'Jumlah Task'),
                            plugins: {
                                legend: darkLegend(false),
                                tooltip: darkTooltip(tooltipCb),
                            },
                        },
                    });

                // ────── PRIORITY ──────
                } else {
                    chart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [
                                {
                                    label: 'High',
                                    data: data.high,
                                    backgroundColor: PRIORITY_PALETTE.high.bg,
                                    borderColor: PRIORITY_PALETTE.high.border,
                                    borderWidth: 1.5,
                                    borderRadius: 4,
                                    borderSkipped: false,
                                    maxBarThickness: 40,
                                },
                                {
                                    label: 'Medium',
                                    data: data.medium,
                                    backgroundColor: PRIORITY_PALETTE.medium.bg,
                                    borderColor: PRIORITY_PALETTE.medium.border,
                                    borderWidth: 1.5,
                                    borderRadius: 4,
                                    borderSkipped: false,
                                    maxBarThickness: 40,
                                },
                                {
                                    label: 'Low',
                                    data: data.low,
                                    backgroundColor: PRIORITY_PALETTE.low.bg,
                                    borderColor: PRIORITY_PALETTE.low.border,
                                    borderWidth: 1.5,
                                    borderRadius: 4,
                                    borderSkipped: false,
                                    maxBarThickness: 40,
                                },
                            ],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 600, easing: 'easeOutQuart' },
                            scales: darkScales(data.type === 'project' ? 'Project' : 'Member', 'Jumlah Task'),
                            plugins: {
                                legend: darkLegend(true, 'top'),
                                tooltip: darkTooltip(tooltipCb),
                            },
                        },
                    });
                }
            })
            .finally(() => hideLoading());
    }

    // ── Event listeners ──────────────────────────────────────
    document.getElementById('chartType').addEventListener('change', function() {
        if(this.value !== 'priority') {
            document.getElementById('priorityGroupBy').style.display = 'none';
        }
        document.getElementById('activeTasksBadge').style.setProperty('display', this.value === 'priority' ? 'flex' : 'none', 'important');
        loadChart();
    });

    document.getElementById('priorityGroupBy').addEventListener('change', function() {
        if (document.getElementById('chartType').value === 'priority') loadChart();
    });

    document.getElementById('projectFilter').addEventListener('change', function() {
        loadChart();
    });

    // ── Init ─────────────────────────────────────────────────
    loadProjects();

    if (window.Echo) {
        window.Echo.private('user.{{ Auth::id() }}')
            .listen('TaskUpdated', () => loadChart());
    }
</script>
@endsection