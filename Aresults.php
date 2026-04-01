<?php
session_start();
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = 'AdminUser';
    $_SESSION['role'] = 'Administrator';
}

$election = [
    'id' => 1,
    'title' => 'Student Council Election 2026',
    'voting_method' => 'first_past_the_post'
];

$positions = [
    [
        'id' => 1,
        'title' => 'President',
        'description' => 'Head of the student council',
        'total_votes' => 200,
        'candidates' => [
            ['id'=>1,'name'=>'Verdadero, Lawrence Esplana','vote_count'=>150,'photo_url'=>'president.png'],
            ['id'=>2,'name'=>'Doe, John','vote_count'=>50,'photo_url'=>'https://i.pravatar.cc/40?img=2']
        ]
    ],
    [
        'id' => 2,
        'title' => 'Vice President',
        'description' => 'Assists the President',
        'total_votes' => 180,
        'candidates' => [
            ['id'=>3,'name'=>'Toquero, LadyMargareth Matawaran','vote_count'=>122,'photo_url'=>'https://i.pravatar.cc/40?img=3'],
            ['id'=>4,'name'=>'Smith, Alice','vote_count'=>58,'photo_url'=>'https://i.pravatar.cc/40?img=4']
        ]
    ],
    [
        'id' => 3,
        'title' => 'Secretary',
        'description' => 'Handles documents and minutes',
        'total_votes' => 170,
        'candidates' => [
            ['id'=>5,'name'=>'Roque, Cymon Lavarro','vote_count'=>140,'photo_url'=>'Secretary.png'],
            ['id'=>6,'name'=>'Doe, Jane','vote_count'=>30,'photo_url'=>'https://i.pravatar.cc/40?img=6']
        ]
    ],
    [
        'id' => 4,
        'title' => 'Treasurer',
        'description' => 'Manages funds',
        'total_votes' => 160,
        'candidates' => [
            ['id'=>7,'name'=>'Ceñidoza, John Patrick Cequeña','vote_count'=>88,'photo_url'=>'Treasurer.png'],
            ['id'=>8,'name'=>'Ramos, Paul','vote_count'=>72,'photo_url'=>'https://i.pravatar.cc/40?img=8']
        ]
    ],
    [
        'id' => 5,
        'title' => 'Auditor',
        'description' => 'Checks accounts',
        'total_votes' => 150,
        'candidates' => [
            ['id'=>9,'name'=>'Tañan, Joy Arianne Villanueva','vote_count'=>137,'photo_url'=>'https://i.pravatar.cc/40?img=9'],
            ['id'=>10,'name'=>'Lopez, Mark','vote_count'=>13,'photo_url'=>'https://i.pravatar.cc/40?img=10']
        ]
    ],
    [
        'id' => 6,
        'title' => 'PIO',
        'description' => 'Public Information Officer',
        'total_votes' => 140,
        'candidates' => [
            ['id'=>11,'name'=>'Relatorres, Alexander Parta','vote_count'=>90,'photo_url'=>'PIO.jpg'],
            ['id'=>12,'name'=>'Garcia, Anne','vote_count'=>50,'photo_url'=>'https://i.pravatar.cc/40?img=12']
        ]
    ],
    [
        'id' => 7,
        'title' => 'Project Manager',
        'description' => 'Leads projects',
        'total_votes' => 130,
        'candidates' => [
            ['id'=>13,'name'=>'Tubog, Franco Miguel Francisco','vote_count'=>100,'photo_url'=>'Projectmanager.png'],
            ['id'=>14,'name'=>'Perez, Mia','vote_count'=>30,'photo_url'=>'https://i.pravatar.cc/40?img=14']
        ]
    ],
    [
        'id' => 8,
        'title' => 'Escort',
        'description' => 'Supports council activities',
        'total_votes' => 120,
        'candidates' => [
            ['id'=>15,'name'=>'Fragada, Gabriel Mikhail Navato','vote_count'=>72,'photo_url'=>'https://i.pravatar.cc/40?img=15'],
            ['id'=>16,'name'=>'Cruz, Lila','vote_count'=>48,'photo_url'=>'https://i.pravatar.cc/40?img=16']
        ]
    ],
    [
        'id' => 9,
        'title' => 'Muse',
        'description' => 'Represents the council',
        'total_votes' => 110,
        'candidates' => [
            ['id'=>17,'name'=>'Piñones, Sunrio Kate Murao','vote_count'=>97,'photo_url'=>'Muse.png'],
            ['id'=>18,'name'=>'Diaz, Eva','vote_count'=>13,'photo_url'=>'https://i.pravatar.cc/40?img=18']
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Results & Reports</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family: 'Inter', sans-serif; }
</style>
</head>
<body class="bg-gray-50">
<div class="flex h-screen overflow-hidden">

<aside class="w-64 bg-slate-900 text-white flex flex-col overflow-y-auto">
    <div class="p-6 border-b border-slate-800 flex items-center gap-3">
        <i data-lucide="shield-check" class="w-8 h-8 text-indigo-400"></i>
        <div>
            <h1 class="font-bold text-lg">VoteAdmin</h1>
            <p class="text-xs text-slate-400">Management System</p>
        </div>
    </div>
    <nav class="flex-1 py-6 space-y-1">
        <a href="AdminDashboard.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
        </a>
        <a href="elections.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
            <i data-lucide="vote" class="w-5 h-5"></i> Elections
        </a>
        <a href="ballot_builder.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sm font-medium text-white">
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
            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-sm font-bold">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate"><?php echo $_SESSION['username']; ?></p>
                <p class="text-xs text-slate-400 capitalize"><?php echo $_SESSION['role']; ?></p>
            </div>
            <a href="#" class="text-slate-400 hover:text-white"><i data-lucide="log-out" class="w-5 h-5"></i></a>
        </div>
    </div>
</aside>

<main class="flex-1 overflow-y-auto">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10 px-8 py-4 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Results & Reports</h2>
            <p class="text-sm text-gray-500">Live vote tallying and election results</p>
        </div>
    </header>

    <div class="p-8 space-y-6">
        <h3 class="text-lg font-semibold text-gray-900"><?php echo $election['title']; ?> - Results</h3>

        <?php foreach ($positions as $position): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h4 class="font-semibold text-gray-900"><?php echo $position['title']; ?></h4>
                <p class="text-sm text-gray-500"><?php echo $position['description']; ?> • <?php echo $position['total_votes']; ?> total votes</p>
            </div>

            <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
  
                <div>
                    <h5 class="text-sm font-medium text-gray-700 mb-3">Vote Distribution</h5>
                    <div class="h-64"><canvas id="chart_<?php echo $position['id']; ?>" class="w-full h-full"></canvas></div>
                </div>

                <div>
                    <h5 class="text-sm font-medium text-gray-700 mb-3">Detailed Results</h5>
                    <div class="space-y-3">
                        <?php
                        $max_votes = max(array_column($position['candidates'], 'vote_count'));
                        foreach ($position['candidates'] as $candidate):
                            $percentage = $position['total_votes'] > 0 ? round(($candidate['vote_count'] / $position['total_votes']) * 100,1) : 0;
                            $is_winner = $candidate['vote_count'] == $max_votes && $max_votes>0;
                        ?>
                        <div class="flex items-center gap-3">
                            <img src="<?php echo $candidate['photo_url']; ?>" class="w-10 h-10 rounded-full object-cover" alt="">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-900 flex items-center gap-2">
                                        <?php echo $candidate['name']; ?>
                                        <?php if($is_winner): ?>
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded-full">Winner</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="text-sm text-gray-600"><?php echo $candidate['vote_count']; ?> votes</span>
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                        <div class="bg-indigo-600 h-2 rounded-full transition-all" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 w-10 text-right"><?php echo $percentage; ?>%</span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>
</div>

<script>
<?php foreach ($positions as $position): ?>
new Chart(document.getElementById('chart_<?php echo $position['id']; ?>').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_map(fn($c)=>$c['name'], $position['candidates'])); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode(array_map(fn($c)=>$c['vote_count'], $position['candidates'])); ?>,
            backgroundColor: ['#4f46e5','#7c3aed','#2563eb','#059669','#d97706','#dc2626','#f43f5e','#e11d48'],
            borderRadius: 6
        }]
    },
    options: {
        responsive:true,
        maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{y:{beginAtZero:true,ticks:{precision:0}}}
    }
});
<?php endforeach; ?>
lucide.createIcons();
</script>
</body>
</html>