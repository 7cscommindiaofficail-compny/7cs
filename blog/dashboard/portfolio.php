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
<?php include_once './header-footer/header.php'; ?>

<?php
if (isset($_POST['submit'])) {
    include_once "./conn.php";

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);

    // Image Upload
    $image_name = basename($_FILES["image"]["name"]);
    $image_tmp = $_FILES["image"]["tmp_name"];
    $image_size = $_FILES["image"]["size"];
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $image_mime = mime_content_type($image_tmp);

    $allowed_extensions = ['webp', 'png'];
    $allowed_mimes = ['image/webp', 'image/png'];
    $max_file_size = 2 * 1024 * 1024; // 2 MB

    if (!in_array($image_ext, $allowed_extensions)) {
        echo "<script>alert('Only .webp and .png files are allowed.');</script>";
    } elseif (!in_array($image_mime, $allowed_mimes)) {
        echo "<script>alert('Invalid image file type.');</script>";
    } elseif ($image_size > $max_file_size) {
        echo "<script>alert('Image size should be less than 2MB.');</script>";
    } else {
        $upload_dir = "../../portfolio/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $unique_image = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $image_name);
        $image_path = $upload_dir . $unique_image;

        if (move_uploaded_file($image_tmp, $image_path)) {
            $sql = "INSERT INTO portfolio (title, description, image, slug) 
                    VALUES ('$title', '$description', '$image_path', '$slug')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Portfolio successfully submitted'); window.location.href='https://7cscommunication.com/blog/dashboard/portfolio.php';</script>";
            } else {
                echo "<script>alert('Database Error');</script>";
            }
        } else {
            echo "<script>alert('Failed to upload image');</script>";
        }
    }
}
?>

<div class="container pt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form action="" method="POST" enctype="multipart/form-data" onsubmit="return Myblog()">
                <div class="form-group">
                    <label>Enter Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Title">
                </div>
                <div class="form-group">
                    <textarea name="description" rows="10" id="description" class="form-control" placeholder="Write description here"></textarea>
                </div>
                <div class="form-group">
                    <label>Upload Image (.webp or .png)</label>
                    <input type="file" name="image" class="form-control" id="image" accept=".webp,.png">
                </div>
                <div class="form-group">
                    <label>Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" readonly>
                </div>
                <input type="submit" name="submit" class="btn btn-primary" value="Submit">
            </form>
        </div>
    </div>
</div>

<!-- JS Validation and Slug -->
<script>
    function Myblog() {
        var title = document.getElementById("title").value.trim();
        var description = CKEDITOR.instances.description.getData().trim();
        var image = document.getElementById("image").value.trim();

        if (title === "") {
            alert("Fill Title");
            return false;
        }
        if (description === "") {
            alert("Fill Description");
            return false;
        }
        if (image === "") {
            alert("Please upload an image");
            return false;
        }
        return true;
    }

    // Slug Generation with .php
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    titleInput.addEventListener('input', function () {
        let slug = titleInput.value.toLowerCase()
            .replace(/ /g, '-')           // Replace spaces with -
            .replace(/[^\w-]+/g, '')      // Remove non-word chars
            .replace(/--+/g, '-')         // Replace multiple - with single -
            .replace(/^-+|-+$/g, '');     // Trim - from start and end

        slugInput.value = slug + '.php'; // Add .php at the end
    });
</script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');
</script>

<?php include_once './header-footer/footer.php'; ?>

<?php
} else {
    header("Location: login.php");
    exit();
}
?>
