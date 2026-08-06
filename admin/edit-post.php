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
$post = null;

// Get post ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-posts.php");
    exit;
}

$post_id = (int)$_GET['id'];

// Fetch post data
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $post_id");
if (mysqli_num_rows($result) == 0) {
    header("Location: manage-posts.php?error=Post+not+found");
    exit;
}
$post = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $slug = isset($_POST['slug']) && !empty($_POST['slug']) 
        ? mysqli_real_escape_string($conn, $_POST['slug']) 
        : strtolower(str_replace([' ', '_', '&', '@', '#', '$', '%', '^', '*', '(', ')', '+', '=', '[', ']', '{', '}', '|', '\\', '/', '?', '<', '>', ',', '.', '!', '~', '`', '"', "'"], '-', $title));
    
    // Make slug unique if changed and already exists (excluding current post)
    $check_slug = mysqli_query($conn, "SELECT id FROM posts WHERE slug = '$slug' AND id != $post_id");
    if (mysqli_num_rows($check_slug) > 0) {
        $slug .= '-' . time();
    }
    
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description'] ?? '');
    $content = base64_decode($_POST['content']); // decode base64 HTML safely
    $content = mysqli_real_escape_string($conn, $content);

    $category_id = isset($_POST['category']) && !empty($_POST['category']) ? (int)$_POST['category'] : NULL;
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $author = mysqli_real_escape_string($conn, $_POST['author'] ?? $_SESSION['admin_user']);
    
    // Social media links
    $facebook_link = mysqli_real_escape_string($conn, $_POST['facebook_link'] ?? '');
    $twitter_link = mysqli_real_escape_string($conn, $_POST['twitter_link'] ?? '');
    $instagram_link = mysqli_real_escape_string($conn, $_POST['instagram_link'] ?? '');
    $linkedin_link = mysqli_real_escape_string($conn, $_POST['linkedin_link'] ?? '');

    // Create uploads directory if it doesn't exist
    if (!file_exists("../uploads")) {
        mkdir("../uploads", 0777, true);
    }

    // Keep existing images if not uploading new ones
    $thumbnail_image = $post['thumbnail_image'];
    $detail_image = $post['detail_image'];

    // Upload new thumbnail image if provided
    if (!empty($_FILES['thumbnail_image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['thumbnail_image']['type'], $allowed_types)) {
            // Delete old thumbnail if exists
            if ($thumbnail_image && file_exists("../uploads/" . $thumbnail_image)) {
                unlink("../uploads/" . $thumbnail_image);
            }
            $thumbnail_image = 'thumb_' . time() . '_' . basename($_FILES['thumbnail_image']['name']);
            if (!move_uploaded_file($_FILES['thumbnail_image']['tmp_name'], "../uploads/" . $thumbnail_image)) {
                $error_msg = "Failed to upload thumbnail image.";
            }
        } else {
            $error_msg = "Invalid thumbnail image type. Only JPG, PNG, GIF, and WebP are allowed.";
        }
    }

    // Upload new detail image if provided
    if (!empty($_FILES['detail_image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['detail_image']['type'], $allowed_types)) {
            // Delete old detail image if exists
            if ($detail_image && file_exists("../uploads/" . $detail_image)) {
                unlink("../uploads/" . $detail_image);
            }
            $detail_image = 'detail_' . time() . '_' . basename($_FILES['detail_image']['name']);
            if (!move_uploaded_file($_FILES['detail_image']['tmp_name'], "../uploads/" . $detail_image)) {
                $error_msg = "Failed to upload detail image.";
            }
        } else {
            $error_msg = "Invalid detail image type. Only JPG, PNG, GIF, and WebP are allowed.";
        }
    }

    if (empty($error_msg)) {
        $sql = "UPDATE posts SET 
                title = '$title', 
                slug = '$slug', 
                short_description = " . (!empty($short_description) ? "'$short_description'" : "NULL") . ", 
                content = '$content', 
                thumbnail_image = " . ($thumbnail_image ? "'$thumbnail_image'" : "NULL") . ", 
                detail_image = " . ($detail_image ? "'$detail_image'" : "NULL") . ", 
                category_id = " . ($category_id ? $category_id : "NULL") . ", 
                author = '$author', 
                facebook_link = " . (!empty($facebook_link) ? "'$facebook_link'" : "NULL") . ", 
                twitter_link = " . (!empty($twitter_link) ? "'$twitter_link'" : "NULL") . ", 
                instagram_link = " . (!empty($instagram_link) ? "'$instagram_link'" : "NULL") . ", 
                linkedin_link = " . (!empty($linkedin_link) ? "'$linkedin_link'" : "NULL") . ", 
                status = '$status',
                updated_at = CURRENT_TIMESTAMP
                WHERE id = $post_id";

        if (mysqli_query($conn, $sql)) {
            $success_msg = "Post updated successfully!";
            // Refresh post data
            $result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $post_id");
            $post = mysqli_fetch_assoc($result);
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
        }
    }
}

// Fetch categories if table exists
$categories = [];
$check_categories = mysqli_query($conn, "SHOW TABLES LIKE 'categories'");
if (mysqli_num_rows($check_categories) > 0) {
    $cat_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
    while ($row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Quill Editor CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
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
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .form-section h5 {
            color: #495057;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #dee2e6;
        }
        /* Quill Editor Styles */
        #editor-container {
            height: 400px;
            background: white;
            border-radius: 8px;
        }
        .ql-toolbar {
            background: #f8f9fa;
            border-radius: 8px 8px 0 0 !important;
        }
        .ql-container {
            border-radius: 0 0 8px 8px !important;
            font-size: 16px;
        }
        .current-image {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 10px;
            border: 2px solid #dee2e6;
        }
        .image-preview-box {
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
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
                <a href="manage-posts.php">
                    <i class="fas fa-list"></i>
                    <span>Manage Posts</span>
                </a>
                <a href="edit-post.php" class="active">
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
            <div class="main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-edit"></i> Edit Post #<?php echo $post['id']; ?></h2>
                    <div>
                        <a href="manage-posts.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Posts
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

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Basic Information -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-info-circle"></i> Basic Information</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-heading"></i> Post Title *</label>
                                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" placeholder="Enter post title" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-link"></i> Slug (URL) *</label>
                                            <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($post['slug']); ?>" placeholder="post-url-slug">
                                            <small class="text-muted">Leave empty to auto-generate from title</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-text-height"></i> Short Description</label>
                                            <textarea name="short_description" class="form-control" rows="3" placeholder="Brief description for listing pages (max 500 characters)" maxlength="500"><?php echo htmlspecialchars($post['short_description'] ?? ''); ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-user-edit"></i> Author Name *</label>
                                            <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($post['author']); ?>" required>
                                        </div>
                                    </div>

                                    <!-- Content Section -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-align-left"></i> Post Content</h5>
                                        <div class="mb-3">
                                            <!-- Quill Editor Container -->
                                            <div id="editor-container"></div>
                                            <!-- Hidden textarea to store content -->
                                            <textarea id="content" name="content" style="display:none;"><?php echo htmlspecialchars($post['content']); ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Social Media Links -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-share-alt"></i> Social Media Links (Optional)</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-facebook"></i> Facebook Link</label>
                                            <input type="url" name="facebook_link" class="form-control" value="<?php echo htmlspecialchars($post['facebook_link'] ?? ''); ?>" placeholder="https://facebook.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-twitter"></i> Twitter Link</label>
                                            <input type="url" name="twitter_link" class="form-control" value="<?php echo htmlspecialchars($post['twitter_link'] ?? ''); ?>" placeholder="https://twitter.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-instagram"></i> Instagram Link</label>
                                            <input type="url" name="instagram_link" class="form-control" value="<?php echo htmlspecialchars($post['instagram_link'] ?? ''); ?>" placeholder="https://instagram.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-linkedin"></i> LinkedIn Link</label>
                                            <input type="url" name="linkedin_link" class="form-control" value="<?php echo htmlspecialchars($post['linkedin_link'] ?? ''); ?>" placeholder="https://linkedin.com/...">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Images Section -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-images"></i> Images</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-image"></i> Thumbnail Image</label>
                                            <?php if (!empty($post['thumbnail_image'])): ?>
                                                <div class="image-preview-box">
                                                    <small class="text-muted">Current Image:</small>
                                                    <br>
                                                    <img src="../uploads/<?php echo htmlspecialchars($post['thumbnail_image']); ?>" 
                                                         alt="Current thumbnail" 
                                                         class="current-image">
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
                                            <small class="text-muted">Upload new image to replace (leave empty to keep current)</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-image"></i> Detail Image</label>
                                            <?php if (!empty($post['detail_image'])): ?>
                                                <div class="image-preview-box">
                                                    <small class="text-muted">Current Image:</small>
                                                    <br>
                                                    <img src="../uploads/<?php echo htmlspecialchars($post['detail_image']); ?>" 
                                                         alt="Current detail image" 
                                                         class="current-image">
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="detail_image" class="form-control" accept="image/*">
                                            <small class="text-muted">Upload new image to replace (leave empty to keep current)</small>
                                        </div>
                                    </div>

                                    <!-- Category & Status -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-cog"></i> Settings</h5>
                                        
                                        <?php if (!empty($categories)): ?>
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-folder"></i> Category</label>
                                            <select name="category" class="form-select">
                                                <option value="">Select Category</option>
                                                <?php foreach ($categories as $cat): ?>
                                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($cat['name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <?php endif; ?>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-toggle-on"></i> Status *</label>
                                            <select name="status" class="form-select" required>
                                                <option value="draft" <?php echo ($post['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                                <option value="published" <?php echo ($post['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                            </select>
                                        </div>

                                        <div class="alert alert-info">
                                            <small>
                                                <strong><i class="fas fa-clock"></i> Created:</strong><br>
                                                <?php echo date('M d, Y h:i A', strtotime($post['created_at'])); ?>
                                            </small>
                                            <br>
                                            <small>
                                                <strong><i class="fas fa-sync"></i> Updated:</strong><br>
                                                <?php echo date('M d, Y h:i A', strtotime($post['updated_at'])); ?>
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-save"></i> Update Post
                                        </button>
                                        <a href="manage-posts.php" class="btn btn-secondary">
                                            <i class="fas fa-list"></i> Back to All Posts
                                        </a>
                                        <a href="?id=<?php echo $post['id']; ?>" class="btn btn-outline-secondary">
                                            <i class="fas fa-undo"></i> Reset Changes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Quill Editor JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        // Initialize Quill editor
        var quill = new Quill('#editor-container', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    [{ 'font': [] }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'direction': 'rtl' }],
                    [{ 'align': [] }],
                    ['link', 'image', 'video'],
                    ['blockquote', 'code-block'],
                    ['clean']
                ]
            },
            placeholder: 'Write your amazing blog post here...'
        });

        // Load existing content into Quill editor
        var existingContent = document.querySelector('textarea[name=content]').value;
        if (existingContent) {
            quill.root.innerHTML = existingContent;
        }

        // Sync Quill content to hidden textarea before form submission
        var form = document.querySelector('form');
        
        form.addEventListener('submit', function(e) {
            // Get content from Quill editor
            var content = document.querySelector('textarea[name=content]');
            var htmlContent = quill.root.innerHTML;
            var textContent = quill.getText().trim();
            
            // Validate content is not empty
            if (textContent.length === 0 || htmlContent === '<p><br></p>') {
                e.preventDefault();
                alert('⚠️ Please write some content for your post!');
                return false;
            }
            
            // Set the content value
            content.value = btoa(unescape(encodeURIComponent(htmlContent)));
            
            console.log('Form submitting with updated content');
            return true;
        });

        // Debug: Log when form is ready
        console.log('Quill editor initialized with existing content!');
    </script>

    <!-- Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        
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
