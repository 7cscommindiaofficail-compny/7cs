<?php
require "../conn.php";
session_start();

// Login check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$admin_user = $_SESSION['admin_user'];

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%' OR subject LIKE '%$search%'" : '';

// CSV Export (must be before HTML output)
if (isset($_GET['export'])) {
    $export_result = mysqli_query($conn, "SELECT * FROM contactus $where ORDER BY created_at DESC");
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contacts_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Date']);
    while ($row = mysqli_fetch_assoc($export_result)) { fputcsv($out, $row); }
    fclose($out);
    exit;
}

// Pagination
$limit = 10;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM contactus $where");
$total_row    = mysqli_fetch_assoc($total_result);
$total        = $total_row['total'];
$total_pages  = ceil($total / $limit);

$result = mysqli_query($conn, "SELECT * FROM contactus $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$today  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM contactus WHERE DATE(created_at) = CURDATE()"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submissions - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #667eea; --sidebar-w: 250px; --sidebar-col: 70px; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f8f9fa; overflow-x:hidden; }

        /* ── Sidebar ── */
        .sidebar {
            position:fixed; left:0; top:0; height:100vh;
            width:var(--sidebar-w); background:#343a40;
            transition:all .3s; z-index:1000;
            overflow-y:auto; overflow-x:hidden;
        }
        .sidebar.collapsed { width:var(--sidebar-col); }
        .sidebar-header {
            padding:20px; background:#212529;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:10;
        }
        .sidebar.collapsed .sidebar-header { justify-content:center; }
        .sidebar-brand { color:#fff; font-size:1.2rem; font-weight:600; display:flex; align-items:center; gap:10px; white-space:nowrap; }
        .sidebar.collapsed .sidebar-brand span { display:none; }
        .toggle-btn { background:none; border:none; color:#fff; font-size:1.2rem; cursor:pointer; padding:5px 10px; border-radius:5px; transition:.3s; }
        .toggle-btn:hover { background:#495057; }
        .sidebar.collapsed .toggle-btn { margin:0 auto; }
        .sidebar-menu { list-style:none; padding:20px 0; }
        .sidebar-menu li { margin:5px 0; }
        .sidebar-menu a { display:flex; align-items:center; padding:12px 20px; color:#adb5bd; text-decoration:none; transition:.3s; gap:15px; white-space:nowrap; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background:#495057; color:#fff; }
        .sidebar-menu a i { font-size:1.2rem; width:25px; text-align:center; }
        .sidebar.collapsed .sidebar-menu a { justify-content:center; padding:12px 10px; }
        .sidebar.collapsed .sidebar-menu a span { display:none; }

        /* ── Main ── */
        .main-content { margin-left:var(--sidebar-w); transition:.3s; min-height:100vh; padding:30px; }
        .main-content.expanded { margin-left:var(--sidebar-col); }

        .top-header {
            background:#fff; padding:20px 30px; border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.05); margin-bottom:30px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .page-title { font-size:1.6rem; font-weight:600; color:#343a40; display:flex; align-items:center; gap:10px; }
        .user-info { display:flex; align-items:center; gap:8px; color:#6c757d; font-size:.9rem; }

        /* Stats */
        .stats-container { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:24px; }
        .stat-card {
            background:#fff; padding:22px; border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
            display:flex; align-items:center; gap:18px; transition:.3s;
        }
        .stat-card:hover { transform:translateY(-4px); box-shadow:0 6px 20px rgba(0,0,0,.1); }
        .stat-icon { width:56px; height:56px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; color:#fff; flex-shrink:0; }
        .stat-icon.blue  { background:linear-gradient(135deg,#667eea,#764ba2); }
        .stat-icon.green { background:linear-gradient(135deg,#56ab2f,#a8e063); }
        .stat-icon.pink  { background:linear-gradient(135deg,#f093fb,#f5576c); }
        .stat-info h3 { font-size:1.9rem; font-weight:700; color:#343a40; }
        .stat-info p  { margin:0; color:#6c757d; font-size:.85rem; }

        /* Toolbar */
        .toolbar {
            background:#fff; padding:14px 18px; border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,.05); margin-bottom:18px;
            display:flex; align-items:center; gap:10px; flex-wrap:wrap;
        }
        .search-wrap { flex:1; min-width:220px; position:relative; }
        .search-wrap i { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:#adb5bd; }
        .search-wrap input {
            width:100%; border:1px solid #dee2e6; border-radius:8px;
            padding:9px 13px 9px 36px; font-family:'Inter',sans-serif;
            font-size:14px; outline:none; transition:.2s; color:#343a40;
        }
        .search-wrap input:focus { border-color:var(--primary); }
        .export-btn {
            background:linear-gradient(135deg,#667eea,#764ba2); color:#fff;
            border:none; padding:9px 18px; border-radius:8px;
            font-size:13px; font-weight:500; cursor:pointer;
            text-decoration:none; display:inline-flex; align-items:center; gap:7px; transition:.3s;
        }
        .export-btn:hover { transform:translateY(-2px); box-shadow:0 4px 14px rgba(102,126,234,.4); color:#fff; }
        .clear-btn {
            background:#f8f9fa; color:#6c757d; border:1px solid #dee2e6;
            padding:9px 14px; border-radius:8px; font-size:13px;
            text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:.2s;
        }
        .clear-btn:hover { background:#e9ecef; color:#343a40; }

        /* Table */
        .table-card { background:#fff; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.05); overflow:hidden; }
        .table-responsive { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead th { background:#343a40; color:#fff; font-weight:600; padding:14px 16px; font-size:12px; text-align:left; white-space:nowrap; }
        tbody tr { cursor:pointer; transition:background .15s; }
        tbody tr:hover { background:#f8f9fa; }
        tbody td { padding:13px 16px; font-size:14px; border-bottom:1px solid #f1f3f5; vertical-align:middle; }
        tr:last-child td { border-bottom:none; }

        .id-badge { background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; padding:3px 11px; border-radius:20px; font-size:12px; font-weight:600; }
        .name-cell { font-weight:500; color:#343a40; }
        .email-cell { color:#667eea; font-size:13px; }
        .phone-cell { color:#6c757d; font-size:13px; white-space:nowrap; }
        .subject-cell { font-weight:500; color:#343a40; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .message-cell { color:#6c757d; font-size:13px; max-width:220px; }
        .message-preview { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .date-cell { color:#adb5bd; font-size:12px; white-space:nowrap; line-height:1.6; }

        /* Empty */
        .empty-state { text-align:center; padding:70px 20px; color:#6c757d; }
        .empty-state i { font-size:3.5rem; opacity:.15; display:block; margin-bottom:16px; }

        /* Pagination */
        .pag-wrap { display:flex; align-items:center; justify-content:space-between; padding:14px 18px; border-top:1px solid #f1f3f5; flex-wrap:wrap; gap:10px; }
        .pag-info { font-size:13px; color:#6c757d; }
        .pag-links { display:flex; gap:5px; }
        .pag-links a, .pag-links span { display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:7px; font-size:13px; font-weight:500; text-decoration:none; transition:.15s; }
        .pag-links a { background:#f8f9fa; color:#343a40; border:1px solid #dee2e6; }
        .pag-links a:hover { background:#667eea; color:#fff; border-color:#667eea; }
        .pag-links span.active { background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; }
        .pag-links span.dots { color:#adb5bd; background:none; border:none; }

        /* Modal */
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(4px); z-index:2000; align-items:center; justify-content:center; padding:24px; }
        .modal-overlay.open { display:flex; }
        .modal-box { background:#fff; border-radius:16px; max-width:560px; width:100%; padding:30px; position:relative; box-shadow:0 20px 60px rgba(0,0,0,.15); animation:slideUp .25s ease; }
        @keyframes slideUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
        .modal-close { position:absolute; top:14px; right:14px; background:#f8f9fa; border:1px solid #dee2e6; color:#6c757d; border-radius:8px; width:30px; height:30px; cursor:pointer; font-size:15px; display:flex; align-items:center; justify-content:center; transition:.15s; }
        .modal-close:hover { background:#e9ecef; color:#343a40; }
        .modal-box h2 { font-size:1.2rem; font-weight:700; color:#343a40; margin-bottom:18px; padding-right:36px; }
        .modal-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px; }
        .modal-field label { display:block; font-size:10px; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:#adb5bd; margin-bottom:5px; }
        .modal-field .val { font-size:14px; color:#343a40; background:#f8f9fa; border:1px solid #dee2e6; border-radius:8px; padding:10px 13px; line-height:1.5; }
        .modal-field .val.email-v { color:#667eea; }
        .modal-field .val.msg { white-space:pre-wrap; }
        hr.divider { border:none; border-top:1px solid #f1f3f5; margin:14px 0; }

        @media(max-width:768px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.mobile-open { transform:translateX(0); }
            .main-content { margin-left:0; }
            .modal-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <i class="fas fa-user-shield"></i>
            <span>Admin Panel</span>
        </div>
        <button class="toggle-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
        <li><a href="add-post.php"><i class="fas fa-plus"></i><span>Add Post</span></a></li>
        <li><a href="manage-posts.php"><i class="fas fa-list"></i><span>Manage Posts</span></a></li>
        <li><a href="edit-post.php"><i class="fas fa-edit"></i><span>Edit Post</span></a></li>
        <li><a href="admin-contacts.php" class="active"><i class="fas fa-envelope"></i><span>Contact Forms</span></a></li>
        <li><a href="../index.php" target="_blank"><i class="fas fa-globe"></i><span>View Site</span></a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
    </ul>
</div>

<!-- Main -->
<div class="main-content" id="mainContent">

    <div class="top-header">
        <div class="page-title">
            <i class="fas fa-envelope" style="color:var(--primary)"></i>
            Contact Submissions
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle fa-lg"></i>
            Welcome, <strong><?= htmlspecialchars($admin_user) ?></strong>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-envelope"></i></div>
            <div class="stat-info"><h3><?= $total ?></h3><p>Total Submissions</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-info"><h3><?= $today['c'] ?></h3><p>Received Today</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pink"><i class="fas fa-copy"></i></div>
            <div class="stat-info"><h3><?= $total_pages ?: 1 ?></h3><p>Total Pages</p></div>
        </div>
    </div>

    <div class="toolbar">
        <form class="search-wrap" method="GET" style="margin:0">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search name, email, phone, subject…" value="<?= htmlspecialchars($search) ?>">
        </form>
        <?php if ($search): ?>
            <a href="admin-contacts.php" class="clear-btn"><i class="fas fa-times"></i> Clear</a>
        <?php endif; ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['export'=>1])) ?>" class="export-btn">
            <i class="fas fa-download"></i> Export CSV
        </a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr onclick="openModal(<?= htmlspecialchars(json_encode($row)) ?>)">
                        <td><span class="id-badge">#<?= $row['id'] ?></span></td>
                        <td class="name-cell"><?= htmlspecialchars($row['name']) ?></td>
                        <td class="email-cell"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="phone-cell"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="subject-cell"><?= htmlspecialchars($row['subject']) ?></td>
                        <td class="message-cell"><div class="message-preview"><?= htmlspecialchars($row['message']) ?></div></td>
                        <td class="date-cell"><?= date('d M Y', strtotime($row['created_at'])) ?><br><?= date('h:i A', strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h5><?= $search ? 'No results found' : 'No submissions yet' ?></h5>
                <p style="font-size:13px"><?= $search ? 'Try a different search term.' : 'Contact form submissions will appear here.' ?></p>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pag-wrap">
            <span class="pag-info">Showing <?= $offset+1 ?>–<?= min($offset+$limit,$total) ?> of <?= $total ?> entries</span>
            <div class="pag-links">
                <?php if ($page > 1): ?>
                    <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>">‹</a>
                <?php endif; ?>
                <?php for ($i=1; $i<=$total_pages; $i++):
                    if ($i==$page): ?><span class="active"><?= $i ?></span>
                    <?php elseif ($i==1||$i==$total_pages||abs($i-$page)<=1): ?>
                        <a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>"><?= $i ?></a>
                    <?php elseif (abs($i-$page)==2): ?><span class="dots">…</span>
                    <?php endif;
                endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>">›</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modal" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <h2 id="modal-subject">—</h2>
        <hr class="divider">
        <div class="modal-grid">
            <div class="modal-field"><label>Name</label><div class="val" id="modal-name">—</div></div>
            <div class="modal-field"><label>Phone</label><div class="val" id="modal-phone">—</div></div>
        </div>
        <div class="modal-field" style="margin-bottom:12px"><label>Email</label><div class="val email-v" id="modal-email">—</div></div>
        <div class="modal-field" style="margin-bottom:12px"><label>Message</label><div class="val msg" id="modal-message">—</div></div>
        <div class="modal-field"><label>Submitted on</label><div class="val" id="modal-date">—</div></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.getElementById('mainContent').classList.toggle('expanded');
    localStorage.setItem('sidebarCollapsed', document.getElementById('sidebar').classList.contains('collapsed'));
}
window.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        document.getElementById('sidebar').classList.add('collapsed');
        document.getElementById('mainContent').classList.add('expanded');
    }
});
function openModal(row) {
    document.getElementById('modal-subject').textContent = row.subject   || '—';
    document.getElementById('modal-name').textContent    = row.name      || '—';
    document.getElementById('modal-phone').textContent   = row.phone     || '—';
    document.getElementById('modal-email').textContent   = row.email     || '—';
    document.getElementById('modal-message').textContent = row.message   || '—';
    document.getElementById('modal-date').textContent    = row.created_at|| '—';
    document.getElementById('modal').classList.add('open');
}
function closeModal() { document.getElementById('modal').classList.remove('open'); }
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>