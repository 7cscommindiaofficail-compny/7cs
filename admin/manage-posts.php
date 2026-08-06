<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "../conn.php"; 
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$success_msg = '';
$error_msg = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get images to delete files
    $get_image = mysqli_query($conn, "SELECT thumbnail_image, detail_image FROM posts WHERE id = $id");
    if ($row = mysqli_fetch_assoc($get_image)) {
        if (!empty($row['thumbnail_image']) && file_exists("../uploads/" . $row['thumbnail_image'])) {
            unlink("../uploads/" . $row['thumbnail_image']);
        }
        if (!empty($row['detail_image']) && file_exists("../uploads/" . $row['detail_image'])) {
            unlink("../uploads/" . $row['detail_image']);
        }
    }
    
    $delete_sql = "DELETE FROM posts WHERE id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        $success_msg = "Post deleted successfully!";
    } else {
        $error_msg = "Error deleting post: " . mysqli_error($conn);
    }
}

// Handle Status Update
if (isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $new_status = $_GET['status'] == 'published' ? 'draft' : 'published';
    
    $update_sql = "UPDATE posts SET status = '$new_status' WHERE id = $id";
    if (mysqli_query($conn, $update_sql)) {
        $success_msg = "Post status updated to $new_status!";
    } else {
        $error_msg = "Error updating status: " . mysqli_error($conn);
    }
}

// Fetch all posts
$posts_query = "SELECT * FROM posts ORDER BY created_at DESC";
$posts_result = mysqli_query($conn, $posts_query);

// Count stats
$total_posts = mysqli_num_rows($posts_result);
$published_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts WHERE status = 'published'"));
$draft_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts WHERE status = 'draft'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 10px;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar.collapsed {
            width: 70px;
        }
        .sidebar-header {
            text-align: center;
            padding: 20px 10px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
        .sidebar-header h4 {
            color: white;
            font-size: 1.2rem;
            margin: 0;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed .sidebar-header h4 {
            font-size: 0;
            opacity: 0;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.3);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .sidebar a i {
            min-width: 25px;
            font-size: 1.2rem;
            margin-right: 15px;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed a i {
            margin-right: 0;
        }
        .sidebar a span {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed a span {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        .toggle-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        .toggle-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            transition: all 0.3s ease;
        }
        .sidebar.collapsed ~ .main-content {
            margin-left: 70px;
        }
        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stats-card {
            border-left: 4px solid;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stats-card.total {
            border-left-color: #007bff;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stats-card.published {
            border-left-color: #28a745;
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            color: white;
        }
        .stats-card.draft {
            border-left-color: #ffc107;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .stats-label {
            font-size: 1rem;
            opacity: 0.9;
        }
        .post-table {
            background: white;
        }
        .post-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-published {
            background: #d4edda;
            color: #155724;
        }
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        .action-btn {
            margin: 2px;
            padding: 5px 10px;
            font-size: 0.85rem;
        }
        .post-title-cell {
            max-width: 300px;
        }
        .post-content-preview {
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <!-- Toggle Button -->
    <button class="toggle-btn" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h4><i class="fas fa-user-shield"></i> Admin</h4>
                </div>
                <a href="dashboard.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="add-post.php">
                    <i class="fas fa-plus"></i>
                    <span>Add Post</span>
                </a>
                <a href="manage-posts.php" class="active">
                    <i class="fas fa-list"></i>
                    <span>Manage Posts</span>
                </a>
                <a href="edit-post.php">
                    <i class="fas fa-edit"></i>
                    <span>Edit Post</span>
                </a>
                <li><a href="admin-contacts.php" class=""><i class="fas fa-envelope"></i><span>Contact Forms</span></a></li>
                <a href="../index.php" target="_blank">
                    <i class="fas fa-globe"></i>
                    <span>View Site</span>
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-list-ul"></i> Manage Posts</h2>
                    <div>
                        <a href="add-post.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Post
                        </a>
                        <span class="text-muted ms-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
                    </div>
                </div>

                <?php if ($success_msg): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error_msg): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stats-card total">
                            <div class="stats-number"><?php echo $total_posts; ?></div>
                            <div class="stats-label"><i class="fas fa-file-alt"></i> Total Posts</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card published">
                            <div class="stats-number"><?php echo $published_count; ?></div>
                            <div class="stats-label"><i class="fas fa-check-circle"></i> Published</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card draft">
                            <div class="stats-number"><?php echo $draft_count; ?></div>
                            <div class="stats-label"><i class="fas fa-edit"></i> Drafts</div>
                        </div>
                    </div>
                </div>

                <!-- Posts Table -->
                <div class="card">
                    <div class="card-body p-0">
                        <?php if ($total_posts > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover post-table mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="5%">ID</th>
                                            <th width="10%">Images</th>
                                            <th width="20%">Title & Slug</th>
                                            <th width="15%">Short Description</th>
                                            <th width="10%">Author</th>
                                            <th width="8%">Status</th>
                                            <th width="10%">Social Links</th>
                                            <th width="12%">Date</th>
                                            <th width="10%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        mysqli_data_seek($posts_result, 0);
                                        while($post = mysqli_fetch_assoc($posts_result)): 
                                        ?>
                                            <tr>
                                                <td><strong>#<?php echo $post['id']; ?></strong></td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <?php if (!empty($post['thumbnail_image'])): ?>
                                                            <img src="../uploads/<?php echo htmlspecialchars($post['thumbnail_image']); ?>" 
                                                                 alt="Thumbnail" 
                                                                 class="post-image"
                                                                 style="width: 40px; height: 40px;"
                                                                 title="Thumbnail"
                                                                 onerror="this.src='https://via.placeholder.com/40x40?text=T'">
                                                        <?php endif; ?>
                                                        <?php if (!empty($post['detail_image'])): ?>
                                                            <img src="../uploads/<?php echo htmlspecialchars($post['detail_image']); ?>" 
                                                                 alt="Detail" 
                                                                 class="post-image"
                                                                 style="width: 40px; height: 40px;"
                                                                 title="Detail Image"
                                                                 onerror="this.src='https://via.placeholder.com/40x40?text=D'">
                                                        <?php endif; ?>
                                                        <?php if (empty($post['thumbnail_image']) && empty($post['detail_image'])): ?>
                                                            <img src="https://via.placeholder.com/80x80?text=No+Image" 
                                                                 alt="No image" 
                                                                 class="post-image">
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="post-title-cell">
                                                    <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-link"></i> <?php echo htmlspecialchars($post['slug']); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="post-content-preview" style="max-width: 200px;">
                                                        <?php echo htmlspecialchars(substr($post['short_description'] ?? '', 0, 80)); ?>
                                                        <?php if (strlen($post['short_description'] ?? '') > 80) echo '...'; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <i class="fas fa-user"></i> 
                                                    <?php echo htmlspecialchars($post['author'] ?? 'Unknown'); ?>
                                                </td>
                                                <td>
                                                    <span class="status-badge status-<?php echo $post['status']; ?>">
                                                        <?php echo ucfirst($post['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div style="font-size: 1.2rem;">
                                                        <?php if (!empty($post['facebook_link'])): ?>
                                                            <a href="<?php echo htmlspecialchars($post['facebook_link']); ?>" target="_blank" title="Facebook">
                                                                <i class="fab fa-facebook text-primary"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if (!empty($post['twitter_link'])): ?>
                                                            <a href="<?php echo htmlspecialchars($post['twitter_link']); ?>" target="_blank" title="Twitter">
                                                                <i class="fab fa-twitter text-info"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if (!empty($post['instagram_link'])): ?>
                                                            <a href="<?php echo htmlspecialchars($post['instagram_link']); ?>" target="_blank" title="Instagram">
                                                                <i class="fab fa-instagram text-danger"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if (!empty($post['linkedin_link'])): ?>
                                                            <a href="<?php echo htmlspecialchars($post['linkedin_link']); ?>" target="_blank" title="LinkedIn">
                                                                <i class="fab fa-linkedin text-primary"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if (empty($post['facebook_link']) && empty($post['twitter_link']) && empty($post['instagram_link']) && empty($post['linkedin_link'])): ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <small>
                                                        <i class="fas fa-calendar"></i>
                                                        <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <a href="edit-post.php?id=<?php echo $post['id']; ?>" 
                                                       class="btn btn-sm btn-info action-btn"
                                                       title="Edit Post">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?toggle_status=<?php echo $post['id']; ?>&status=<?php echo $post['status']; ?>" 
                                                       class="btn btn-sm btn-warning action-btn"
                                                       title="Toggle Status">
                                                        <i class="fas fa-toggle-on"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $post['id']; ?>" 
                                                       class="btn btn-sm btn-danger action-btn"
                                                       onclick="return confirm('Are you sure you want to delete this post?')"
                                                       title="Delete Post">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>No Posts Yet</h3>
                                <p>Start creating your first post!</p>
                                <a href="add-post.php" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus"></i> Create Your First Post
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        
        // Load saved state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }
        
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
    </script>
</body>
</html>
