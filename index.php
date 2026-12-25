<?php
session_start();
require_once "config/database.php";

$isLoggedIn = isset($_SESSION["user_id"]);
$userName = $_SESSION["full_name"] ?? "";

$categories = $conn->query("
    SELECT category_id, category_name
    FROM categories
    ORDER BY category_name
")->fetchAll(PDO::FETCH_ASSOC);

$items = $conn->query("
    SELECT
        items.item_id,
        items.item_name,
        items.description,
        items.item_condition,
        items.image,
        categories.category_name,
        users.full_name AS owner_name
    FROM items
    JOIN categories ON items.category_id = categories.category_id
    JOIN users ON items.owner_id = users.user_id
    WHERE items.status = 'available'
    ORDER BY items.created_at DESC
    LIMIT 4
")->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UniGear | Share More. Buy Less.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172B4D;
            --blue: #4169E1;
            --coral: #F07861;
            --ink: #1D2939;
            --muted: #667085;
            --line: #E7EAF0;
            --surface: #F7F8FA;
            --white: #FFFFFF;
            --container: 1160px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--white);
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .container {
            width: min(var(--container), calc(100% - 48px));
            margin-inline: auto;
        }

        /* HEADER */

        .site-header {
            height: 78px;
            border-bottom: 1px solid var(--line);
            background: var(--white);
            display: flex;
            align-items: center;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
        }

        .logo {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1.2px;
            color: var(--navy);
            white-space: nowrap;
        }

        .logo span {
            color: var(--blue);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            list-style: none;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: #596579;
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--blue);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            min-height: 44px;
            padding: 0 21px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid transparent;
            transition: .2s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #3156C7;
            transform: translateY(-1px);
        }

        .btn-outline {
            border-color: var(--line);
            color: var(--navy);
            background: var(--white);
        }

        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        /* HERO */

        .hero {
            padding: 58px 0 48px;
        }

        .hero-panel {
            min-height: 390px;
            border-radius: 13px;
            overflow: hidden;
            background: var(--navy);
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            align-items: center;
        }

        .hero-content {
            padding: 54px 0 54px 58px;
            max-width: 540px;
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #BFCDF0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 19px;
        }

        .eyebrow::before {
            content: "";
            width: 23px;
            height: 2px;
            background: var(--coral);
        }

        .hero h1 {
            color: var(--white);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(34px, 4vw, 48px);
            line-height: 1.16;
            letter-spacing: -1.8px;
            font-weight: 800;
            max-width: 470px;
        }

        .hero h1 span {
            color: #F49A83;
        }

        .hero-description {
            color: #C3CCDC;
            font-size: 14px;
            line-height: 1.8;
            max-width: 420px;
            margin: 19px 0 27px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero .btn-outline {
            color: var(--white);
            border-color: #536581;
            background: transparent;
        }

        .hero .btn-outline:hover {
            border-color: var(--white);
        }

        .hero-visual {
            height: 100%;
            min-height: 390px;
            position: relative;
            overflow: hidden;
        }

        .hero-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--navy) 0%, rgba(23,43,77,.15) 48%, transparent 100%);
        }

        /* SHARED SECTION STYLE */

        .section {
            padding: 54px 0;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 27px;
        }

        .section-kicker {
            display: block;
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .section-heading h2 {
            font-family: 'Manrope', sans-serif;
            color: var(--navy);
            font-size: 27px;
            line-height: 1.3;
            letter-spacing: -.8px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .text-link {
            color: var(--blue);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .text-link:hover {
            text-decoration: underline;
        }

        /* CATEGORIES */

        .categories-section {
            padding-top: 34px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .category-card {
            min-height: 116px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 9px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--white);
            transition: .2s ease;
        }

        .category-card:hover {
            border-color: #B9C8F5;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(23,43,77,.06);
        }

        .category-number {
            font-size: 11px;
            font-weight: 700;
            color: var(--coral);
        }

        .category-card h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 13px;
        }

        /* FEATURED ITEMS */

        .featured-section {
            background: var(--surface);
            margin-top: 25px;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .item-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 9px;
            overflow: hidden;
            transition: .2s ease;
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(23,43,77,.07);
        }

        .item-image {
            height: 175px;
            background: #EDF0F5;
            overflow: hidden;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .35s;
        }

        .item-card:hover .item-image img {
            transform: scale(1.04);
        }

        .item-info {
            padding: 17px;
        }

        .item-category {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .item-info h3 {
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
            margin: 7px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            min-height: 39px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .item-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            border-top: 1px solid var(--line);
            padding-top: 13px;
            margin-top: 14px;
        }

        .item-owner {
            font-size: 11px;
            color: var(--muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .condition {
            font-size: 10px;
            font-weight: 700;
            color: #26734D;
            background: #EAF6EF;
            border-radius: 4px;
            padding: 4px 7px;
            white-space: nowrap;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px 20px;
            border: 1px dashed #CCD3DF;
            border-radius: 9px;
            background: var(--white);
        }

        .empty-state h3 {
            color: var(--navy);
            font-size: 17px;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 17px;
        }

        /* HOW IT WORKS */

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .step {
            display: grid;
            grid-template-columns: 43px 1fr;
            gap: 15px;
            align-items: start;
        }

        .step-number {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--blue);
            background: #EDF1FF;
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .step h3 {
            font-size: 15px;
            color: var(--navy);
            margin: 2px 0 6px;
        }

        .step p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* CTA */

        .cta-section {
            padding: 25px 0 70px;
        }

        .cta-panel {
            padding: 38px 45px;
            border-radius: 10px;
            background: #EEF2FC;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .cta-panel h2 {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 24px;
            letter-spacing: -.6px;
        }

        .cta-panel p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        /* FOOTER */

        .site-footer {
            background: var(--navy);
            color: var(--white);
            padding: 28px 0;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .footer-logo {
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .footer-logo span {
            color: #F49A83;
        }

        .footer-copy {
            color: #B9C5D8;
            font-size: 11px;
        }

        .footer-links {
            display: flex;
            gap: 22px;
        }

        .footer-links a {
            color: #D2D9E5;
            font-size: 12px;
        }

        .footer-links a:hover {
            color: var(--white);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .nav-links {
                gap: 17px;
            }

            .hero-panel {
                grid-template-columns: 1fr .7fr;
            }

            .hero-content {
                padding-left: 35px;
            }

            .category-grid,
            .items-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .container {
                width: min(100% - 32px, var(--container));
            }

            .site-header {
                height: auto;
                padding: 17px 0;
            }

            .nav {
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: space-between;
                gap: 10px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .nav-actions .btn {
                min-height: 38px;
                padding: 0 12px;
                font-size: 11px;
            }

            .hero {
                padding: 25px 0 30px;
            }

            .hero-panel {
                grid-template-columns: 1fr;
            }

            .hero-content {
                padding: 38px 25px;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-visual {
                min-height: 210px;
                height: 210px;
            }

            .hero-visual::after {
                background: linear-gradient(180deg, var(--navy), transparent 65%);
            }

            .section {
                padding: 38px 0;
            }

            .section-heading {
                align-items: start;
                flex-direction: column;
                gap: 12px;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .category-grid,
            .items-grid {
                gap: 11px;
            }

            .category-card {
                padding: 16px;
                min-height: 105px;
            }

            .category-card h3 {
                font-size: 13px;
            }

            .item-image {
                height: 130px;
            }

            .item-info {
                padding: 12px;
            }

            .item-info h3 {
                font-size: 14px;
            }

            .steps-grid {
                grid-template-columns: 1fr;
                gap: 23px;
            }

            .cta-panel {
                padding: 27px 22px;
                align-items: start;
                flex-direction: column;
            }

            .cta-panel h2 {
                font-size: 21px;
            }

            .footer-content {
                align-items: start;
                flex-direction: column;
            }

            .footer-links {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="site-header">
    <div class="container nav">

        <a href="index.php" class="logo">Uni<span>Gear</span>.</a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="items/index.php">Marketplace</a></li>
            <li><a href="#categories">Categories</a></li>
            <li><a href="#how-it-works">How it works</a></li>
        </ul>

        <div class="nav-actions">
            <?php if ($isLoggedIn): ?>
                <a href="dashboard/index.php" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="auth/login.php" class="btn btn-outline">Log in</a>
                <a href="auth/register.php" class="btn btn-primary">Get started</a>
            <?php endif; ?>
        </div>

    </div>
</header>


<!-- HERO -->
<main>

<section class="hero">
    <div class="container">

        <div class="hero-panel">

            <div class="hero-content">
                <span class="eyebrow">The student equipment community</span>

                <h1>
                    The tools you need.<br>
                    <span>From students like you.</span>
                </h1>

                <p class="hero-description">
                    Access the equipment you need for your next project.
                    Share what you own, borrow what you need, and make
                    student life easier.
                </p>

                <div class="hero-buttons">
                    <a href="items/index.php" class="btn btn-primary">
                        Explore equipment
                    </a>

                    <?php if ($isLoggedIn): ?>
                        <a href="items/add.php" class="btn btn-outline">
                            Share an item
                        </a>
                    <?php else: ?>
                        <a href="auth/register.php" class="btn btn-outline">
                            Join UniGear
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-visual">
                <img
                    src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1000&q=85"
                    alt="Student working with electronic equipment"
                >
            </div>

        </div>

    </div>
</section>


<!-- CATEGORIES -->
<section class="section categories-section" id="categories">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-kicker">Explore</span>
                <h2>Browse by category</h2>
                <p>Find the right equipment for your next idea.</p>
            </div>

            <a href="items/index.php" class="text-link">View all equipment →</a>
        </div>

        <div class="category-grid">

            <?php
            $categoryCount = 1;
            foreach ($categories as $category):
            ?>

                <a
                    href="items/index.php?category=<?php echo (int)$category['category_id']; ?>"
                    class="category-card"
                >
                    <span class="category-number">
                        <?php echo str_pad($categoryCount++, 2, "0", STR_PAD_LEFT); ?>
                    </span>

                    <h3><?php echo e($category["category_name"]); ?></h3>
                </a>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- FEATURED ITEMS -->
<section class="section featured-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-kicker">Recently added</span>
                <h2>Available equipment</h2>
                <p>Discover items shared by other students.</p>
            </div>

            <a href="items/index.php" class="text-link">Explore marketplace →</a>
        </div>

        <div class="items-grid">

            <?php if (count($items) > 0): ?>

                <?php foreach ($items as $item): ?>

                    <article class="item-card">

                        <div class="item-image">

                            <?php if (!empty($item["image"])): ?>
                                <img
                                    src="assets/images/items/<?php echo e($item["image"]); ?>"
                                    alt="<?php echo e($item["item_name"]); ?>"
                                >
                            <?php else: ?>
                                <img
                                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80"
                                    alt="Electronic equipment"
                                >
                            <?php endif; ?>

                        </div>

                        <div class="item-info">

                            <span class="item-category">
                                <?php echo e($item["category_name"]); ?>
                            </span>

                            <h3><?php echo e($item["item_name"]); ?></h3>

                            <p class="item-description">
                                <?php echo e($item["description"]); ?>
                            </p>

                            <div class="item-meta">
                                <span class="item-owner">
                                    By <?php echo e($item["owner_name"]); ?>
                                </span>

                                <span class="condition">
                                    <?php echo e($item["item_condition"]); ?>
                                </span>
                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-state">
                    <h3>No equipment available yet</h3>
                    <p>Be the first student to share equipment with the community.</p>

                    <?php if ($isLoggedIn): ?>
                        <a href="items/add.php" class="btn btn-primary">Add an item</a>
                    <?php else: ?>
                        <a href="auth/register.php" class="btn btn-primary">Join UniGear</a>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- HOW IT WORKS -->
<section class="section" id="how-it-works">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-kicker">Simple process</span>
                <h2>How UniGear works</h2>
                <p>Three simple steps to get the equipment you need.</p>
            </div>
        </div>

        <div class="steps-grid">

            <div class="step">
                <div class="step-number">01</div>

                <div>
                    <h3>Find equipment</h3>
                    <p>
                        Browse the marketplace and discover tools
                        shared by students in your community.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">02</div>

                <div>
                    <h3>Send a request</h3>
                    <p>
                        Choose your borrowing dates and send a request
                        directly to the equipment owner.
                    </p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">03</div>

                <div>
                    <h3>Share and build</h3>
                    <p>
                        Get access to the equipment, complete your
                        project, and help another student in return.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- CTA -->
<section class="cta-section">
    <div class="container">

        <div class="cta-panel">

            <div>
                <h2>Have equipment you're not using?</h2>
                <p>Share it with another student and make it useful again.</p>
            </div>

            <?php if ($isLoggedIn): ?>
                <a href="items/add.php" class="btn btn-primary">Share your equipment</a>
            <?php else: ?>
                <a href="auth/register.php" class="btn btn-primary">Join the community</a>
            <?php endif; ?>

        </div>

    </div>
</section>

</main>


<!-- FOOTER -->
<footer class="site-footer">
    <div class="container footer-content">

        <a href="index.php" class="footer-logo">
            Uni<span>Gear</span>.
        </a>

        <p class="footer-copy">
            © <?php echo date("Y"); ?> UniGear. Built for student communities.
        </p>

        <div class="footer-links">
            <a href="items/index.php">Marketplace</a>
            <a href="#categories">Categories</a>
            <a href="#how-it-works">How it works</a>
        </div>

    </div>
</footer>

</body>
</html>