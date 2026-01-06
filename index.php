<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) { 
    header('Location: login.php'); 
    exit; 
}
$currentUser = $_SESSION['user'];
$isAdmin = $currentUser['role'] === 'Admin';
$isMechanic = $currentUser['role'] === 'Mechanic';
$isUser = $currentUser['role'] === 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {font-family:Arial,sans-serif;max-width:980px;margin:20px auto;padding:5px;background:#f4f4f4;}
        .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
        .btn{padding:8px 12px;border:none;border-radius:5px;cursor:pointer;margin-right:8px;}
        .btn-primary{background:#28a745;color:#fff}.btn-primary:hover{background:#218838}
        .btn-secondary{background:#6c757d;color:#fff}.btn-secondary:hover{background:#5a6268}
        .btn-danger{background:#dc3545;color:#fff}.btn-danger:hover{background:#c82333}
        .stats-grid{display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap;}
        .stat-card{background:#fff;padding:12px;border-radius:5px;text-align:center;flex:1;min-width:100px;}
        .stat-number{font-size:22px;font-weight:bold;}
        .controls{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px;align-items:center;}
        .search-box{padding:8px;border:1px solid #ccc;border-radius:5px;width:180px;}
        .filter-select{padding:8px;border:1px solid #ccc;border-radius:5px;}
        .export-group{display:flex;gap:8px;align-items:center;}
        .table-container{width:100%;overflow-x:auto;}
        .jobs-table{width:100%;border-collapse:collapse;background:#fff;table-layout:fixed;}
        .jobs-table th,.jobs-table td{padding:8px 4px;border:1px solid #ddd;text-align:left;font-size:12px;word-wrap:break-word;overflow-wrap:break-word;}
        .jobs-table th{background:#2c3e50;color:#fff;font-weight:bold;}
        
        .jobs-table tbody tr:nth-child(odd)  {background:#e4eff7;}
        .jobs-table tbody tr:nth-child(even) {background:#fad2d8;}

        .btn-sm{padding:6px 10px;font-size:11px;min-width:60px;}
        .jobs-table th:nth-child(1),.jobs-table td:nth-child(1){width:85px;}
        .jobs-table th:nth-child(2),.jobs-table td:nth-child(2){width:65px;}
        .jobs-table th:nth-child(3),.jobs-table td:nth-child(3){width:110px;}
        .jobs-table th:nth-child(4),.jobs-table td:nth-child(4){width:65px;}
        .jobs-table th:nth-child(5),.jobs-table td:nth-child(5){width:50px;}
        .jobs-table th:nth-child(6),.jobs-table td:nth-child(6){width:75px;}
        .jobs-table th:nth-child(7),.jobs-table td:nth-child(7){width:75px;}
        .jobs-table th:nth-child(8),.jobs-table td:nth-child(8){width:65px;}
        .jobs-table th:nth-child(9),.jobs-table td:nth-child(9){width:70px;}
        .jobs-table th:nth-child(10),.jobs-table td:nth-child(10){width:90px;}
        .jobs-table th:nth-child(11),.jobs-table td:nth-child(11){width:110px;text-align:center;}
        .action-buttons{display:flex;flex-direction:column;gap:4px;width:100%;align-items:center;}
        .modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;justify-content:center;align-items:center;}
        .modal-content{background:#fff;padding:20px;border-radius:10px;max-width:90%;max-height:90vh;overflow:auto;position:relative;}
        .close{position:absolute;top:10px;right:15px;font-size:28px;cursor:pointer;color:#aaa;}
        .close:hover{color:#000;}
        .form-group{margin-bottom:15px;}
        .form-label{display:block;margin-bottom:5px;font-weight:bold;}
        .form-input{width:100%;padding:8px;border:1px solid #ccc;border-radius:5px;box-sizing:border-box;}
        .form-textarea{min-height:100px;resize:vertical;}
        .spinner{text-align:center;padding:20px;font-size:18px;}

        .autocomplete-wrapper{position:relative;}
        .suggestions{
            position:absolute;top:100%;left:0;right:0;background:#fff;
            border:1px solid #ccc;border-top:none;border-radius:0 0 8px 8px;
            max-height:200px;overflow-y:auto;z-index:1000;
            box-shadow:0 4px 10px rgba(0,0,0,0.15);display:none;
        }
        .suggestion-item{padding:10px 15px;cursor:pointer;}
        .suggestion-item:hover,.suggestion-item.active{background:#e3f2fd;font-weight:bold;}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Maintenance Dashboard</h2>
        <div>
            <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?> (<?php echo htmlspecialchars($currentUser['role']); ?>)</span>
            <button class="btn btn-secondary" onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number" id="pendingCount">0</div>Pending</div>
        <div class="stat-card"><div class="stat-number" id="ongoingCount">0</div>Ongoing</div>
        <div class="stat-card"><div class="stat-number" id="majorCount">0</div>Major Problem</div>
        <div class="stat-card"><div class="stat-number" id="completedCount">0</div>Completed</div>
    </div>

    <div class="controls">
        <button class="btn btn-primary" onclick="openJobModal()">+ Add Job</button>
        <?php if ($isAdmin): ?>
            <button class="btn btn-primary" onclick="window.location.href='add_user.php'">Add User</button>
        <?php endif; ?>
        <div class="export-group">
            <select id="exportStatus" class="filter-select">
                <option value="">Select Status to Export</option>
                <option value="All">All</option>
                <option value="Pending">Pending</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Major Problem">Major Problem</option>
                <option value="Completed">Completed</option>
            </select>
            <button class="btn btn-primary" onclick="exportJobs()">Export</button>
        </div>
        <?php if ($isAdmin): ?>
            <a href="backup.php" class="btn btn-primary">Backup DB</a>
            <a href="restore.php" class="btn btn-primary">Restore DB</a>
        <?php endif; ?>
        <input type="text" class="search-box" id="searchInput" placeholder="Search jobs..." oninput="loadJobs()">
        <select class="filter-select" id="statusFilter" onchange="loadJobs()">
            <option value="All">All Active</option>
            <option value="Pending">Pending</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Major Problem">Major Problem</option>
            <option value="Completed">Completed</option>
        </select>

        <button class="btn btn-primary" onclick="openDateModal()">Change Date</button>
        <button class="btn btn-primary" onclick="openGraphModal()">View Graph</button>
        <span id="dateLabel" style="margin-left:10px;font-weight:bold;">Date: <?php echo date('M j, Y'); ?></span>
    </div>

    <div class="spinner" id="spinner">Loading jobs...</div>

    <div class="table-container">
        <table class="jobs-table">
            <thead>
                <tr>
                    <th>Start Date</th><th>Plate</th><th>Problem</th><th>Status</th>
                    <th>Allotted</th><th>Planned</th><th>Actual</th>
                    <th>Ops</th><th>Purchasing</th><th>Remarks</th><th>Actions</th>
                </tr>
            </thead>
            <tbody id="jobsTableBody"></tbody>
        </table>
    </div>

    <!-- JOB MODAL -->
    <div id="jobModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeJobModal()">x</span>
            <h2 id="modalTitle">Add New Job</h2>
            <form id="jobForm">
                <input type="hidden" id="jobId">
                <div class="form-group" style="<?php echo $isAdmin ? '' : 'display:none'; ?>">
                    <label class="form-label">Start Date & Time</label>
                    <input type="datetime-local" class="form-input" id="startDateTime">
                </div>
                <div class="form-group" style="<?php echo $isAdmin ? '' : 'display:none'; ?>">
                    <label class="form-label">Plate Number</label>
                    <input type="text" class="form-input" id="plateNumber">
                </div>
                <div class="form-group" style="<?php echo $isAdmin || $isMechanic ? '' : 'display:none'; ?>">
                    <label class="form-label">Problem Description (separate with comma)</label>
                    <textarea class="form-input form-textarea" id="problemDescription" placeholder="oil, wheel bearing, light"></textarea>
                </div>
                <div class="form-group" style="<?php echo $isAdmin || $isMechanic ? '' : 'display:none'; ?>">
                    <label class="form-label">Status</label>
                    <select class="form-input" id="jobStatus">
                        <option value="Pending">Pending</option>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Major Problem">Major Problem</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group" style="<?php echo $isAdmin ? '' : 'display:none'; ?>">
                    <label class="form-label">Days Allotted</label>
                    <input type="number" class="form-input" id="allottedDays" min="1">
                </div>
                <div class="form-group" style="<?php echo $isAdmin ? '' : 'display:none'; ?>">
                    <label class="form-label">Planned Finish Date</label>
                    <input type="date" class="form-input" id="plannedFinishDate">
                </div>
                <div class="form-group" style="<?php echo $isAdmin ? '' : 'display:none'; ?>">
                    <label class="form-label">Actual Finish Date</label>
                    <input type="date" class="form-input" id="actualFinishDate">
                </div>
                <div class="form-group" style="<?php echo $isAdmin || $isUser ? '' : 'display:none'; ?>">
                    <label class="form-label">Ops Section</label>
                    <input type="text" class="form-input" id="opsSection">
                </div>
                <div class="form-group" style="<?php echo $isAdmin || $isUser ? '' : 'display:none'; ?>">
                    <label class="form-label">Purchasing Section</label>
                    <input type="text" class="form-input" id="purchasingSection">
                </div>
                <div class="form-group" style="<?php echo $isAdmin || $isUser ? '' : 'display:none'; ?>">
                    <label class="form-label">Remarks</label>
                    <textarea class="form-input form-textarea" id="remarks"></textarea>
                </div>
                <div class="class-group">
                    <button type="submit" class="btn btn-primary">Save Job</button>
                    <button type="button" class="btn btn-secondary" onclick="closeJobModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DATE MODAL -->
    <div id="dateModal" class="modal">
        <div class="modal-content" style="width:350px;">
            <span class="close" onclick="document.getElementById('dateModal').style.display='none'">x</span>
            <h3>Select Date</h3>
            <input type="date" id="dateInput" class="form-input" value="<?php echo date('Y-m-d'); ?>">
            <br><br>
            <button class="btn btn-primary" onclick="applyDateFilter()">Apply</button>
            <button class="btn btn-secondary" onclick="document.getElementById('dateModal').style.display='none'">Cancel</button>
        </div>
    </div>

    <!-- GRAPH MODAL -->
    <div id="graphModal" class="modal">
        <div class="modal-content" style="max-width:1100px;width:95%;">
            <span class="close" onclick="document.getElementById('graphModal').style.display='none'">x</span>
            <h3 style="color:#2c3e50;margin-bottom:20px;">Problem Analysis Report</h3>
            
            <div style="margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <label style="font-weight:bold;">View:</label>
                <select id="graphViewType" onchange="updateGraphControls()" style="padding:8px;border-radius:5px;">
                    <option value="month">Monthly</option>
                    <option value="week">Weekly</option>
                </select>

                <span id="monthControls">
                    <label style="font-weight:bold;margin-left:15px;">Month:</label>
                    <input type="month" id="monthInput" value="<?php echo date('Y-m'); ?>" style="padding:8px;border-radius:5px;">
                </span>

                <span id="weekControls" style="display:none;">
                    <label style="font-weight:bold;margin-left:15px;">Week:</label>
                    <input type="week" id="weekInput" value="<?php echo date('Y'); ?>-W<?php echo sprintf('%02d', date('W')); ?>" style="padding:8px;border-radius:5px;">
                </span>

                <button class="btn btn-primary" onclick="loadGraph()" style="margin-left:15px;">Generate</button>
            </div>

            <div style="background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                <canvas id="problemChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
let selectedDate = '<?php echo date("Y-m-d"); ?>';
let currentChart = null;
let allProblems = [];

async function loadProblemList() {
    try {
        const [y, m] = '<?php echo date("Y-m"); ?>'.split('-');
        const res = await fetch(`get_problem_stats.php?year=${y}&month=${m}`);
        const data = await res.json();
        allProblems = [...new Set(Object.keys(data).map(p => p.trim()))];
    } catch(e) { allProblems = []; }
}

function formatDateTime(d) {
    if (!d) return '-';
    return new Date(d).toLocaleString('en-PH', { timeZone: 'Asia/Manila' });
}

function exportJobs() {
    const status = document.getElementById('exportStatus').value;
    if (!status) return alert('Please select a status');
    window.location.href = status === 'All' ? 'export.php' : `export.php?status=${status}`;
}

function closeJobModal() { document.getElementById('jobModal').style.display = 'none'; }

function setupAutocomplete() {
    const textarea = document.getElementById('problemDescription');
    if (!textarea) return;

    if (textarea.closest('.autocomplete-wrapper')) {
        textarea.closest('.autocomplete-wrapper').remove();
    }

    const wrapper = document.createElement('div');
    wrapper.className = 'autocomplete-wrapper';
    wrapper.style.position = 'relative';
    textarea.parentNode.insertBefore(wrapper, textarea);
    wrapper.appendChild(textarea);

    const suggestions = document.createElement('div');
    suggestions.className = 'suggestions';
    wrapper.appendChild(suggestions);

    let activeIndex = -1;

    function show(matches) {
        if (!matches.length) { suggestions.style.display = 'none'; return; }
        suggestions.innerHTML = matches.map((item,i) => 
            `<div class="suggestion-item ${i===activeIndex?'active':''}">${item}</div>`
        ).join('');
        suggestions.style.display = 'block';
        activeIndex = 0;
    }

    function insert(text) {
        let val = textarea.value;
        let pos = textarea.selectionStart;
        let before = val.substring(0, pos);
        let lastComma = before.lastIndexOf(',');
        let start = lastComma === -1 ? 0 : lastComma + 1;
        let prefix = val.substring(0, start);
        let suffix = val.substring(pos);

        if (prefix && !prefix.endsWith(' ')) prefix += ' ';
        if (suffix && !suffix.startsWith(' ')) suffix = ' ' + suffix;

        textarea.value = prefix + text + ', ' + suffix.trimStart();
        
        let newPos = prefix.length + text.length + 2;
        textarea.focus();
        textarea.setSelectionRange(newPos, newPos);
        
        suggestions.style.display = 'none';
        activeIndex = -1;
    }

    textarea.addEventListener('input', () => {
        let pos = textarea.selectionStart;
        let before = textarea.value.substring(0, pos);
        let lastComma = before.lastIndexOf(',');
        let term = lastComma === -1 ? before.trim() : before.substring(lastComma + 1).trim();
        
        if (term.length < 2) {
            suggestions.style.display = 'none';
            return;
        }

        let matches = allProblems
            .filter(p => p.toLowerCase().includes(term.toLowerCase()))
            .slice(0, 8);
        show(matches);
    });

    textarea.addEventListener('keydown', e => {
        if (suggestions.style.display === 'block') {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % suggestions.children.length;
                show(Array.from(suggestions.children).map(el => el.textContent));
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = activeIndex <= 0 ? suggestions.children.length - 1 : activeIndex - 1;
                show(Array.from(suggestions.children).map(el => el.textContent));
            } else if (e.key === 'Enter' || e.key === 'Tab') {
                e.preventDefault();
                if (activeIndex >= 0) insert(suggestions.children[activeIndex].textContent);
            } else if (e.key === 'Escape') {
                suggestions.style.display = 'none';
            }
        }
    });

    suggestions.addEventListener('click', e => {
        if (e.target.classList.contains('suggestion-item')) {
            insert(e.target.textContent);
        }
    });

    document.addEventListener('click', e => {
        if (!wrapper.contains(e.target)) suggestions.style.display = 'none';
    });
}

function openJobModal(id = null) {
    document.getElementById('modalTitle').textContent = id ? 'Edit Job' : 'Add New Job';
    document.getElementById('jobForm').reset();
    document.getElementById('jobId').value = id || '';
    if (!id) document.getElementById('startDateTime').value = new Date().toISOString().slice(0,16);
    document.getElementById('jobModal').style.display = 'flex';
    setupAutocomplete();

    if (id) {
        fetch('get_job.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id})})
        .then(r=>r.json()).then(res => {
            if (!res.success) return alert('Job not found');
            const j = res.job;
            if (<?php echo $isAdmin ? 'true' : 'false'; ?>) {
                document.getElementById('startDateTime').value = j.start_datetime?.slice(0,16) || '';
                document.getElementById('plateNumber').value = j.plate || '';
                document.getElementById('allottedDays').value = j.allotted_days || '';
                document.getElementById('plannedFinishDate').value = j.planned_finish_date || '';
                document.getElementById('actualFinishDate').value = j.actual_finish_date || '';
            }
            if (<?php echo $isAdmin || $isMechanic ? 'true' : 'false'; ?>) {
                document.getElementById('problemDescription').value = j.problem || '';
                document.getElementById('jobStatus').value = j.status || 'Pending';
            }
            if (<?php echo $isAdmin || $isUser ? 'true' : 'false'; ?>) {
                document.getElementById('opsSection').value = j.ops_section || '';
                document.getElementById('purchasingSection').value = j.purchasing_section || '';
                document.getElementById('remarks').value = j.remarks || '';
            }
            setupAutocomplete();
        });
    }
}

document.getElementById('jobForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const data = {
        id: document.getElementById('jobId').value || null,
        start_datetime: document.getElementById('startDateTime')?.value,
        plate: document.getElementById('plateNumber')?.value,
        problem: document.getElementById('problemDescription')?.value,
        status: document.getElementById('jobStatus')?.value,
        allotted_days: document.getElementById('allottedDays')?.value,
        planned_finish_date: document.getElementById('plannedFinishDate')?.value,
        actual_finish_date: document.getElementById('actualFinishDate')?.value,
        ops_section: document.getElementById('opsSection')?.value,
        purchasing_section: document.getElementById('purchasingSection')?.value,
        remarks: document.getElementById('remarks')?.value,
        last_updated_by: '<?php echo addslashes($currentUser['name']); ?>'
    };
    fetch('save_job.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(data)})
    .then(r=>r.json()).then(res => {
        if (res.success) { 
            closeJobModal(); 
            loadJobs();
            loadProblemList();
        } else alert('Error: ' + (res.error || 'Unknown'));
    });
});

function deleteJob(id) {
    if (!confirm('Delete this job permanently?')) return;
    fetch('delete_job.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({id})})
    .then(r=>r.json()).then(res => { if(res.success) loadJobs(); });
}

function openDateModal() { document.getElementById('dateModal').style.display = 'flex'; }
function applyDateFilter() {
    selectedDate = document.getElementById('dateInput').value;
    document.getElementById('dateLabel').textContent = 'Date: ' + new Date(selectedDate).toLocaleDateString('en-US', {month:'short',day:'numeric',year:'numeric'});
    document.getElementById('dateModal').style.display = 'none';
    loadJobs();
}

function updateGraphControls() {
    const type = document.getElementById('graphViewType').value;
    document.getElementById('monthControls').style.display = type === 'month' ? 'block' : 'none';
    document.getElementById('weekControls').style.display = type === 'week' ? 'block' : 'none';
}

function loadGraph() {
    const type = document.getElementById('graphViewType').value;
    let url = '', title = '';

    if (type === 'month') {
        const [y,m] = document.getElementById('monthInput').value.split('-');
        url = `get_problem_stats.php?year=${y}&month=${m}`;
        title = `Problem Distribution — ${new Date(y, m-1).toLocaleDateString('en-US', {month:'long', year:'numeric'})}`;
    } else {
        const val = document.getElementById('weekInput').value;
        const [y,w] = val.split('-W');
        url = `get_problem_stats.php?year=${y}&week=${w}`;
        const start = new Date(y, 0, (w-1)*7 + 1);
        const end = new Date(start); end.setDate(start.getDate() + 6);
        title = `Problem Distribution — Week ${w}, ${y} (${start.toLocaleDateString()} - ${end.toLocaleDateString()})`;
    }

    fetch(url).then(r=>r.json()).then(data => {
        if (currentChart) currentChart.destroy();
        const labels = Object.keys(data);
        const values = Object.values(data);

        labels.forEach(l => {
            const clean = l.trim();
            if (!allProblems.includes(clean)) allProblems.push(clean);
        });

        currentChart = new Chart(document.getElementById('problemChart'), {
            type: 'bar',
            data: { labels, datasets: [{ label: 'Count', data: values, backgroundColor: '#28a745', borderColor: '#1e7e34', borderWidth: 2, borderRadius: 6 }] },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { title: { display: true, text: title, font: {size:18, weight:'bold'} }, legendend: {display:false} },
                scales: {
                    x: { beginAtZero: true, ticks: {stepSize:1} },
                    y: { ticks: { font: {weight:'bold', size:13}, color:'#2c3e50' } }
                }
            }
        });
    });
}

function openGraphModal() {
    document.getElementById('graphModal').style.display = 'flex';
    updateGraphControls();
    loadGraph();
}

function logout() { if (confirm('Logout?')) window.location.href = 'logout.php'; }

window.onclick = e => {
    ['jobModal','dateModal','graphModal'].forEach(id => {
        if (e.target === document.getElementById(id)) document.getElementById(id).style.display = 'none';
    });
};

function loadJobs() {
    document.getElementById('spinner').style.display = 'block';
    const statusFilter = document.getElementById('statusFilter').value;
    const search = document.getElementById('searchInput').value.toLowerCase();
    const url = selectedDate ? `get_jobs.php?date=${selectedDate}` : 'get_jobs.php';

    fetch(url).then(r=>r.json()).then(allJobs => {
        let jobsToShow = allJobs;
        if (statusFilter === 'Completed') jobsToShow = allJobs.filter(j=>j.status==='Completed');
        else if (statusFilter !== 'All') jobsToShow = allJobs.filter(j=>j.status===statusFilter);
        else jobsToShow = allJobs.filter(j=>j.status!=='Completed');

        const filtered = jobsToShow.filter(j=>
            !search || (j.plate?.toLowerCase().includes(search)) || (j.problem?.toLowerCase().includes(search))
        );

        document.getElementById('jobsTableBody').innerHTML = filtered.map(job=>`
            <tr>
                <td>${formatDateTime(job.start_datetime)}</td>
                <td>${job.plate||'-'}</td>
                <td>${job.problem||'-'}</td>
                <td>${job.status||'-'}</td>
                <td>${job.allotted_days||'-'}</td>
                <td>${job.planned_finish_date||'-'}</td>
                <td>${job.actual_finish_date||'-'}</td>
                <td>${job.ops_section||'-'}</td>
                <td>${job.purchasing_section||'-'}</td>
                <td>${job.remarks||'-'}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" onclick="openJobModal(${job.id})">Edit</button>
                        <?php if ($isAdmin): ?>
                            <button class="btn btn-danger btn-sm" onclick="deleteJob(${job.id})">Delete</button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        `).join('') || '<tr><td colspan="11" style="text-align:center;">No jobs found</td></tr>';

        const counts = {Pending:0,Ongoing:0,'Major Problem':0,Completed:0};
        allJobs.forEach(j=>counts[j.status]=(counts[j.status]||0)+1);
        document.getElementById('pendingCount').textContent = counts.Pending;
        document.getElementById('ongoingCount').textContent = counts.Ongoing;
        document.getElementById('majorCount').textContent = counts['Major Problem'];
        document.getElementById('completedCount').textContent = counts.Completed;

        document.getElementById('spinner').style.display = 'none';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    loadJobs();
    loadProblemList();
});
</script>
</body>
</html>