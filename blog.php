<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Blog | 7Câ€™S Communication</title>

    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Teko:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/fontawesome-all.css" rel="stylesheet">
    <link href="../css/owl.css" rel="stylesheet">
    <link href="../css/flaticon.css" rel="stylesheet">
    <link href="../css/linoor-icons-2.css" rel="stylesheet">
    <link href="../css/animate.css" rel="stylesheet">
    <link href="../css/jquery-ui.css" rel="stylesheet">
    <link href="../css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="../css/hover.css" rel="stylesheet">
    <link href="../css/custom-animate.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/jarallax.css">
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/rtl.css" rel="stylesheet">
    <link href="../css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" id="jssDefault" href="../css/colors/color-default.css">

    <link rel="shortcut icon" href="../signiya.png" id="fav-shortcut" type="image/x-icon">
    <link rel="icon" href="../top-logo.webp" id="fav-icon" type="image/x-icon">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="google-site-verification" content="wRh3EX1vW6iisjWfX34IF152nVgLKjY9TS-AUbeIJyc" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

    <!-- ===================== BLOG UI (scoped) ===================== -->
    <style>
        .bl-wrap{
            --bl-ink:#111111;
            --bl-paper:#FFFFFF;
            --bl-card:#FFFFFF;
            --bl-accent:#f5b800;
            --bl-accent-deep:#d97706;
            --bl-soft:#fffbeb;
            --bl-line:#e5e7eb;
            --bl-muted:#6b7280;
            background:var(--bl-paper);
            padding:140px 0 90px;
            font-family:'Rubik',sans-serif;
            color:var(--bl-ink);
        }
        .bl-wrap *{box-sizing:border-box;}
        .bl-head{
            display:flex;
            align-items:flex-end;
            justify-content:space-between;
            gap:20px;
            margin-bottom:44px;
            padding-bottom:22px;
            border-bottom:1px solid var(--bl-line);
        }
        .bl-eyebrow{
            font-family:'Teko',sans-serif;
            font-size:16px;
            letter-spacing:.28em;
            text-transform:uppercase;
            color:var(--bl-accent-deep);
            font-weight:600;
            margin:0 0 6px;
        }
        .bl-head h1{
            font-family:'Teko',sans-serif;
            font-weight:600;
            font-size:64px;
            line-height:.95;
            letter-spacing:.01em;
            margin:0;
            text-transform:uppercase;
        }
        .bl-head p{
            font-size:15px;
            color:var(--bl-muted);
            max-width:320px;
            margin:0;
            text-align:right;
        }

        /* Featured spotlight post */
        .bl-feature{
            display:grid;
            grid-template-columns:1.15fr 1fr;
            gap:0;
            background:var(--bl-ink);
            color:#fff;
            border-radius:14px;
            overflow:hidden;
            margin-bottom:56px;
            text-decoration:none;
        }
        .bl-feature-media{position:relative; min-height:340px; overflow:hidden;}
        .bl-feature-media img{width:100%; height:100%; object-fit:cover; display:block; transition:transform .6s ease;}
        .bl-feature:hover .bl-feature-media img{transform:scale(1.06);}
        .bl-ribbon{
            position:absolute;
            top:22px;
            left:-42px;
            background:var(--bl-accent);
            color:#111;
            font-family:'Teko',sans-serif;
            font-size:14px;
            letter-spacing:.14em;
            text-transform:uppercase;
            font-weight:600;
            padding:6px 50px;
            transform:rotate(-45deg);
            box-shadow:0 3px 8px rgba(0,0,0,.25);
        }
        .bl-feature-body{
            padding:44px 44px 40px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .bl-date{
            font-family:'Teko',sans-serif;
            font-size:14px;
            letter-spacing:.2em;
            text-transform:uppercase;
            color:var(--bl-accent-deep);
            font-weight:600;
            margin-bottom:14px;
        }
        .bl-feature-body h2{
            font-family:'Teko',sans-serif;
            font-weight:600;
            font-size:38px;
            line-height:1.05;
            text-transform:uppercase;
            margin:0 0 16px;
        }
        .bl-feature-body p{
            font-size:15px;
            line-height:1.7;
            color:#C9C7C2;
            margin:0 0 26px;
        }
        .bl-cta{
            display:inline-flex;
            align-items:center;
            gap:10px;
            font-family:'Teko',sans-serif;
            font-size:16px;
            letter-spacing:.14em;
            text-transform:uppercase;
            font-weight:600;
            color:#fff;
            width:fit-content;
        }
        .bl-cta .bl-arrow{
            width:34px; height:34px;
            border-radius:50%;
            border:1.5px solid var(--bl-accent);
            display:flex; align-items:center; justify-content:center;
            transition:background .25s, transform .25s;
        }
        .bl-feature:hover .bl-cta .bl-arrow{background:var(--bl-accent); color:#111; transform:rotate(45deg);}

        /* Grid of posts */
        .bl-grid{
            display:grid;
            grid-template-columns:repeat(3, minmax(0, 1fr));
            gap:28px;
            margin-bottom:10px;
        }
        .bl-card{
            display:block;
            text-decoration:none;
            color:var(--bl-ink);
            background:var(--bl-card);
            border:1px solid var(--bl-line);
            border-radius:14px;
            overflow:hidden;
            transition:box-shadow .3s, transform .3s;
        }
        .bl-card:hover{box-shadow:0 8px 26px rgba(0,0,0,.10); transform:translateY(-4px); color:var(--bl-ink);}
        .bl-card-media{position:relative; aspect-ratio:16/10; overflow:hidden; background:#eee;}
        .bl-card-media img{width:100%; height:100%; object-fit:cover; display:block; transition:transform .5s ease;}
        .bl-card:hover .bl-card-media img{transform:scale(1.07);}
        .bl-img-placeholder{
            width:100%;
            height:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#f9fafb;
            color:#d1d5db;
            font-size:28px;
        }
        .bl-ribbon-sm{
            position:absolute;
            top:16px;
            left:-36px;
            background:var(--bl-accent);
            color:#111;
            font-family:'Teko',sans-serif;
            font-size:12px;
            letter-spacing:.12em;
            text-transform:uppercase;
            font-weight:600;
            padding:4px 42px;
            transform:rotate(-45deg);
        }
        .bl-card-body{padding:24px 26px 26px;}
        .bl-card-body .bl-date{margin-bottom:10px;}
        .bl-card-body h3{
            font-family:'Teko',sans-serif;
            font-weight:600;
            font-size:26px;
            line-height:1.12;
            text-transform:uppercase;
            margin:0 0 10px;
        }
        .bl-card-body p{
            font-size:14px;
            line-height:1.65;
            color:var(--bl-muted);
            margin:0 0 16px;
            display:-webkit-box;
            -webkit-line-clamp:3;
            -webkit-box-orient:vertical;
            overflow:hidden;
        }
        .bl-card-body .bl-cta{color:var(--bl-ink);}
        .bl-card-body .bl-cta .bl-arrow{border-color:var(--bl-accent); color:var(--bl-accent-deep);}
        .bl-card:hover .bl-card-body .bl-cta .bl-arrow{background:var(--bl-accent); color:#111; transform:rotate(45deg);}

        /* Pagination */
        .bl-pagination{display:flex; justify-content:center; gap:8px; margin-top:50px; flex-wrap:wrap;}
        .bl-pagination a{
            display:flex; align-items:center; justify-content:center;
            min-width:40px; height:40px; padding:0 6px;
            border:1px solid var(--bl-line);
            border-radius:999px;
            font-family:'Teko',sans-serif;
            font-size:16px;
            letter-spacing:.05em;
            color:var(--bl-ink);
            text-decoration:none;
            transition:.2s;
        }
        .bl-pagination a:hover, .bl-pagination a.active{
            background:var(--bl-accent); border-color:var(--bl-accent); color:#111;
        }

        /* Sidebar */
        .bl-side{padding-left:20px;}
        .bl-widget{
            background:var(--bl-card);
            border:1px solid var(--bl-line);
            border-radius:6px;
            padding:26px 26px 28px;
            margin-bottom:26px;
        }
        .bl-widget-title{
            font-family:'Teko',sans-serif;
            font-size:22px;
            letter-spacing:.06em;
            text-transform:uppercase;
            font-weight:600;
            margin:0 0 20px;
            padding-bottom:12px;
            border-bottom:2px solid var(--bl-ink);
        }
        .bl-search{position:relative;}
        .bl-search input{
            width:100%;
            border:1px solid var(--bl-line);
            border-radius:4px;
            padding:12px 46px 12px 14px;
            font-size:14px;
            font-family:'Rubik',sans-serif;
            outline:none;
        }
        .bl-search input:focus{border-color:var(--bl-accent);}
        .bl-search button{
            position:absolute; right:6px; top:6px; bottom:6px;
            width:36px;
            background:var(--bl-ink);
            border:none; border-radius:3px;
            color:#fff;
            cursor:pointer;
        }
        #searchResults{margin-top:10px; font-size:13px;}

        .bl-recent-item{display:flex; gap:14px; align-items:center; margin-bottom:16px;}
        .bl-recent-item:last-child{margin-bottom:0;}
        .bl-recent-thumb{width:64px; height:64px; border-radius:5px; overflow:hidden; flex-shrink:0; background:#eee;}
        .bl-recent-thumb img{width:100%; height:100%; object-fit:cover; display:block;}
        .bl-recent-item a{
            font-size:14px;
            line-height:1.4;
            font-weight:500;
            color:var(--bl-ink);
            text-decoration:none;
        }
        .bl-recent-item a:hover{color:var(--bl-accent);}

        .bl-list{list-style:none; margin:0; padding:0;}
        .bl-list li{border-bottom:1px dashed var(--bl-line);}
        .bl-list li:last-child{border-bottom:none;}
        .bl-list a{
            display:flex; align-items:center; justify-content:space-between;
            padding:11px 2px;
            font-size:14px;
            color:var(--bl-ink);
            text-decoration:none;
            transition:color .2s;
        }
        .bl-list a:hover{color:var(--bl-accent);}
        .bl-list a span{
            font-family:'Teko',sans-serif;
            font-size:13px;
            color:var(--bl-muted);
        }

        .bl-tags{display:flex; flex-wrap:wrap; gap:8px;}
        .bl-tags a{
            font-size:13px;
            padding:7px 14px;
            border:1px solid var(--bl-line);
            border-radius:20px;
            color:var(--bl-ink);
            text-decoration:none;
            transition:.2s;
        }
        .bl-tags a:hover{background:var(--bl-accent); border-color:var(--bl-accent); color:#fff;}

        .bl-empty{
            padding:60px 20px;
            text-align:center;
            border:1px dashed var(--bl-line);
            border-radius:6px;
            color:var(--bl-muted);
            font-size:15px;
        }

        @media (max-width: 991px){
            .bl-side{padding-left:0; margin-top:40px;}
            .bl-head{flex-direction:column; align-items:flex-start;}
            .bl-head p{text-align:left;}
            .bl-grid{grid-template-columns:repeat(2, minmax(0, 1fr));}
        }
        @media (max-width: 767px){
            .bl-head h1{font-size:44px;}
            .bl-feature{grid-template-columns:1fr;}
            .bl-feature-media{min-height:220px;}
            .bl-grid{grid-template-columns:1fr;}
            .bl-wrap{padding-top:120px;}
        }
    </style>
</head>

<body>
    <?php include_once './conn.php'; ?>
    <?php include_once './header.php'; ?>

    <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        // Same image path pattern used by blogs/index.php.
        $imgBase = '/uploads/';

        $limit  = 9;
        $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page <= 0) $page = 1;
        $offset = ($page - 1) * $limit;

        $countQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts WHERE status = 'published'");
        $totalRow   = mysqli_fetch_assoc($countQuery);
        $totalPosts = (int)$totalRow['total'];
        $totalPages = max(1, ceil($totalPosts / $limit));

        $postQuery = mysqli_query($conn, "SELECT * FROM posts WHERE status = 'published' ORDER BY id DESC LIMIT $offset, $limit");
        $posts = [];
        while ($row = mysqli_fetch_assoc($postQuery)) {
            $posts[] = $row;
        }
        function bl_img($imgBase, $row) {
            $img = !empty($row['thumbnail_image']) ? $row['thumbnail_image'] : (!empty($row['detail_image']) ? $row['detail_image'] : '');
            if ($img === '') return '';
            if (strpos($img, 'http') === 0 || strpos($img, '/') === 0) return $img;
            return $imgBase . $img;
        }
        function bl_date($row) {
            if (!empty($row['date'])) {
                return ['d' => date('d', strtotime($row['date'])), 'm' => date('M', strtotime($row['date']))];
            }
            if (!empty($row['created_at'])) {
                return ['d' => date('d', strtotime($row['created_at'])), 'm' => date('M', strtotime($row['created_at']))];
            }
            return null;
        }
        function bl_category($row) {
            if (!empty($row['category_name'])) return $row['category_name'];
            if (!empty($row['categories'])) return $row['categories'];
            return '';
        }
    ?>

    <section class="blog bl-wrap">
        <div class="container">

            <div class="bl-head">
                <div>
                    <p class="bl-eyebrow">7C&rsquo;S Communication</p>
                    <h1>Insights &amp; Ideas</h1>
                </div>
                <p>Retail branding, experiential marketing and BTL campaign stories from the field.</p>
            </div>

            <div class="row">
                <div class="col-12">

                    <?php if (empty($posts)): ?>
                        <div class="bl-empty">No blog posts yet. Check back soon.</div>
                    <?php endif; ?>

                    <?php if (!empty($posts)): ?>
                        <div class="bl-grid">
                            <?php foreach ($posts as $row):
                                $d = bl_date($row);
                            ?>
                                <a class="bl-card" href="/blogs/<?php echo htmlspecialchars($row['slug']); ?>">
                                    <div class="bl-card-media">
                                        <?php $cardImg = bl_img($imgBase, $row); ?>
                                        <?php if ($cardImg): ?>
                                            <img src="<?php echo htmlspecialchars($cardImg); ?>"
                                                 alt="<?php echo htmlspecialchars($row['title']); ?>"
                                                 onerror="this.parentElement.innerHTML='<div class=\'bl-img-placeholder\'><i class=\'fas fa-image\'></i></div>'">
                                        <?php else: ?>
                                            <div class="bl-img-placeholder"><i class="fas fa-image"></i></div>
                                        <?php endif; ?>
                                        <?php $cardCategory = bl_category($row); ?>
                                        <?php if ($cardCategory): ?>
                                            <span class="bl-ribbon-sm"><?php echo htmlspecialchars($cardCategory); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="bl-card-body">
                                        <?php if ($d): ?>
                                            <div class="bl-date"><?php echo $d['d'] . ' ' . $d['m']; ?></div>
                                        <?php endif; ?>
                                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                        <?php if (!empty($row['short_description'])): ?>
                                            <p><?php echo htmlspecialchars($row['short_description']); ?></p>
                                        <?php endif; ?>
                                        <span class="bl-cta">Read More <span class="bl-arrow"><i class="ti-arrow-top-right"></i></span></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($totalPages > 1): ?>
                        <ul class="bl-pagination">
                            <?php if ($page > 1): ?>
                                <li><a href="?page=<?php echo ($page - 1); ?>">&laquo;</a></li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li><a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a></li>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <li><a href="?page=<?php echo ($page + 1); ?>">&raquo;</a></li>
                            <?php endif; ?>
                        </ul>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>

</body>
</html>
