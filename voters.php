<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Voter Management - Voting System</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
body { font-family: 'Inter', sans-serif; }
.sidebar-link { transition: all 0.2s; }
.sidebar-link:hover { background: rgba(255,255,255,0.1); }
.sidebar-link.active { background: rgba(255,255,255,0.2); border-right: 3px solid #fff; }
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
    <a href="voters.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sm font-medium text-white">
        <i data-lucide="users" class="w-5 h-5"></i> Voter Management
    </a>
    <a href="Aresults.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm font-medium text-slate-300 hover:text-white">
        <i data-lucide="bar-chart-3" class="w-5 h-5"></i> Results & Reports
    </a>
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
      <a href="#" class="text-slate-400 hover:text-white">
        <i data-lucide="log-out" class="w-5 h-5"></i>
      </a>
    </div>
  </div>
</aside>

<main class="flex-1 overflow-y-auto">
  <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
    <div class="px-8 py-4 flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Voter Management</h2>
        <p class="text-sm text-gray-500">Add, edit, and manage registered voters</p>
      </div>
      <button onclick="openModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i data-lucide="plus" class="w-4 h-4"></i> New Voter
      </button>
    </div>
  </header>

  <div class="p-8">

    <div class="mb-6 flex gap-2">
      <button onclick="setFilter('all')" id="filter-all" class="px-4 py-2 rounded-lg text-sm font-medium bg-indigo-600 text-white">All</button>
      <button onclick="setFilter('verified')" id="filter-verified" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Verified</button>
      <button onclick="setFilter('unverified')" id="filter-unverified" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Unverified</button>
      <button onclick="setFilter('voted')" id="filter-voted" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Has Voted</button>
      <button onclick="setFilter('not_voted')" id="filter-not_voted" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Not Voted</button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
      <table class="w-full" id="voters-table">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Voter ID</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Voted</th>
            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200" id="voters-body">

        </tbody>
      </table>
    </div>
  </div>
</main>
</div>

<div id="voterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
  <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 max-h-screen overflow-y-auto">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Add New Voter</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <form id="voterForm" class="p-6 space-y-4" onsubmit="saveVoter(event)">
      <input type="hidden" id="edit-id">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Voter ID</label>
        <input type="text" id="voter_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
        <input type="text" id="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
        <input type="text" id="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="verified">Verified</option>
            <option value="unverified">Unverified</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Voted</label>
          <select id="has_voted" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="1">Yes</option>
            <option value="0">No</option>
          </select>
        </div>
      </div>
      <div class="pt-4 flex gap-3">
        <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Cancel</button>
        <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
lucide.createIcons();

let voters = [
  {id:1, voter_id:'V001', name:'John Doe', email:'john@example.com', phone:'1234567890', status:'verified', has_voted:1},
  {id:2, voter_id:'V002', name:'Jane Smith', email:'jane@example.com', phone:'0987654321', status:'unverified', has_voted:0},
];

let currentFilter = 'all';

function statusClass(status){
  return status==='verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
}

function votedClass(has_voted){
  return has_voted ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800';
}

function capitalize(str){ return str.charAt(0).toUpperCase()+str.slice(1); }

function renderTable() {
  const tbody = document.getElementById('voters-body');
  tbody.innerHTML = '';
  const filtered = voters.filter(v=>{
    if(currentFilter==='all') return true;
    if(currentFilter==='voted') return v.has_voted;
    if(currentFilter==='not_voted') return !v.has_voted;
    return v.status===currentFilter;
  });
  filtered.forEach(v => {
    const tr = document.createElement('tr');
    tr.classList.add('hover:bg-gray-50');
    tr.innerHTML = `
      <td class="px-6 py-4 font-mono">${v.voter_id}</td>
      <td class="px-6 py-4">${v.name}</td>
      <td class="px-6 py-4">${v.email}</td>
      <td class="px-6 py-4">${v.phone}</td>
      <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass(v.status)}">${capitalize(v.status)}</span></td>
      <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-medium ${votedClass(v.has_voted)}">${v.has_voted?'Yes':'No'}</span></td>
      <td class="px-6 py-4 text-right text-sm font-medium">
        <div class="flex justify-end gap-2">
          <button onclick="editVoter(${v.id})" class="text-blue-600 hover:text-blue-900"><i data-lucide="edit" class="w-4 h-4"></i></button>
          <button onclick="deleteVoter(${v.id})" class="text-red-600 hover:text-red-900"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  });
  lucide.createIcons();
}

function setFilter(status){
  currentFilter = status;
  document.querySelectorAll('[id^=filter-]').forEach(btn=>btn.classList.remove('bg-indigo-600','text-white'));
  document.getElementById('filter-'+status).classList.add('bg-indigo-600','text-white');
  renderTable();
}

function openModal(){
  document.getElementById('modal-title').textContent = 'Add New Voter';
  document.getElementById('voterForm').reset();
  document.getElementById('edit-id').value = '';
  document.getElementById('voterModal').classList.remove('hidden');
}

function closeModal(){
  document.getElementById('voterModal').classList.add('hidden');
}

function saveVoter(event){
  event.preventDefault();
  const id = document.getElementById('edit-id').value;
  const newVoter = {
    id: id ? parseInt(id) : Date.now(),
    voter_id: document.getElementById('voter_id').value,
    name: document.getElementById('name').value,
    email: document.getElementById('email').value,
    phone: document.getElementById('phone').value,
    status: document.getElementById('status').value,
    has_voted: parseInt(document.getElementById('has_voted').value),
  };
  if(id){
    voters = voters.map(v=>v.id==id?newVoter:v);
  } else {
    voters.push(newVoter);
  }
  closeModal();
  renderTable();
}

function editVoter(id){
  const v = voters.find(v=>v.id===id);
  if(!v) return;
  document.getElementById('modal-title').textContent = 'Edit Voter';
  document.getElementById('edit-id').value = v.id;
  document.getElementById('voter_id').value = v.voter_id;
  document.getElementById('name').value = v.name;
  document.getElementById('email').value = v.email;
  document.getElementById('phone').value = v.phone;
  document.getElementById('status').value = v.status;
  document.getElementById('has_voted').value = v.has_voted;
  document.getElementById('voterModal').classList.remove('hidden');
}

function deleteVoter(id){
  if(confirm('Are you sure you want to delete this voter?')) {
    voters = voters.filter(v=>v.id!==id);
    renderTable();
  }
}

renderTable();
</script>
</body>
</html>