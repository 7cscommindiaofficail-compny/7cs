<?php
session_start();
$login = false;
$email = "";

if (isset($_SESSION["login"]) && $_SESSION["login"] === true) {
  $login = true;
  $email = $_SESSION["email"];
}

if ($login === true) {
  
?>

<?php include_once './header-footer/header.php';?>

<?php
function generateSlug($string) {
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug . '.php'; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include_once "./conn.php";

    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $categories = mysqli_real_escape_string($conn, $_POST["categories"]);
    $tags = mysqli_real_escape_string($conn, $_POST["tags"]);

    date_default_timezone_set("Asia/Kolkata");
    $date = date("Y-m-d");

    // Slug generation function (make sure it's defined somewhere)
    $slug = generateSlug($title);

    // Check slug duplication
    $check_slug = mysqli_query($conn, "SELECT * FROM blogsection WHERE slug = '$slug'");
    if (mysqli_num_rows($check_slug) > 0) {
        $slug = $slug . '-' . time();
    }

    // Image validation
    $image_tmp = $_FILES["image"]["tmp_name"];
    $image_name = basename($_FILES["image"]["name"]);
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $allowed_image = ['webp', 'png'];

    if (!in_array($image_ext, $allowed_image)) {
        die("Only .webp and .png extensions are allowed.");
    }

    $image_upload_dir = __DIR__ . "../blog/blog_image/";
    if (!file_exists($image_upload_dir)) {
        mkdir($image_upload_dir, 0777, true);
    }

    $unique_image_name = uniqid("img_") . "." . $image_ext;
    $image_path = $image_upload_dir . $unique_image_name;
    $relative_image_path = "blog/blog_image/" . $unique_image_name;

    if (!move_uploaded_file($image_tmp, $image_path)) {
        die("Image upload failed.");
    }

    // Insert into database
    $sql = "INSERT INTO blogsection (title, description, image, slug, categories, tags, date) 
            VALUES ('$title', '$description', '$relative_image_path', '$slug', '$categories', '$tags', '$date')";


    if (!mysqli_query($conn, $sql)) {
        die("Database error: " . mysqli_error($conn));
    }

    $php_dir = dirname(__DIR__) . "/blog/";
    $php_file_path = $php_dir . $slug;

    $page_content = <<<HTML
<?php
\$title = "$title";
\$date = "$date";
\$image = "$relative_image_path";
\$description = <<<DESC
$description
DESC;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
    <link rel="shortcut icon" href="../images/favicon/insignia.png" type="image/x-icon" sizes="32x32">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
    
	<meta name="keywords" content="IT, Technology, online bussines, Ecommerce, Shop,Digital Marketing">
	
	<meta name="description" content="Andeo - Hosting Service HTML5 Template for all kinds of IT, Technology, online bussines, Ecommerce, Shop,website ,Digital Marketing">
      	
    <title><?php echo \$title; ?></title>
    <!-- Main style sheet -->
	<link rel="stylesheet" type="text/css" href="https://7cscommunication.com/css/style.css" media="all">
	<!-- responsive style sheet -->
	<link rel="stylesheet" type="text/css" href="https://7cscommunication.com/css/responsive.css" media="all">
	<link href="https://7cscommunication.com/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/fontawesome-all.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/owl.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/flaticon.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/linoor-icons-2.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/animate.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/jquery-ui.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/hover.css" rel="stylesheet">
    <link href="https://7cscommunication.com/css/custom-animate.css" rel="stylesheet">
    <link rel="stylesheet" href="https://7cscommunication.com/css/jarallax.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        h1 {
            font-size: 48px;
            line-height: 64px;
        }
        .preloader
        {
            display:none;
        }
    </style>
</head>
<body>
            <?php include_once '../header.php'; ?>
            
            <div class="top-aside tran3s wow fadeInUp">
				<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTop">
					<div class="offcanvas-header">
						<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
					</div>
					<div class="offcanvas-body">
						<div class="search-wrap">
							<form>
								<input type="text" class="main-search-input" placeholder="Search Your Keyword...">
							</form>
						</div>
					</div>
				</div>
			</div>
            
            <?php include_once "../sidenavbar.php"; ?>
            
            
            <div class="banner-about tran5s wow fadeInUp" style="background: linear-gradient(90deg, #7B7B7B 0%, rgba(84, 81, 81, 0.73) 23.44%, rgba(27, 25, 25, 0.00) 100%), url('../images/banner/blog-image.webp') center center no-repeat;">
                <div class="container pt-286 pb-170 md-pt-150 md-pb-90">
                    <div class="row d-flex align-items-center">
                        <div class="text-center">
                            <h2 class="h2 mb-20 md-mb-10 position-relative">Our Recent Blog</h2>
                            <p class=""><a href="#" class="">Home - Blog</a></p>
                        </div>
                    </div>
                </div>
            </div>
            
            
              <div class="container py-5">
                <div class="row">
                    <div class="col-lg-8">
                        <h1><?php echo \$title; ?></h1>
                        <p><strong>Date:</strong> <?php echo \$date; ?></p>
                        <img src="https://7cscommunication.com/blog/<?php echo \$image; ?>" class="img-fluid mb-3" alt="Blog Image">
                        <div>
                          <p><?php echo nl2br(\$description); ?></p>
                        </div>
                    </div>
                        <div class="col-lg-4">
                            <?php include_once "https://7cscommunication.com/blog/searchbar-for-all-blog.php"; ?>
                        </div>
                    </div>
                </div>
   
   
            
   <?php include_once '../footer.php'; ?>
            
    <button class="scroll-top">
            <i class="bi bi-arrow-up-short"></i>
    </button>
            
    <script src="https://7cscommunication.com/blog/vendor/jquery.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/circle-progress.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/slick/slick.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.counterup.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.sidebar.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/jquery.waypoints.min.js"></script>
    <script src="https://7cscommunication.com/blog/js/jquery.magnific-popup.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/nice-select/jquery.nice-select.min.js"></script>
    <script src="https://7cscommunication.com/blog/vendor/wow.min.js"></script>
    
    <script src="https://7cscommunication.com/blog/js/theme.js"></script>
 
            
</body>
</html>
HTML;

    file_put_contents($php_file_path, $page_content);

    $blog_url = "https://7cscommunication.com/blog/blog/" . $slug;
    echo "<div class='alert alert-success'>
            Blog created successfully!<br>
            <a href='$blog_url' target='_blank'>View Blog Post</a>
          </div>";
}
?>
<style>
    .tags-input {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #ccc;
        padding: 5px;
        min-height: 40px;
        cursor: text;
      }
      .tags-input input {
        border: none;
        outline: none;
        flex: 1;
        padding: 5px;
      }
      .tag {
        background: #007bff;
        color: white;
        padding: 5px 10px;
        margin: 3px;
        border-radius: 3px;
        display: flex;
        align-items: center;
      }
      .tag .remove {
        margin-left: 5px;
        cursor: pointer;
      }
</style>

<div class="container pt-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data" onsubmit="return Myblog()">
        <div class="form-group">
          <label>Enter Title</label>
          <input type="text" name="title" id="title" class="form-control" placeholder="Title" required>
        </div>
        <div class="form-group">
          <textarea name="description" id="description" rows="10" class="form-control" placeholder="Write description here" required></textarea>
        </div>
        <div class="form-group">
          <label>Upload Image (.webp or .png)</label>
          <input type="file" name="image" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Slug (auto-generated)</label>
          <input type="text" id="slug" class="form-control" readonly>
        </div>
          <div class="form-group">
              <select name="categories" class="form-control">
                  <option value="">Select</option>
                  <option value="Lorem Ipsum">Lorem Ipsum</option>
                  <option value="Information Technology">Information Technology</option>
              </select>
          </div>
          <div class="form-group">
              <label>Tags:</label>
              <div id="tags-container" class="tags-input">
                  <input type="text" id="tags-input" class="form-control" placeholder="Tags" />
              </div>
              <input type="hidden" name="tags" id="tags-hidden" />
          </div>
        <input type="submit" name="submit" class="btn btn-primary" value="Submit">
      </form>
    </div>
  </div>
</div>

<script>
  const tagsInput = document.getElementById('tags-input');
  const tagsContainer = document.getElementById('tags-container');
  const hiddenInput = document.getElementById('tags-hidden');
  let tags = [];

  tagsInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ',') {
      e.preventDefault();
      const tag = tagsInput.value.trim();
      if (tag && !tags.includes(tag)) {
        tags.push(tag);
        renderTags();
        tagsInput.value = '';
      }
    } else if (e.key === 'Backspace' && tagsInput.value === '') {
      tags.pop();
      renderTags();
    }
  });

  function renderTags() {
    tagsContainer.querySelectorAll('.tag').forEach(tag => tag.remove());
    tags.forEach(tag => {
      const tagEl = document.createElement('span');
      tagEl.className = 'tag';
      tagEl.innerHTML = `${tag} <span class="remove">&times;</span>`;
      tagEl.querySelector('.remove').onclick = () => {
        tags = tags.filter(t => t !== tag);
        renderTags();
      };
      tagsContainer.insertBefore(tagEl, tagsInput);
    });
    hiddenInput.value = tags.join(',');
  }
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const titleInput = document.getElementById('title');
  const slugInput = document.getElementById('slug');

  titleInput.addEventListener('input', function () {
    let slug = titleInput.value
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
    slugInput.value = slug + '.php';
  });
});
</script>

<script>
    function Myblog(){
        var title=document.getElementById("title").value;
        var description=document.getElementById("description").value;
        if(title==="")
        {
            alert("Fill Title");
            return false;
        }
        if(description==="")
        {
            alert("Fill Description");
            return false;
        }
        return true;
    }
</script>



<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
  CKEDITOR.replace('description');
</script>

<?php include_once './header-footer/footer.php';?>

<?php
} else {
  header("Location: login.php");
  exit();
}
?>
