<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "../conn.php";

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header("Location: /blog.php");
    exit;
}

/* ===============================
   GET CURRENT POST BY SLUG
=================================*/
$stmt = $conn->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();
$stmt->close();

if (!$post) {
    header("Location: /blog.php");
    exit;
}

/* ===============================
   GET RELATED POSTS
=================================*/
$related_posts = [];

if (!empty($post['category_id'])) {
    $stmt2 = $conn->prepare("
        SELECT * FROM posts
        WHERE category_id = ?
        AND id != ?
        AND status = 'published'
        ORDER BY created_at DESC
        LIMIT 3
    ");
    $stmt2->bind_param("ii", $post['category_id'], $post['id']);
    $stmt2->execute();
    $related_result = $stmt2->get_result();
    while ($row = $related_result->fetch_assoc()) {
        $related_posts[] = $row;
    }
    $stmt2->close();
}

if (count($related_posts) === 0) {
    $stmt3 = $conn->prepare("
        SELECT * FROM posts
        WHERE id != ?
        AND status = 'published'
        ORDER BY created_at DESC
        LIMIT 3
    ");
    $stmt3->bind_param("i", $post['id']);
    $stmt3->execute();
    $latest_result = $stmt3->get_result();
    while ($row = $latest_result->fetch_assoc()) {
        $related_posts[] = $row;
    }
    $stmt3->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

    <title><?php echo htmlspecialchars($post['title']); ?> | 7CS Communication Pvt. Ltd.</title>
    <meta name="description" content="<?php echo htmlspecialchars($post['short_description'] ?? substr(strip_tags($post['content']), 0, 160)); ?>">

    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Teko:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/fontawesome-all.css" rel="stylesheet">
    <link href="/css/owl.css" rel="stylesheet">
    <link href="/css/flaticon.css" rel="stylesheet">
    <link href="/css/linoor-icons-2.css" rel="stylesheet">
    <link href="/css/animate.css" rel="stylesheet">
    <link href="/css/jquery-ui.css" rel="stylesheet">
    <link href="/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="/css/hover.css" rel="stylesheet">
    <link href="/css/custom-animate.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/jarallax.css">
    <link href="/css/style.css" rel="stylesheet">
    <link href="/css/rtl.css" rel="stylesheet">
    <link href="/css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" id="jssDefault" href="/css/colors/color-default.css">
    <link rel="shortcut icon" href="/signiya.png" type="image/x-icon">
    <link rel="icon" href="/top-logo.webp" type="image/x-icon">

    <style>
        /* ── Reading progress bar ── */
        #reading-progress {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: #e9ecef;
            z-index: 9999;
        }
        #reading-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #f5b800, #e6a800);
            transition: width 75ms linear;
        }

        /* ── Page layout ── */
        .blog-detail-section {
            padding: 40px 0 80px;
            background: #fff;
            font-family: 'Rubik', sans-serif;
        }

        .blog-layout {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 60px;
            align-items: start;
        }

        /* ── Main article column ── */
        .article-main {}

        /* ── Tag pill ── */
        .tag-pill {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #92680a;
            background: #fffbeb;
            border: 1px solid #f5d060;
            border-radius: 999px;
            padding: 4px 14px;
            margin-right: 6px;
            margin-bottom: 6px;
        }

        .article-tags {
            margin-bottom: 22px;
        }

        /* ── Title & subtitle ── */
        .article-title {
            font-size: clamp(1.9rem, 4vw, 2.9rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #111;
            margin-bottom: 18px;
        }

        .article-subtitle {
            font-size: 1.15rem;
            color: #6b7280;
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 28px;
        }

        /* ── Meta bar (author + date + read time) ── */
        .article-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 0;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 44px;
        }

        .article-meta-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .author-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fde68a;
        }

        .author-avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fef3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: #92680a;
            border: 2px solid #fde68a;
            flex-shrink: 0;
        }

        .author-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #111;
            line-height: 1.3;
        }

        .author-date {
            font-size: 0.78rem;
            color: #9ca3af;
            margin-top: 2px;
        }

        .article-read-time {
            font-size: 0.8rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ── Hero image (full-width banner) ── */
        .blog-hero-banner {
            position: relative;
            width: 100%;
            height: 520px;
            overflow: hidden;
            margin-bottom: 0;
            margin-top: 100px;   /* pull up behind fixed header */
            display: block;
            line-height: 0;
        }

        .blog-hero-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .blog-hero-banner::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 55%;
            background: linear-gradient(to bottom, rgba(255,255,255,0) 0%, rgba(255,255,255,1) 100%);
            pointer-events: none;
        }

        /* ── Hero image (legacy – hidden now) ── */
        .article-hero-image {
            display: none;
        }

        /* ── Article body typography ── */
        .article-body {
            font-size: 1.08rem;
            line-height: 1.85;
            color: #374151;
        }

        .article-body p { margin-bottom: 1.5rem; }

        .article-body h1 { font-size: 2rem; font-weight: 700; margin: 2.5rem 0 1rem; color: #111; line-height: 1.2; }
        .article-body h2 { font-size: 1.6rem; font-weight: 700; margin: 2.2rem 0 0.9rem; color: #111; line-height: 1.25; }
        .article-body h3 { font-size: 1.25rem; font-weight: 600; margin: 2rem 0 0.75rem; color: #f5b800; line-height: 1.3; }

        .article-body strong { font-weight: 700; }
        .article-body em { font-style: italic; }

        .article-body a {
            color: #d97706;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .article-body a:hover { color: #b45309; }

        .article-body ul {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem;
        }
        .article-body ul li {
            position: relative;
            padding-left: 1.4rem;
            margin-bottom: 0.5rem;
        }
        .article-body ul li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.65rem;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #f5b800;
        }

        .article-body ol { padding-left: 1.5rem; margin: 0 0 1.5rem; }
        .article-body ol li { margin-bottom: 0.5rem; }

        .article-body blockquote {
            border-left: 4px solid #f5b800;
            background: linear-gradient(135deg, #fffdf0, #fffbe6);
            padding: 1.1rem 1.4rem;
            border-radius: 0 10px 10px 0;
            margin: 1.8rem 0;
            font-style: italic;
            color: #78500a;
            font-size: 1.08rem;
        }

        .article-body pre {
            background: #1f2937;
            color: #f9fafb;
            border-radius: 12px;
            padding: 1.4rem 1.6rem;
            overflow-x: auto;
            font-size: 0.875rem;
            line-height: 1.7;
            margin: 1.6rem 0;
        }

        .article-body code:not(pre code) {
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.875em;
        }

        .article-body img {
            width: 100%;
            border-radius: 12px;
            margin: 1.8rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        /* ── Share section ── */
        .share-section {
            margin-top: 50px;
            padding: 28px 32px;
            background: #fffdf0;
            border: 1px solid #fde68a;
            border-radius: 16px;
        }

        .share-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #9ca3af;
            margin-bottom: 14px;
        }

        .share-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            background: #fff;
            font-size: 0.78rem;
            font-weight: 600;
            color: #374151;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .share-btn:hover {
            background: #f5b800;
            border-color: #f5b800;
            color: #111;
            text-decoration: none;
        }

        .share-btn i { font-size: 0.85rem; }

        /* ── Back button ── */
        .back-to-blog {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 40px;
            padding: 12px 28px;
            background: #f5b800;
            color: #111;
            font-weight: 700;
            font-size: 0.85rem;
            border-radius: 999px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(245,184,0,0.3);
        }

        .back-to-blog:hover {
            background: #e6a800;
            color: #111;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245,184,0,0.4);
        }

        /* ── Sidebar ── */
        .article-sidebar {
            position: sticky;
            top: 100px;
        }

        .sidebar-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #f5b800;
            margin-bottom: 6px;
        }

        .sidebar-heading {
            font-size: 1.3rem;
            font-weight: 800;
            color: #111;
            margin-bottom: 24px;
        }

        /* ── Related card (sidebar) ── */
        .related-card {
            display: block;
            text-decoration: none;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 18px;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .related-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            transform: translateY(-2px);
            text-decoration: none;
        }

        .related-card-img-wrap {
            position: relative;
            width: 100%;
            height: 160px;
            background: #f3f4f6;
            overflow: hidden;
        }

        .related-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .related-card:hover .related-card-img-wrap img {
            transform: scale(1.05);
        }

        .related-card-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
        }

        .related-card-img-placeholder i {
            font-size: 1.8rem;
            color: #d1d5db;
        }

        .related-card-read-time {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(4px);
            font-size: 10px;
            font-weight: 600;
            color: #374151;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .related-card-body {
            padding: 14px 16px 16px;
        }

        .related-card-tag {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #92680a;
            background: #fffbeb;
            border: 1px solid #f5d060;
            border-radius: 999px;
            padding: 2px 8px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .related-card-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #111;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 10px;
            transition: color 0.2s;
        }

        .related-card:hover .related-card-title {
            color: #d97706;
        }

        .related-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid #f3f4f6;
            padding-top: 10px;
        }

        .related-card-date {
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .related-card-arrow {
            color: #f5b800;
            font-size: 0.75rem;
        }

        .view-all-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #d97706;
            text-decoration: none;
            margin-top: 8px;
            transition: color 0.2s;
        }

        .view-all-link:hover {
            color: #b45309;
            text-decoration: none;
        }

        /* ── Responsive ── */
        @media (max-width: 992px) {
            .blog-layout {
                grid-template-columns: 1fr;
            }
            .article-sidebar {
                position: static;
            }
        }

        @media (max-width: 576px) {
            .blog-hero-banner { height: 280px; margin-top: -80px; }
            .blog-detail-section { padding: 24px 0 60px; }
            .article-title { font-size: 1.6rem; }
            .share-section { padding: 20px; }
        }
    </style>
</head>

<body>

<!-- Reading progress bar -->
<div id="reading-progress"><div id="reading-progress-bar"></div></div>

<?php include_once "../header-other.php"; ?>

<?php if (!empty($post['detail_image'])): ?>
<div class="blog-hero-banner">
    <img src="/uploads/<?php echo htmlspecialchars($post['detail_image']); ?>"
         alt="<?php echo htmlspecialchars($post['title']); ?>"
         onerror="this.parentElement.style.display='none'">
</div>
<?php endif; ?>

<section class="blog-detail-section">
    <div class="blog-layout">

        <!-- ══ LEFT: Main Article ══ -->
        <article class="article-main">

            <!-- Tags -->
            <?php if (!empty($post['tags'])): ?>
                <div class="article-tags">
                    <?php foreach (explode(',', $post['tags']) as $tag): ?>
                        <?php $tag = trim($tag); if ($tag): ?>
                            <span class="tag-pill"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php elseif (!empty($post['category_name'])): ?>
                <div class="article-tags">
                    <span class="tag-pill"><?php echo htmlspecialchars($post['category_name']); ?></span>
                </div>
            <?php endif; ?>

            <!-- Title -->
            <h1 class="article-title"><?php echo htmlspecialchars($post['title']); ?></h1>

            <!-- Subtitle / short description -->
            <?php if (!empty($post['short_description'])): ?>
                <p class="article-subtitle"><?php echo htmlspecialchars($post['short_description']); ?></p>
            <?php endif; ?>

            <!-- Meta bar -->
            <div class="article-meta">
                <div class="article-meta-left">
                    <?php if (!empty($post['author_image'])): ?>
                        <img src="/uploads/<?php echo htmlspecialchars($post['author_image']); ?>"
                             alt="<?php echo htmlspecialchars($post['author_name'] ?? 'Author'); ?>"
                             class="author-avatar">
                    <?php else: ?>
                        <div class="author-avatar-placeholder">
                            <?php echo strtoupper(substr($post['author_name'] ?? 'A', 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="author-name"><?php echo htmlspecialchars($post['author_name'] ?? '7CS Team'); ?></div>
                        <div class="author-date"><?php echo date('F j, Y', strtotime($post['created_at'])); ?></div>
                    </div>
                </div>
                <?php if (!empty($post['read_time'])): ?>
                    <span class="article-read-time">
                        <i class="far fa-clock"></i>
                        <?php echo htmlspecialchars($post['read_time']); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Hero image -->
            <?php if (!empty($post['detail_image'])): ?>
                <img src="/uploads/<?php echo htmlspecialchars($post['detail_image']); ?>"
                     alt="<?php echo htmlspecialchars($post['title']); ?>"
                     class="article-hero-image"
                     onerror="this.style.display='none'">
            <?php endif; ?>

            <!-- Article body -->
            <div class="article-body">
                <?php echo $post['content']; ?>
            </div>

            <!-- Social share -->
            <div class="share-section">
                <div class="share-section-label">Share this article</div>
                <div class="share-buttons">
                    <?php
                    $page_url = urlencode('http' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
                    $title_enc = urlencode($post['title']);
                    ?>

                    <?php if (!empty($post['facebook_link'])): ?>
                        <a href="<?php echo htmlspecialchars($post['facebook_link']); ?>" target="_blank" class="share-btn">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                    <?php else: ?>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $page_url; ?>" target="_blank" class="share-btn">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                    <?php endif; ?>

                    <!--<?php if (!empty($post['twitter_link'])): ?>-->
                    <!--    <a href="<?php echo htmlspecialchars($post['twitter_link']); ?>" target="_blank" class="share-btn">-->
                    <!--        <i class="fab fa-twitter"></i> X (Twitter)-->
                    <!--    </a>-->
                    <!--<?php else: ?>-->
                    <!--    <a href="https://twitter.com/intent/tweet?url=<?php echo $page_url; ?>&text=<?php echo $title_enc; ?>" target="_blank" class="share-btn">-->
                    <!--        <i class="fab fa-twitter"></i> X (Twitter)-->
                    <!--    </a>-->
                    <!--<?php endif; ?>-->

                    <?php if (!empty($post['linkedin_link'])): ?>
                        <a href="<?php echo htmlspecialchars($post['linkedin_link']); ?>" target="_blank" class="share-btn">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                    <?php else: ?>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $page_url; ?>&title=<?php echo $title_enc; ?>" target="_blank" class="share-btn">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($post['instagram_link'])): ?>
                        <a href="<?php echo htmlspecialchars($post['instagram_link']); ?>" target="_blank" class="share-btn">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                    <?php endif; ?>

                    <button class="share-btn" onclick="navigator.clipboard.writeText(window.location.href);this.innerHTML='<i class=\'fas fa-check\'></i> Copied!'">
                        <i class="fas fa-link"></i> Copy Link
                    </button>
                </div>
            </div>

            <!-- Back to blog -->
            <div>
                <a href="/blog.php" class="back-to-blog">
                    <i class="fas fa-arrow-left"></i> More Articles
                </a>
            </div>

        </article>

        <!-- ══ RIGHT: Sidebar ══ -->
        <?php if (count($related_posts) > 0): ?>
        <aside class="article-sidebar">
            <div class="sidebar-label">Keep Reading</div>
            <div class="sidebar-heading">Related Articles</div>

            <?php foreach ($related_posts as $related): ?>
                <a href="/blogs/<?php echo htmlspecialchars($related['slug']); ?>" class="related-card">

                    <div class="related-card-img-wrap">
                        <?php if (!empty($related['thumbnail_image'])): ?>
                            <img src="/uploads/<?php echo htmlspecialchars($related['thumbnail_image']); ?>"
                                 alt="<?php echo htmlspecialchars($related['title']); ?>"
                                 onerror="this.parentElement.innerHTML='<div class=\'related-card-img-placeholder\'><i class=\'fas fa-image\'></i></div>'">
                        <?php else: ?>
                            <div class="related-card-img-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($related['read_time'])): ?>
                            <span class="related-card-read-time"><?php echo htmlspecialchars($related['read_time']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="related-card-body">
                        <?php if (!empty($related['category_name'])): ?>
                            <span class="related-card-tag"><?php echo htmlspecialchars($related['category_name']); ?></span>
                        <?php endif; ?>
                        <div class="related-card-title"><?php echo htmlspecialchars($related['title']); ?></div>
                        <div class="related-card-footer">
                            <span class="related-card-date"><?php echo date('M d, Y', strtotime($related['created_at'])); ?></span>
                            <span class="related-card-arrow"><i class="fas fa-chevron-right"></i></span>
                        </div>
                    </div>

                </a>
            <?php endforeach; ?>

            <a href="/blog.php" class="view-all-link">
                View all articles <i class="fas fa-arrow-right"></i>
            </a>
        </aside>
        <?php endif; ?>

    </div>
</section>

<?php include_once "../footer.php"; ?>

<script src="/js/jquery.js"></script>
<script src="/js/popper.min.js"></script>
<script src="/js/bootstrap.min.js"></script>hea
<script src="/js/TweenMax.min.js"></script>
<script src="/js/jquery-ui.js"></script>
<script src="/js/jquery.fancybox.js"></script>
<script src="/js/owl.js"></script>
<script src="/js/mixitup.js"></script>
<script src="/js/appear.js"></script>
<script src="/js/wow.js"></script>
<script src="/js/script.js"></script>

<script>
    // Reading progress bar
    window.addEventListener('scroll', function () {
        var scrollTop = window.scrollY;
        var docHeight = document.documentElement.scrollHeight - window.innerHeight;
        var pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        document.getElementById('reading-progress-bar').style.width = pct + '%';
    }, { passive: true });
</script>

</body>
</html>
