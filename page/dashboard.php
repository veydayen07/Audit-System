<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<main class="flex-1 overflow-y-auto p-margin-mobile  bg-surface-bright">
    <div class="max-w-container-max mx-auto space-y-gutter">
        <header class="mb-gutter flex justify-between items-end">
            <div>
                <h1 class="font-h1 text-h1 text-on-surface">Overview</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-1">Enterprise Audit Summary &amp; Performance Metrics</p>
            </div>
            <button class="hidden sm:flex bg-primary text-on-primary px-4 py-2 rounded-lg font-data-tabular text-data-tabular items-center gap-2 hover:bg-primary-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-sm">download</span>
                Export Report
            </button>
        </header>
        <!-- Bento Grid Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-stack-md">
            <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-6xl text-primary">account_balance</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium mb-2 relative z-10">Total Assets</p>
                <h3 class="font-h2 text-h2 text-on-surface mb-4 relative z-10">$1.24B</h3>
                <div class="flex items-center gap-1 text-primary relative z-10">
                    <span class="material-symbols-outlined text-sm bg-primary/10 rounded-full p-0.5">trending_up</span>
                    <span class="font-data-tabular text-data-tabular">+2.4% vs last quarter</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-6xl text-secondary">pending_actions</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium mb-2 relative z-10">Pending Audits</p>
                <h3 class="font-h2 text-h2 text-on-surface mb-4 relative z-10">14</h3>
                <div class="flex items-center gap-1 text-secondary relative z-10">
                    <span class="material-symbols-outlined text-sm bg-secondary/10 rounded-full p-0.5">schedule</span>
                    <span class="font-data-tabular text-data-tabular">3 high priority</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-6xl text-primary">sync_alt</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium mb-2 relative z-10">Movement Trend</p>
                <h3 class="font-h2 text-h2 text-on-surface mb-4 relative z-10">8,432</h3>
                <div class="flex items-center gap-1 text-primary relative z-10">
                    <span class="material-symbols-outlined text-sm bg-primary/10 rounded-full p-0.5">trending_flat</span>
                    <span class="font-data-tabular text-data-tabular">Stable volume</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm relative overflow-hidden group bg-gradient-to-br from-surface-container-lowest to-secondary-container/20">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-6xl text-primary">verified</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium mb-2 relative z-10">Compliance Score</p>
                <h3 class="font-h2 text-h2 text-primary mb-4 relative z-10">94.2%</h3>
                <div class="w-full bg-surface-variant rounded-full h-2 mb-2 relative z-10">
                    <div class="bg-primary h-2 rounded-full" style="width: 94.2%"></div>
                </div>
                <div class="flex items-center gap-1 text-on-surface-variant relative z-10">
                    <span class="font-data-tabular text-data-tabular text-xs">Target: 95%</span>
                </div>
            </div>
        </div>
        <!-- Main Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-stack-md">
            <!-- Chart Section (Spans 2 columns) -->
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm flex flex-col h-[400px]">
                <div class="flex justify-between items-center mb-stack-md border-b border-outline-variant/30 pb-stack-sm">
                    <h3 class="font-h2 text-h2 text-on-surface text-lg">Audit Performance Timeline</h3>
                    <select class="bg-surface-container-low border border-outline-variant rounded text-body-sm font-data-tabular px-2 py-1 focus:ring-primary focus:border-primary">
                        <option>Last 6 Months</option>
                        <option>YTD</option>
                        <option>1 Year</option>
                    </select>
                </div>
                <div class="flex-1 relative w-full h-full">
                    <canvas id="auditChart"></canvas>
                </div>
            </div>
            <!-- Recent Activity List -->
            <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant/50 shadow-sm flex flex-col h-[400px]">
                <div class="flex justify-between items-center mb-stack-md border-b border-outline-variant/30 pb-stack-sm">
                    <h3 class="font-h2 text-h2 text-on-surface text-lg">Recent Activity</h3>
                    <button class="text-primary hover:text-primary-container text-sm font-medium">View All</button>
                </div>
                <div class="flex-1 overflow-y-auto pr-2 space-y-4" style="scrollbar-width: thin;">
                    <div class="flex items-start gap-3">
                        <div class="bg-secondary-container/50 p-2 rounded-lg mt-1 text-secondary">
                            <span class="material-symbols-outlined text-sm">fact_check</span>
                        </div>
                        <div>
                            <p class="font-data-tabular text-data-tabular text-on-surface">Q3 Inventory Audit Completed</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-xs">Warehouse A • 2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="bg-error/10 p-2 rounded-lg mt-1 text-error">
                            <span class="material-symbols-outlined text-sm">warning</span>
                        </div>
                        <div>
                            <p class="font-data-tabular text-data-tabular text-on-surface">Discrepancy Detected</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-xs">Stock Level: IT Equipment • 5 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="bg-primary-container/10 p-2 rounded-lg mt-1 text-primary">
                            <span class="material-symbols-outlined text-sm">sync</span>
                        </div>
                        <div>
                            <p class="font-data-tabular text-data-tabular text-on-surface">Master Data Sync Successful</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-xs">System Wide • Yesterday</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="bg-surface-variant p-2 rounded-lg mt-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-sm">note_add</span>
                        </div>
                        <div>
                            <p class="font-data-tabular text-data-tabular text-on-surface">New Audit Scheduled</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-xs">Compliance Dept • Yesterday</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="bg-secondary-container/50 p-2 rounded-lg mt-1 text-secondary">
                            <span class="material-symbols-outlined text-sm">done_all</span>
                        </div>
                        <div>
                            <p class="font-data-tabular text-data-tabular text-on-surface">End Balance Reconciled</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant text-xs">Finance • 2 days ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    function initDashboardChart() {
        const canvas = document.getElementById("auditChart");
        if (!canvas || !window.Chart) return;
        const ctx = canvas.getContext("2d");
        const primaryColor = "#00288e";
        const secondaryColor = "#b7c8e1";
        const gridColor = "#f2f4f6";
        const textColor = "#444653";
        new Chart(ctx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                datasets: [{
                        label: "Completed Audits",
                        data: [45, 52, 48, 61, 59, 72],
                        borderColor: primaryColor,
                        backgroundColor: "rgba(0, 40, 142, 0.1)",
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: "#ffffff",
                        pointBorderColor: primaryColor,
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                    {
                        label: "Identified Issues",
                        data: [12, 19, 15, 8, 11, 5],
                        borderColor: secondaryColor,
                        borderWidth: 2,
                        borderDash: [5, 5],
                        tension: 0.4,
                        fill: false,
                        pointBackgroundColor: "#ffffff",
                        pointBorderColor: secondaryColor,
                        pointBorderWidth: 2,
                        pointRadius: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "top",
                        align: "end",
                        labels: {
                            color: textColor,
                            font: {
                                family: "'Inter', sans-serif",
                                size: 12,
                            },
                            usePointStyle: true,
                            boxWidth: 8,
                        },
                    },
                    tooltip: {
                        backgroundColor: "#2d3133",
                        titleFont: {
                            family: "'Inter', sans-serif",
                            size: 13,
                        },
                        bodyFont: {
                            family: "'Inter', sans-serif",
                            size: 12,
                        },
                        padding: 12,
                        cornerRadius: 4,
                        displayColors: true,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: gridColor,
                            drawBorder: false,
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                family: "'Inter', sans-serif",
                                size: 11,
                            },
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                family: "'Inter', sans-serif",
                                size: 11,
                            },
                        },
                    },
                },
                interaction: {
                    mode: "index",
                    intersect: false,
                },
            },
        });
    }
    document.addEventListener("DOMContentLoaded", function() {
        initDashboardChart();
    });
</script>