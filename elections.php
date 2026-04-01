<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Election Management - Voting System</title>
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
            <a href="elections.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sm font-medium text-white">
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
        <h2 class="text-2xl font-bold text-gray-800">Election Management</h2>
        <p class="text-sm text-gray-500">Create, schedule, and manage elections</p>
      </div>
      <button onclick="openModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i data-lucide="plus" class="w-4 h-4"></i> New Election
      </button>
    </div>
  </header>

  <div class="p-8">

    <div class="mb-6 flex gap-2">
      <button onclick="setFilter('all')" id="filter-all" class="px-4 py-2 rounded-lg text-sm font-medium bg-indigo-600 text-white">All</button>
      <button onclick="setFilter('draft')" id="filter-draft" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Draft</button>
      <button onclick="setFilter('active')" id="filter-active" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Active</button>
      <button onclick="setFilter('closed')" id="filter-closed" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Closed</button>
      <button onclick="setFilter('archived')" id="filter-archived" class="px-4 py-2 rounded-lg text-sm font-medium bg-white text-gray-600 hover:bg-gray-50">Archived</button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
      <table class="w-full" id="elections-table">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Election</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dates</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Voting Method</th>
            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200" id="elections-body">

        </tbody>
      </table>
    </div>
  </div>
</main>
</div>

<div id="electionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
  <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 max-h-screen overflow-y-auto">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Create New Election</h3>
      <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <form id="electionForm" class="p-6 space-y-4" onsubmit="saveElection(event)">
      <input type="hidden" id="edit-id">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Election Title</label>
        <input type="text" id="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea id="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"></textarea>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
          <input type="datetime-local" id="start_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
          <input type="datetime-local" id="end_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select id="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="draft">Draft</option>
            <option value="active">Active</option>
            <option value="closed">Closed</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Voting Method</label>
          <select id="voting_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="plurality">Plurality (First Past The Post)</option>
            <option value="ranked_choice">Ranked Choice (RCV)</option>
            <option value="approval">Approval Voting</option>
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

let elections = [
  {id:1, title:'Presidential Election', description:'Election for President', start_date:'2026-04-01T08:00', end_date:'2026-04-03T18:00', status:'active', voting_method:'plurality'},
  {id:2, title:'Student Council', description:'Election for student council members', start_date:'2026-04-05T09:00', end_date:'2026-04-06T16:00', status:'draft', voting_method:'approval'},
];

let currentFilter = 'all';

function statusClass(status){
  switch(status){
    case 'active': return 'bg-green-100 text-green-800';
    case 'draft': return 'bg-gray-100 text-gray-800';
    case 'closed': return 'bg-red-100 text-red-800';
    case 'archived': return 'bg-blue-100 text-blue-800';
  }
}

function capitalize(str){ return str.charAt(0).toUpperCase()+str.slice(1); }

function renderTable() {
  const tbody = document.getElementById('elections-body');
  tbody.innerHTML = '';
  const filtered = elections.filter(e => currentFilter==='all'||e.status===currentFilter);
  filtered.forEach(e => {
    const tr = document.createElement('tr');
    tr.classList.add('hover:bg-gray-50');
    tr.innerHTML = `
      <td class="px-6 py-4">
        <div class="text-sm font-medium text-gray-900">${e.title}</div>
        <div class="text-sm text-gray-500 truncate max-w-xs">${e.description}</div>
      </td>
      <td class="px-6 py-4 whitespace-nowrap">
        <div class="text-sm text-gray-900">${new Date(e.start_date).toLocaleDateString()} - ${new Date(e.end_date).toLocaleDateString()}</div>
      </td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">${e.voting_method.replace('_',' ')}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 py-1 rounded-full text-xs font-medium ${statusClass(e.status)}">${capitalize(e.status)}</span>
      </td>
      <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
        <div class="flex justify-end gap-2">
          <button onclick="editElection(${e.id})" class="text-blue-600 hover:text-blue-900"><i data-lucide="edit" class="w-4 h-4"></i></button>
          <button onclick="deleteElection(${e.id})" class="text-red-600 hover:text-red-900"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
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
  document.getElementById('modal-title').textContent = 'Create New Election';
  document.getElementById('electionForm').reset();
  document.getElementById('edit-id').value = '';
  document.getElementById('electionModal').classList.remove('hidden');
}

function closeModal(){
  document.getElementById('electionModal').classList.add('hidden');
}

function saveElection(event){
  event.preventDefault();
  const id = document.getElementById('edit-id').value;
  const newElection = {
    id: id ? parseInt(id) : Date.now(),
    title: document.getElementById('title').value,
    description: document.getElementById('description').value,
    start_date: document.getElementById('start_date').value,
    end_date: document.getElementById('end_date').value,
    status: document.getElementById('status').value,
    voting_method: document.getElementById('voting_method').value,
  };
  if(id){
    elections = elections.map(e=>e.id==id?newElection:e);
  } else {
    elections.push(newElection);
  }
  closeModal();
  renderTable();
}

function editElection(id){
  const e = elections.find(e=>e.id===id);
  if(!e) return;
  document.getElementById('modal-title').textContent = 'Edit Election';
  document.getElementById('edit-id').value = e.id;
  document.getElementById('title').value = e.title;
  document.getElementById('description').value = e.description;
  document.getElementById('start_date').value = e.start_date;
  document.getElementById('end_date').value = e.end_date;
  document.getElementById('status').value = e.status;
  document.getElementById('voting_method').value = e.voting_method;
  document.getElementById('electionModal').classList.remove('hidden');
}

function deleteElection(id){
  if(confirm('Are you sure you want to delete this election?')) {
    elections = elections.filter(e=>e.id!==id);
    renderTable();
  }
}

renderTable();
</script>
</body>
</html>