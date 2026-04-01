<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireAuth();

$db = getDB();
$message = '';
$error = '';

$election_id = isset($_GET['election_id']) ? intval($_GET['election_id']) : 0;
$election = null;
$positions = [];

if ($election_id) {
    $election = $db->prepare("SELECT * FROM elections WHERE id = ?");
    $election->execute([$election_id]);
    $election = $election->fetch();

    if ($election) {
        $positions = $db->prepare("SELECT p.*, COUNT(c.id) as candidate_count 
                                   FROM positions p 
                                   LEFT JOIN candidates c ON p.id = c.position_id 
                                   WHERE p.election_id = ? 
                                   GROUP BY p.id 
                                   ORDER BY p.sort_order");
        $positions->execute([$election_id]);
        $positions = $positions->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($_POST['action']) {
        case 'add_position':
            $stmt = $db->prepare("INSERT INTO positions (election_id, title, description, max_selections, sort_order) 
                                  VALUES (?, ?, ?, ?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM positions WHERE election_id=?))");
            try { $stmt->execute([$election_id, $_POST['title'], $_POST['description'], $_POST['max_selections'], $election_id]); $message='Position added'; }
            catch (PDOException $e) { $error='Error adding position'; }
            break;

        case 'delete_position':
            $stmt = $db->prepare("DELETE FROM positions WHERE id=? AND election_id=?");
            try { $stmt->execute([$_POST['position_id'],$election_id]); $message='Position deleted'; }
            catch (PDOException $e) { $error='Error deleting position'; }
            break;

        case 'add_candidate':
            $stmt = $db->prepare("INSERT INTO candidates (position_id, name, party, bio, photo_url, sort_order) 
                                  VALUES (?, ?, ?, ?, ?, (SELECT COALESCE(MAX(sort_order),0)+1 FROM candidates WHERE position_id=?))");
            try { $stmt->execute([$_POST['position_id'],$_POST['name'],$_POST['party'],$_POST['bio'],$_POST['photo_url'],$_POST['position_id']]); $message='Candidate added'; }
            catch (PDOException $e) { $error='Error adding candidate'; }
            break;

        case 'delete_candidate':
            $stmt = $db->prepare("DELETE FROM candidates WHERE id=?");
            try { $stmt->execute([$_POST['candidate_id']]); $message='Candidate removed'; }
            catch (PDOException $e) { $error='Error removing candidate'; }
            break;
    }
}

$elections = $db->query("SELECT id, title FROM elections ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ballot Builder</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family: 'Inter', sans-serif; }
.sidebar-link { transition: 0.2s; }
.sidebar-link.active { background: rgba(255,255,255,0.2); border-right:3px solid #fff; }
.ballot-item:hover { transform: translateX(4px); transition: 0.2s; }
</style>
</head>
<body class="bg-gray-50">
<div class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-900 text-white flex flex-col overflow-y-auto">
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <i data-lucide="shield-check" class="w-8 h-8 text-indigo-400"></i>
            <div><h1 class="font-bold text-lg">VoteAdmin</h1><p class="text-xs text-slate-400">Management System</p></div>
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
        <header class="bg-white border-b border-gray-200 sticky top-0 z-10 p-4">
            <h2 class="text-2xl font-bold text-gray-800">Ballot Builder</h2>
        </header>

        <div class="p-8">
  
            <form method="GET" class="flex gap-3 mb-6">
                <select name="election_id" onchange="this.form.submit()" class="flex-1 px-3 py-2 border rounded-lg">
                    <option value="">Choose an election...</option>
                    <?php foreach ($elections as $e): ?>
                    <option value="<?= $e['id']; ?>" <?= $election_id === $e['id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($e['title']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($election): ?>
                <a href="elections.php?edit=<?= $election_id; ?>" class="px-4 py-2 bg-gray-100 rounded-lg">Settings</a>
                <?php endif; ?>
            </form>

            <?php if ($message): ?>
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg"><?= htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($election): ?>
            <div class="space-y-6">
                <?php if (empty($positions)): ?>
                <div class="text-center py-12 bg-white rounded-xl border border-gray-200">
                    <p>No positions yet. Add your first position!</p>
                    <button onclick="document.getElementById('positionModal').classList.remove('hidden')" class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded-lg">Add Position</button>
                </div>
                <?php else: ?>
                    <?php foreach ($positions as $position):
                        $candidates = $db->prepare("SELECT * FROM candidates WHERE position_id=? ORDER BY sort_order");
                        $candidates->execute([$position['id']]); $candidates = $candidates->fetchAll();
                    ?>
                    <div class="bg-white rounded-xl border p-4">
                        <div class="flex justify-between items-center mb-2">
                            <div>
                                <h4 class="font-semibold"><?= htmlspecialchars($position['title']); ?></h4>
                                <p class="text-sm text-gray-500"><?= htmlspecialchars($position['description']); ?> • Max <?= $position['max_selections']; ?></p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="openCandidateModal(<?= $position['id']; ?>)" class="text-indigo-600">Add Candidate</button>
                                <form method="POST" onsubmit="return confirm('Delete this position?');">
                                    <input type="hidden" name="action" value="delete_position">
                                    <input type="hidden" name="position_id" value="<?= $position['id']; ?>">
                                    <button type="submit" class="text-red-600">Delete</button>
                                </form>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-100">
                            <?php if (empty($candidates)): ?>
                            <div class="py-4 text-gray-500 text-center">No candidates yet</div>
                            <?php else: ?>
                                <?php foreach ($candidates as $c): ?>
                                <div class="flex items-center gap-4 py-2">
                                    <div class="w-12 h-12 rounded-full bg-gray-200"></div>
                                    <div class="flex-1">
                                        <p class="font-medium"><?= htmlspecialchars($c['name']); ?></p>
                                        <p class="text-sm text-gray-500"><?= htmlspecialchars($c['party']); ?></p>
                                    </div>
                                    <form method="POST" onsubmit="return confirm('Remove candidate?');">
                                        <input type="hidden" name="action" value="delete_candidate">
                                        <input type="hidden" name="candidate_id" value="<?= $c['id']; ?>">
                                        <button type="submit" class="text-red-600">Remove</button>
                                    </form>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12 bg-white rounded-xl border border-gray-200">
                <p>Select an election to start building the ballot</p>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<div id="positionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <form method="POST" class="bg-white p-6 rounded-xl w-full max-w-md space-y-4">
        <input type="hidden" name="action" value="add_position">
        <input type="hidden" name="election_id" value="<?= $election_id; ?>">
        <input type="text" name="title" placeholder="Position Title" required class="w-full border rounded-lg px-3 py-2">
        <textarea name="description" placeholder="Description" class="w-full border rounded-lg px-3 py-2"></textarea>
        <input type="number" name="max_selections" value="1" min="1" class="w-full border rounded-lg px-3 py-2">
        <div class="flex gap-3">
            <button type="button" onclick="document.getElementById('positionModal').classList.add('hidden')" class="flex-1 border rounded-lg px-3 py-2">Cancel</button>
            <button type="submit" class="flex-1 bg-indigo-600 text-white rounded-lg px-3 py-2">Add Position</button>
        </div>
    </form>
</div>

<div id="candidateModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <form method="POST" class="bg-white p-6 rounded-xl w-full max-w-md space-y-4">
        <input type="hidden" name="action" value="add_candidate">
        <input type="hidden" name="election_id" value="<?= $election_id; ?>">
        <input type="hidden" name="position_id" id="candidate_position_id">
        <input type="text" name="name" placeholder="Full Name" required class="w-full border rounded-lg px-3 py-2">
        <input type="text" name="party" placeholder="Party/Affiliation" class="w-full border rounded-lg px-3 py-2">
        <input type="url" name="photo_url" placeholder="Photo URL" class="w-full border rounded-lg px-3 py-2">
        <textarea name="bio" placeholder="Biography" class="w-full border rounded-lg px-3 py-2"></textarea>
        <div class="flex gap-3">
            <button type="button" onclick="document.getElementById('candidateModal').classList.add('hidden')" class="flex-1 border rounded-lg px-3 py-2">Cancel</button>
            <button type="submit" class="flex-1 bg-indigo-600 text-white rounded-lg px-3 py-2">Add Candidate</button>
        </div>
    </form>
</div>

<script>
lucide.createIcons();
function openCandidateModal(id){document.getElementById('candidate_position_id').value=id;document.getElementById('candidateModal').classList.remove('hidden');}
function closeCandidateModal(){document.getElementById('candidateModal').classList.add('hidden');}
</script>
</body>
</html>