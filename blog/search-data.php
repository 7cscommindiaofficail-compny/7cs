<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    include_once("../conn.php");

    $title = mysqli_real_escape_string($conn, $title);
    $sql = "SELECT title, slug FROM blogsection WHERE title LIKE '%$title%' LIMIT 10";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $url = "https://7cscommunication.com/blog/" . urlencode($row['slug']);
            $safe_title = htmlspecialchars($row['title']);
            echo "<a class='blog-link' href='$url' target='_blank'><p>$safe_title</p></a>";
        }
    } else {
        echo "<p>No results found</p>";
    }
}
?>
