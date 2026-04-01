<?php
session_start();
if (!isset($_SESSION['username'])) { $_SESSION['username'] = 'Admin'; $_SESSION['role'] = 'Super Admin'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Settings - Voting Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .sidebar-link { transition: all 0.2s; }
    .sidebar-link:hover { background: rgba(255,255,255,0.1); }
    .sidebar-link.active { background: rgba(255,255,255,0.2); border-right: 3px solid #fff; }
    .setting-card { transition: transform 0.2s; }
    .setting-card:hover { transform: translateY(-2px); }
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
            <a href="AdminDashboard.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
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
            <a href="AdminSettings.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sm font-medium text-white">
                <i data-lucide="settings" class="w-5 h-5"></i> Admin Settings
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
                <h2 class="text-2xl font-bold text-gray-800">Admin Settings</h2>
                <div class="flex items-center gap-4">
                    <button onclick="window.location.reload()" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                        <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </button>
                    <span class="text-sm text-gray-500" id="current-time"></span>
                </div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="user-check" class="w-10 h-10 text-indigo-600"></i>
                    <p class="font-semibold text-gray-700">Manage Admin Accounts</p>
                    <button onclick="alert('Open Admin Accounts')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Open</button>
                </div>
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="key" class="w-10 h-10 text-green-600"></i>
                    <p class="font-semibold text-gray-700">Change Password</p>
                    <button onclick="alert('Open Change Password')" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Open</button>
                </div>
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="shield" class="w-10 h-10 text-red-600"></i>
                    <p class="font-semibold text-gray-700">Security Settings</p>
                    <button onclick="alert('Open Security Settings')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Open</button>
                </div>
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="bell" class="w-10 h-10 text-yellow-600"></i>
                    <p class="font-semibold text-gray-700">Notification Settings</p>
                    <button onclick="alert('Open Notification Settings')" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">Open</button>
                </div>
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="sliders" class="w-10 h-10 text-purple-600"></i>
                    <p class="font-semibold text-gray-700">System Preferences</p>
                    <button onclick="alert('Open System Preferences')" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Open</button>
                </div>
                <div class="setting-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center justify-center gap-4">
                    <i data-lucide="database" class="w-10 h-10 text-teal-600"></i>
                    <p class="font-semibold text-gray-700">Backup & Restore</p>
                    <button onclick="alert('Open Backup & Restore')" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Open</button>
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
setInterval(updateTime,1000);
</script>
</body>
</html>