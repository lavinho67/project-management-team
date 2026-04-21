@extends('layouts.app')
@section('content')

<div class="max-w-7xl mx-auto mb-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 border-b border-[#E8E4DC] pb-6">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Chart Analytics</h1>
            <!-- <p class="text-[#6b6860] font-light text-sm">Visualize operational throughput and logic patterns</p> -->
        </div>
        
        <div class="flex flex-wrap items-center gap-3">
            <span id="activeTasksBadge" class="hidden items-center bg-[#FAFAF8] border border-[#c8c4b8] text-[#1a1a18] text-[9px] font-bold uppercase tracking-widest px-3 py-2 rounded-sm shadow-sm">
                <i class="fas fa-filter mr-2 text-[#9a957e]"></i> Active Tasks Only
            </span>

            <div class="relative">
                <label class="absolute -top-4 left-0 text-[9px] font-bold uppercase tracking-widest text-[#9a957e]">Context</label>
                <select id="projectFilter" class="appearance-none bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] pl-4 pr-10 py-2 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] cursor-pointer shadow-sm">
                    <!-- Loaded dynamically -->
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-[10px] text-[#9a957e] pointer-events-none"></i>
            </div>
            
            <div class="relative">
                <label class="absolute -top-4 left-0 text-[9px] font-bold uppercase tracking-widest text-[#9a957e]">Metric</label>
                <select id="chartType" class="appearance-none bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] pl-4 pr-10 py-2 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] cursor-pointer shadow-sm">
                    <option value="status">Task Status</option>
                    <option value="priority">Task Priority</option>
                    <option value="trend">Completion Velocity</option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-[10px] text-[#9a957e] pointer-events-none"></i>
            </div>

            <div class="relative" id="priorityGroupByContainer" style="display: none;">
                <label class="absolute -top-4 left-0 text-[9px] font-bold uppercase tracking-widest text-[#9a957e]">Segmentation</label>
                <select id="priorityGroupBy" class="appearance-none bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] pl-4 pr-10 py-2 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] cursor-pointer shadow-sm">
                    <option value="project">By Operation</option>
                    <option value="member">By Operative</option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-3 text-[10px] text-[#9a957e] pointer-events-none"></i>
            </div>
        </div>
    </div>

    <!-- Chart Canvas Container -->
    <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm relative h-[450px]">
        <div id="chartLoading" class="hidden absolute inset-0 z-10 flex-col items-center justify-center bg-white/90 backdrop-blur-sm rounded-sm">
            <i class="fas fa-circle-notch fa-spin text-[#1a1a18] text-2xl mb-3"></i>
            <span class="text-[#6b6860] uppercase tracking-widest font-bold text-[10px]">Processing Telemetry...</span>
        </div>
        <div id="emptyChartMessage" class="hidden absolute inset-0 z-[5] flex-col items-center justify-center bg-[#FAFAF8] border border-dashed border-[#E8E4DC] rounded-sm m-6">
            <i class="fas fa-chart-area text-3xl text-[#E8E4DC] mb-3"></i>
            <p class="text-[#6b6860] text-sm font-medium">No active task</p>
            <p class="text-[#9a957e] text-[10px] uppercase tracking-widest mt-1">Analytics data is unavailable for the current selection.</p>
        </div>
        <canvas id="dashboardChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chart;

    // ── Editorial Design Theme for Chart.js ──────────────────────
    const CHART_COLORS = {
        grid:          '#E8E4DC',      // Light border color
        tick:          '#6b6860',      // Secondary text
        title:         '#1a1a18',      // Primary text
        legendTxt:     '#1a1a18',
        tooltipBg:     '#1a1a18',      // Dark tooltips for contrast
        tooltipBorder: '#000000',
        tooltipTitle:  '#FAFAF8',
        tooltipBody:   '#c8c4b8',
    };

    // Muted, sophisticated palette honoring the editorial design
    const STATUS_PALETTE = {
        pending:   { bg: '#d6ceb5', border: '#b5ad96' }, // Muted gold/tan
        progress:  { bg: '#91b3c9', border: '#7093a8' }, // Slate blue
        review:    { bg: '#b39ebd', border: '#90799c' }, // Muted purple/mauve
        'awaiting approval': { bg: '#b39ebd', border: '#90799c' },
        'in progress': { bg: '#91b3c9', border: '#7093a8' },
        completed: { bg: '#a3b89e', border: '#81967c' }, // Sage green
    };

    const PRIORITY_PALETTE = {
        high:   { bg: '#c78b8b', border: '#a86a6a' }, // Dusty brick red
        medium: { bg: '#d6ceb5', border: '#b5ad96' }, // Muted gold
        low:    { bg: '#a3b89e', border: '#81967c' }, // Sage green
    };

    // ── Shared axis & plugin config builders ──────────────────
    function elegantScales(xLabel, yLabel) {
        return {
            x: {
                grid:  { color: CHART_COLORS.grid, drawBorder: false, tickLength: 0 },
                ticks: { color: CHART_COLORS.tick, font: { family: "'Inter', sans-serif", size: 10, weight: '600' }, padding: 8 },
                title: { display: !!xLabel, text: xLabel || '', color: CHART_COLORS.title, font: { family: "'Inter', sans-serif", size: 9, weight: '700', style: 'normal' }, padding: {top: 10} },
            },
            y: {
                beginAtZero: true,
                grid:  { color: CHART_COLORS.grid, drawBorder: false, borderDash: [4, 4] },
                border: { display: false },
                ticks: {
                    color: CHART_COLORS.tick,
                    font: { family: "'Inter', sans-serif", size: 10, weight: '600' },
                    padding: 8,
                    precision: 0,
                    stepSize: 1,
                },
                title: { display: !!yLabel, text: yLabel || '', color: CHART_COLORS.title, font: { family: "'Inter', sans-serif", size: 9, weight: '700' }, padding: {bottom: 10} },
            },
        };
    }

    function elegantTooltip(customCb) {
        return {
            backgroundColor: CHART_COLORS.tooltipBg,
            borderColor:     CHART_COLORS.tooltipBorder,
            borderWidth:     1,
            titleColor:      CHART_COLORS.tooltipTitle,
            bodyColor:       CHART_COLORS.tooltipBody,
            titleFont:       { family: "'Inter', sans-serif", size: 11, weight: '700' },
            bodyFont:        { family: "'Inter', sans-serif", size: 10 },
            padding:         12,
            cornerRadius:    2, // Sharp corners
            displayColors:   true,
            boxPadding:      4,
            callbacks:       customCb,
        };
    }

    function elegantLegend(show, pos) {
        return {
            display:  show,
            position: pos || 'top',
            labels: {
                color: CHART_COLORS.legendTxt,
                padding: 20,
                usePointStyle: true,
                pointStyle: 'rect',
                font: { family: "'Inter', sans-serif", size: 10, weight: '600' },
            },
        };
    }

    // ── Loading helpers ───────────────────────────────────────
    function showLoading() { 
        document.getElementById('chartLoading').classList.remove('hidden'); 
        document.getElementById('chartLoading').classList.add('flex'); 
    }
    function hideLoading() { 
        document.getElementById('chartLoading').classList.add('hidden'); 
        document.getElementById('chartLoading').classList.remove('flex'); 
    }

    // ── Load projects dropdown ────────────────────────────────
    function loadProjects() {
        fetch('{{ route("chart.projects") }}')
            .then(r => r.json())
            .then(projects => {
                const sel = document.getElementById('projectFilter');
                sel.innerHTML = '';
                if (!projects.length) {
                    sel.innerHTML = '<option value="">No active projects</option>';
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
                
                const groupContainer = document.getElementById('priorityGroupByContainer');
                if (chartType === 'priority' && data.isManager) {
                    groupContainer.style.display = 'block';
                } else if (chartType === 'priority' && !data.isManager) {
                    groupContainer.style.display = 'none';
                    if(priorityGroup !== 'member') {
                        document.getElementById('priorityGroupBy').value = 'member';
                        loadChart();
                        return;
                    }
                } else {
                    groupContainer.style.display = 'none';
                }

                // Check for empty data
                let isEmpty = false;
                if (chartType === 'status' || chartType === 'trend') {
                    const dataArr = data.data || [];
                    isEmpty = dataArr.length === 0 || dataArr.reduce((a,b) => a + Number(b), 0) === 0;
                } else {
                    const h = data.high || [];
                    const m = data.medium || [];
                    const l = data.low || [];
                    const sum = [...h, ...m, ...l].reduce((a,b) => a + Number(b), 0);
                    isEmpty = sum === 0;
                }

                const emptyMsgEl = document.getElementById('emptyChartMessage');
                const canvasEl = document.getElementById('dashboardChart');

                if (isEmpty) {
                    canvasEl.style.display = 'none';
                    emptyMsgEl.classList.remove('hidden');
                    emptyMsgEl.classList.add('flex');
                    return; // Skip rendering empty chart
                } else {
                    canvasEl.style.display = 'block';
                    emptyMsgEl.classList.add('hidden');
                    emptyMsgEl.classList.remove('flex');
                }

                Chart.defaults.font.family = "'Inter', sans-serif";
                const ctx = canvasEl.getContext('2d');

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

                    let lines = [context.dataset.label.toUpperCase() + ': ' + context.formattedValue];
                    if (taskList && taskList.length) {
                        lines.push('');
                        lines.push('TASK:');
                        lines = lines.concat(taskList);
                    }
                    return lines;
                }

                const tooltipCb = { label: tooltipLabel };

                // ────── STATUS ──────
                if (chartType === 'status') {
                    const bgColors = data.labels.map(l => (STATUS_PALETTE[l.toLowerCase()] || {}).bg || '#c8c4b8');
                    const bdColors = data.labels.map(l => (STATUS_PALETTE[l.toLowerCase()] || {}).border || '#9a957e');

                    chart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels.map(l => l.toUpperCase()),
                            datasets: [{
                                label: 'Volume',
                                data: data.data,
                                backgroundColor: bgColors,
                                borderColor: bdColors,
                                borderWidth: 1,
                                borderSkipped: false,
                                maxBarThickness: 60,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 800, easing: 'easeOutQuart' },
                            scales: elegantScales('STATUS METRIC', 'PROTOCOL COUNT'),
                            plugins: {
                                legend: elegantLegend(false),
                                tooltip: elegantTooltip(tooltipCb),
                            },
                        },
                    });

                // ────── TREND ──────
                } else if (chartType === 'trend') {
                    chart = new Chart(ctx, {
                        type: 'line', // Switched to line chart for trend analysis (more editorial)
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Completions',
                                data: data.data,
                                backgroundColor: STATUS_PALETTE.completed.bg + '40', // transparent
                                borderColor: STATUS_PALETTE.completed.border,
                                borderWidth: 2,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: STATUS_PALETTE.completed.border,
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                fill: true,
                                tension: 0.3
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 800, easing: 'easeOutQuart' },
                            scales: elegantScales('DATE', 'COMPLETED VOLUME'),
                            plugins: {
                                legend: elegantLegend(false),
                                tooltip: elegantTooltip(tooltipCb),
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
                                    label: 'HIGH PRIORITY',
                                    data: data.high,
                                    backgroundColor: PRIORITY_PALETTE.high.bg,
                                    borderColor: PRIORITY_PALETTE.high.border,
                                    borderWidth: 1,
                                    maxBarThickness: 40,
                                },
                                {
                                    label: 'MEDIUM PRIORITY',
                                    data: data.medium,
                                    backgroundColor: PRIORITY_PALETTE.medium.bg,
                                    borderColor: PRIORITY_PALETTE.medium.border,
                                    borderWidth: 1,
                                    maxBarThickness: 40,
                                },
                                {
                                    label: 'LOW PRIORITY',
                                    data: data.low,
                                    backgroundColor: PRIORITY_PALETTE.low.bg,
                                    borderColor: PRIORITY_PALETTE.low.border,
                                    borderWidth: 1,
                                    maxBarThickness: 40,
                                },
                            ],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 800, easing: 'easeOutQuart' },
                            scales: elegantScales(data.type === 'project' ? 'OPERATION' : 'OPERATIVE', 'PROTOCOL COUNT'),
                            plugins: {
                                legend: elegantLegend(true, 'top'),
                                tooltip: elegantTooltip(tooltipCb),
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
            document.getElementById('priorityGroupByContainer').style.display = 'none';
        }
        document.getElementById('activeTasksBadge').style.display = this.value === 'priority' ? 'inline-flex' : 'none';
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