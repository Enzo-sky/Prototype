<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Voting Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .sidebar-link { transition: all 0.2s; }
    .sidebar-link:hover { background: rgba(255,255,255,0.1); }
    .sidebar-link.active { background: rgba(255,255,255,0.2); border-right: 3px solid #fff; }
    .stat-card { transition: transform 0.2s; }
    .stat-card:hover { transform: translateY(-2px); }
    canvas { display: block; max-width: 100%; }
</style>
</head>
<body class="bg-gray-50">
<div class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-900 text-white flex flex-col overflow-y-auto">
        <div class="p-6 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <i data-lucide="shield-check" class="w-8 h-8 text-indigo-400"></i>
                <div>
                    <h1 class="font-bold text-lg">VoteAdmin</h1>
                    <p class="text-xs text-slate-400">Management System</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 py-6 space-y-1">
            <a href="AdminDashboard.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sm font-medium text-white">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="elections.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="vote" class="w-5 h-5"></i> Elections
            </a>
            <a href="ballot_builder.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="file-text" class="w-5 h-5"></i> Ballot Builder
            </a>
            <a href="voters.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="users" class="w-5 h-5"></i> Voter Management
            </a>
            <a href="Aresults.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i> Results & Reports
            </a>
            <a href="logs.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="shield-alert" class="w-5 h-5"></i> Security Logs
            </a>
            <a href="AdminSettings.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="user-cog" class="w-5 h-5"></i> Admin Settings
            </a>
            <a href="notifications.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
                <i data-lucide="bell" class="w-5 h-5"></i> Notifications
            </a>
            <a href="logout.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-red-500 hover:text-red-600">
    <i data-lucide="log-out" class="w-5 h-5"></i> Logout
</a>
    


        </nav>

        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3 px-2">
                <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-sm font-bold">AD</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">Admin</p>
                    <p class="text-xs text-slate-400 capitalize">Administrator</p>
                </div>
                <a href="#" class="text-slate-400 hover:text-white"><i data-lucide="log-out" class="w-5 h-5"></i></a>
            </div>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
            <div class="px-8 py-4 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
                <div class="flex items-center gap-4">
                    <button onclick="window.location.reload()" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </button>
                    <span class="text-sm text-gray-500" id="current-time"></span>
                </div>
            </div>
        </header>

        <div class="p-8 space-y-6">
   
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Voters</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1" id="total-voters">1250</p>
                            <p class="text-xs text-green-600 mt-1 flex items-center gap-1">
                                <i data-lucide="trending-up" class="w-3 h-3"></i> Registered
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="users" class="w-6 h-6 text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Votes Cast</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1" id="votes-cast">900</p>
                            <p class="text-xs text-gray-500 mt-1">72% Turnout</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Elections</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1" id="active-elections">3</p>
                            <p class="text-xs text-blue-600 mt-1">Currently Running</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="activity" class="w-6 h-6 text-blue-600"></i>
                        </div>
                    </div>
                </div>
  
                <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Voter Turnout</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1" id="voter-turnout">72%</p>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: 72%;"></div>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i data-lucide="percent" class="w-6 h-6 text-purple-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Voting Activity (Last 6 Months)</h3>
                    <div class="h-72 overflow-auto">
                        <canvas id="votingChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Election Status Distribution</h3>
                    <div class="h-72 overflow-auto">
                        <canvas id="electionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    lucide.createIcons();

    function updateTime() {
        document.getElementById('current-time').textContent = new Date().toLocaleString();
    }
    updateTime();
    setInterval(updateTime, 1000);

    const monthlyData = [
        { month: '2026-04', count: 150 },
        { month: '2026-03', count: 130 },
        { month: '2026-02', count: 120 },
        { month: '2026-01', count: 100 },
        { month: '2025-12', count: 110 },
        { month: '2025-11', count: 90 },
    ];

    const ctx1 = document.getElementById('votingChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: monthlyData.map(d => new Date(d.month + '-01').toLocaleString('default', { month: 'short', year: 'numeric' })),
            datasets: [{
                label: 'Votes Cast',
                data: monthlyData.map(d => d.count),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    const ctx2 = document.getElementById('electionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Draft', 'Active', 'Closed', 'Archived'],
            datasets: [{ data: [2, 3, 1, 0], backgroundColor: ['#9ca3af', '#22c55e', '#ef4444', '#6b7280'] }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
</body>
</html>