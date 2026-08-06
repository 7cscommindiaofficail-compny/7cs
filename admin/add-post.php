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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $slug = isset($_POST['slug']) && !empty($_POST['slug']) 
        ? $_POST['slug']
        : strtolower(str_replace([' ', '_', '&', '@', '#', '$', '%', '^', '*', '(', ')', '+', '=', '[', ']', '{', '}', '|', '\\', '/', '?', '<', '>', ',', '.', '!', '~', '`', '"', "'"], '-', $title));
    
    // Clean slug
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Make slug unique by adding timestamp if it already exists
    $check_slug = mysqli_query($conn, "SELECT id FROM posts WHERE slug = '" . mysqli_real_escape_string($conn, $slug) . "'");
    if (mysqli_num_rows($check_slug) > 0) {
        $slug .= '-' . time();
    }
    
    $short_description = $_POST['short_description'] ?? '';
    $content = base64_decode($_POST['content']);   // Don't escape here, prepared statement will handle it
    $category_id = isset($_POST['category']) && !empty($_POST['category']) ? (int)$_POST['category'] : NULL;
    $status = $_POST['status'];
    $author = $_POST['author'] ?? $_SESSION['admin_user'];
    
    // Social media links
    $facebook_link = $_POST['facebook_link'] ?? '';
    $twitter_link = $_POST['twitter_link'] ?? '';
    $instagram_link = $_POST['instagram_link'] ?? '';
    $linkedin_link = $_POST['linkedin_link'] ?? '';

    // Create uploads directory if it doesn't exist
    if (!file_exists("../uploads")) {
        mkdir("../uploads", 0777, true);
    }

    // Upload thumbnail image
    $thumbnail_image = null;
    if (!empty($_FILES['thumbnail_image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['thumbnail_image']['type'], $allowed_types)) {
            $thumbnail_image = 'thumb_' . time() . '_' . basename($_FILES['thumbnail_image']['name']);
            if (!move_uploaded_file($_FILES['thumbnail_image']['tmp_name'], "../uploads/" . $thumbnail_image)) {
                $error_msg = "Failed to upload thumbnail image.";
            }
        } else {
            $error_msg = "Invalid thumbnail image type. Only JPG, PNG, GIF, and WebP are allowed.";
        }
    }

    // Upload detail image
    $detail_image = null;
    if (!empty($_FILES['detail_image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['detail_image']['type'], $allowed_types)) {
            $detail_image = 'detail_' . time() . '_' . basename($_FILES['detail_image']['name']);
            if (!move_uploaded_file($_FILES['detail_image']['tmp_name'], "../uploads/" . $detail_image)) {
                $error_msg = "Failed to upload detail image.";
            }
        } else {
            $error_msg = "Invalid detail image type. Only JPG, PNG, GIF, and WebP are allowed.";
        }
    }

    if (empty($error_msg)) {
        // Check if posts table exists, if not create it
        $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'posts'");
        if (mysqli_num_rows($check_table) == 0) {
            $create_posts = "CREATE TABLE `posts` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `title` VARCHAR(255) NOT NULL,
                `slug` VARCHAR(255) NOT NULL UNIQUE,
                `short_description` VARCHAR(500) DEFAULT NULL,
                `content` TEXT NOT NULL,
                `thumbnail_image` VARCHAR(255) DEFAULT NULL,
                `detail_image` VARCHAR(255) DEFAULT NULL,
                `category_id` INT(11) DEFAULT NULL,
                `author` VARCHAR(100) DEFAULT NULL,
                `facebook_link` VARCHAR(255) DEFAULT NULL,
                `twitter_link` VARCHAR(255) DEFAULT NULL,
                `instagram_link` VARCHAR(255) DEFAULT NULL,
                `linkedin_link` VARCHAR(255) DEFAULT NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                `status` ENUM('draft','published') DEFAULT 'draft',
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
            mysqli_query($conn, $create_posts);
        }

        // Use prepared statement to prevent SQL injection and handle special characters
        $stmt = $conn->prepare("INSERT INTO posts (title, slug, short_description, content, thumbnail_image, detail_image, category_id, author, facebook_link, twitter_link, instagram_link, linkedin_link, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssssssissssss", 
            $title, 
            $slug, 
            $short_description, 
            $content, 
            $thumbnail_image, 
            $detail_image, 
            $category_id, 
            $author, 
            $facebook_link, 
            $twitter_link, 
            $instagram_link, 
            $linkedin_link, 
            $status
        );

        if ($stmt->execute()) {
            $success_msg = "Post added successfully!";
            // Clear form
            $_POST = array();
        } else {
            $error_msg = "Error: " . $stmt->error;
        }
        
        $stmt->close();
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
    <title>Add New Post - Admin Panel</title>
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
        .sidebar.collapsed ~ .toggle-btn {
            left: 20px;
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
                <a href="add-post.php" class="active">
                    <i class="fas fa-plus"></i>
                    <span>Add Post</span>
                </a>
                <a href="manage-posts.php">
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
                    <h2><i class="fas fa-plus-circle"></i> Add New Post</h2>
                    <span class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></span>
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
                                            <input type="text" name="title" class="form-control" placeholder="Enter post title" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-link"></i> Slug (URL) *</label>
                                            <input type="text" name="slug" class="form-control" placeholder="post-url-slug (auto-generated if empty)">
                                            <small class="text-muted">Leave empty to auto-generate from title</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-text-height"></i> Short Description</label>
                                            <textarea name="short_description" class="form-control" rows="3" placeholder="Brief description for listing pages (max 500 characters)" maxlength="500"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-user-edit"></i> Author Name *</label>
                                            <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($_SESSION['admin_user']); ?>" required>
                                        </div>
                                    </div>

                                    <!-- Content Section -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-align-left"></i> Post Content</h5>
                                        <div class="mb-3">
                                            <!-- Quill Editor Container -->
                                            <div id="editor-container"></div>
                                            <!-- Hidden textarea to store content -->
                                            <textarea id="content" name="content" style="display:none;"></textarea>
                                        </div>
                                    </div>

                                    <!-- Social Media Links -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-share-alt"></i> Social Media Links (Optional)</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-facebook"></i> Facebook Link</label>
                                            <input type="url" name="facebook_link" class="form-control" placeholder="https://facebook.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-twitter"></i> Twitter Link</label>
                                            <input type="url" name="twitter_link" class="form-control" placeholder="https://twitter.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-instagram"></i> Instagram Link</label>
                                            <input type="url" name="instagram_link" class="form-control" placeholder="https://instagram.com/...">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fab fa-linkedin"></i> LinkedIn Link</label>
                                            <input type="url" name="linkedin_link" class="form-control" placeholder="https://linkedin.com/...">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Images Section -->
                                    <div class="form-section">
                                        <h5><i class="fas fa-images"></i> Images</h5>
                                        
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-image"></i> Thumbnail Image</label>
                                            <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
                                            <small class="text-muted">For blog listing pages</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-image"></i> Detail Image</label>
                                            <input type="file" name="detail_image" class="form-control" accept="image/*">
                                            <small class="text-muted">For blog detail page header</small>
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
                                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <?php endif; ?>

                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-toggle-on"></i> Status *</label>
                                            <select name="status" class="form-select" required>
                                                <option value="draft">Draft</option>
                                                <option value="published">Published</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save"></i> Publish Post
                                        </button>
                                        <a href="manage-posts.php" class="btn btn-secondary">
                                            <i class="fas fa-list"></i> View All Posts
                                        </a>
                                        <a href="dashboard.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-times"></i> Cancel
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

        // Sync Quill content to hidden textarea before form submission
        var form = document.querySelector('form');
        
        // Remove the required attribute from hidden textarea to avoid browser validation
        document.querySelector('textarea[name=content]').removeAttribute('required');
        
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
            
            console.log('Form submitting with content:', htmlContent.substring(0, 100) + '...');
            return true;
        });

        // Debug: Log when form is ready
        console.log('Quill editor initialized successfully!');
    </script>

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