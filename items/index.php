<?php
session_start();
require_once "../config/database.php";

$isLoggedIn = isset($_SESSION["user_id"]);
$currentUser = $_SESSION["user_id"] ?? null;

$search = trim($_GET["search"] ?? "");
$category = $_GET["category"] ?? "";
$available = $_GET["available"] ?? "";

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

// Get categories
$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

// Build query
$sql = "SELECT
            items.*,
            categories.category_name,
            users.full_name
        FROM items
        JOIN categories ON items.category_id = categories.category_id
        JOIN users ON items.owner_id = users.user_id
        WHERE 1=1";

$params = [];

if ($search !== "") {
    $sql .= " AND (
        items.item_name LIKE ?
        OR items.description LIKE ?
        OR categories.category_name LIKE ?
    )";

    $keyword = "%$search%";

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

if ($category !== "" && ctype_digit($category)) {
    $sql .= " AND items.category_id = ?";
    $params[] = $category;
}

if ($available === "yes") {
    $sql .= " AND items.status = 'available'";
}

$sql .= " ORDER BY items.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count available items
$availableCount = 0;

foreach ($items as $item) {
    if ($item["status"] === "available") {
        $availableCount++;
    }
}

// Selected category name
$selectedCategoryName = "All equipment";

foreach ($categories as $cat) {
    if ($category == $cat["category_id"]) {
        $selectedCategoryName = $cat["category_name"];
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Marketplace | UniGear</title>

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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--surface);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .container {
            width: min(1160px, calc(100% - 48px));
            margin: auto;
        }

        /* HEADER */

        .header {
            height: 76px;
            background: var(--white);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--navy);
        }

        .logo span {
            color: var(--blue);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--blue);
        }

        .nav-button {
            background: var(--blue);
            color: var(--white);
            padding: 11px 19px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .nav-button:hover {
            background: #3156C7;
        }

        /* PAGE INTRO */

        .page-intro {
            padding: 43px 0 27px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 13px;
        }

        .breadcrumb a {
            color: var(--blue);
            font-weight: 600;
        }

        .intro-row {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
        }

        .page-intro h1 {
            font-family: 'Manrope', sans-serif;
            color: var(--navy);
            font-size: 32px;
            letter-spacing: -1px;
            line-height: 1.3;
        }

        .page-intro p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .add-item-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--navy);
            color: var(--white);
            padding: 12px 18px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .add-item-button:hover {
            background: var(--blue);
        }

        /* FILTERS */

        .filter-panel {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 9px;
            padding: 19px;
            margin-bottom: 25px;
        }

        .filter-title {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr auto auto;
            gap: 11px;
            align-items: center;
        }

        .input-field {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid var(--line);
            border-radius: 6px;
            outline: none;
            background: var(--white);
            color: var(--ink);
            font-size: 12px;
            transition: .2s;
        }

        .input-field:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(65,105,225,.08);
        }

        .search-button {
            height: 43px;
            padding: 0 21px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .search-button:hover {
            background: #3156C7;
        }

        .reset-button {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            padding: 10px;
            text-align: center;
        }

        .reset-button:hover {
            color: var(--coral);
        }

        /* RESULTS HEADER */

        .results-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .results-header h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            color: var(--navy);
        }

        .results-header p {
            color: var(--muted);
            font-size: 12px;
        }

        .results-count {
            color: var(--blue);
            font-weight: 800;
        }

        /* PRODUCT GRID */

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            padding-bottom: 65px;
        }

        .product-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 9px;
            overflow: hidden;
            transition: .25s ease;
            min-width: 0;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(23,43,77,.08);
            border-color: #D8DFEF;
        }

        .product-image {
            position: relative;
            height: 190px;
            background: #EDF0F5;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform .35s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.045);
        }

        .status-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 5px 9px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 800;
            background: #EAF6EF;
            color: #26734D;
        }

        .status-badge.unavailable {
            background: #FDECE9;
            color: #B94B3A;
        }

        .product-content {
            padding: 16px;
        }

        .product-category {
            font-size: 10px;
            color: var(--blue);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .product-name {
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            margin: 7px 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .product-description {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.65;
            height: 40px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-details {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 15px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
        }

        .owner {
            font-size: 11px;
            color: var(--muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .condition {
            font-size: 10px;
            color: var(--navy);
            background: #F0F2F6;
            padding: 4px 7px;
            border-radius: 4px;
            white-space: nowrap;
            font-weight: 700;
        }

        .product-action {
            display: block;
            text-align: center;
            margin-top: 14px;
            padding: 10px;
            border-radius: 5px;
            background: var(--blue);
            color: var(--white);
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .product-action:hover {
            background: var(--navy);
        }

        .own-item-label {
            display: block;
            text-align: center;
            margin-top: 14px;
            padding: 9px;
            border-radius: 5px;
            background: #F0F2F6;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .unavailable-label {
            display: block;
            text-align: center;
            margin-top: 14px;
            padding: 9px;
            border-radius: 5px;
            background: #FDECE9;
            color: #B94B3A;
            font-size: 11px;
            font-weight: 700;
        }

        .login-label {
            display: block;
            text-align: center;
            margin-top: 14px;
            padding: 9px;
            border-radius: 5px;
            background: #EEF2FC;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
        }

        /* EMPTY STATE */

        .empty-state {
            grid-column: 1 / -1;
            background: var(--white);
            border: 1px dashed #CBD3E0;
            border-radius: 9px;
            padding: 65px 20px;
            text-align: center;
        }

        .empty-state h3 {
            color: var(--navy);
            font-size: 19px;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 19px;
        }

        .empty-state a {
            display: inline-block;
            background: var(--blue);
            color: var(--white);
            padding: 11px 20px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        /* FOOTER */

        .footer {
            background: var(--navy);
            padding: 25px 0;
            color: var(--white);
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .footer-logo {
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .footer-logo span {
            color: #F49A83;
        }

        .footer p {
            font-size: 11px;
            color: #C3CCDC;
        }

        .footer a.back-link {
            color: var(--white);
            font-size: 12px;
            font-weight: 600;
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .products-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-form .search-input {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 680px) {
            .container {
                width: calc(100% - 32px);
            }

            .header {
                height: auto;
                padding: 16px 0;
            }

            .nav {
                flex-wrap: wrap;
                gap: 13px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: space-between;
                gap: 10px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .page-intro {
                padding-top: 30px;
            }

            .intro-row {
                align-items: start;
                flex-direction: column;
            }

            .page-intro h1 {
                font-size: 27px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form .search-input {
                grid-column: auto;
            }

            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .product-image {
                height: 135px;
            }

            .product-content {
                padding: 12px;
            }

            .product-name {
                font-size: 14px;
            }

            .product-description {
                font-size: 11px;
            }

            .results-header {
                align-items: start;
                flex-direction: column;
                gap: 5px;
            }

            .footer-content {
                align-items: start;
                flex-direction: column;
            }
        }

        @media (max-width: 380px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 190px;
            }
        }

    </style>
</head>

<body>

<!-- HEADER -->

<header class="header">
    <div class="container nav">

        <a href="../index.php" class="logo">
            Uni<span>Gear</span>.
        </a>

        <nav class="nav-links">
            <a href="../index.php">Home</a>
            <a href="index.php" class="active">Marketplace</a>
            <a href="../index.php#categories">Categories</a>
            <a href="../index.php#how-it-works">How it works</a>
        </nav>

        <?php if ($isLoggedIn): ?>

            <a href="../dashboard/index.php" class="nav-button">
                Dashboard
            </a>

        <?php else: ?>

            <a href="../auth/login.php" class="nav-button">
                Log in
            </a>

        <?php endif; ?>

    </div>
</header>


<!-- PAGE INTRO -->

<section class="page-intro">
    <div class="container">

        <div class="breadcrumb">
            <a href="../index.php">Home</a>
            / Marketplace
        </div>

        <div class="intro-row">

            <div>
                <h1>Student Marketplace</h1>

                <p>
                    Discover equipment shared by students.
                    Find what you need for your next project.
                </p>
            </div>

            <?php if ($isLoggedIn): ?>

                <a href="add.php" class="add-item-button">
                    + Share an item
                </a>

            <?php else: ?>

                <a href="../auth/register.php" class="add-item-button">
                    Join UniGear
                </a>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- FILTERS -->

<main>
    <div class="container">

        <section class="filter-panel">

            <div class="filter-title">
                Find the equipment you need
            </div>

            <form method="GET" class="filter-form">

                <input
                    type="text"
                    name="search"
                    class="input-field search-input"
                    placeholder="Search equipment, keywords..."
                    value="<?php echo e($search); ?>"
                >

                <select name="category" class="input-field">

                    <option value="">All Categories</option>

                    <?php foreach ($categories as $cat): ?>

                        <option
                            value="<?php echo (int)$cat['category_id']; ?>"
                            <?php echo ($category == $cat['category_id']) ? "selected" : ""; ?>
                        >
                            <?php echo e($cat['category_name']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <select name="available" class="input-field">

                    <option value="">All Items</option>

                    <option
                        value="yes"
                        <?php echo $available === "yes" ? "selected" : ""; ?>
                    >
                        Available Only
                    </option>

                </select>

                <button type="submit" class="search-button">
                    Search
                </button>

                <a href="index.php" class="reset-button">
                    Reset
                </a>

            </form>

        </section>


        <!-- RESULTS -->

        <div class="results-header">

            <div>
                <h2><?php echo e($selectedCategoryName); ?></h2>

                <p>
                    Showing
                    <span class="results-count"><?php echo count($items); ?></span>
                    items ·
                    <?php echo $availableCount; ?> available
                </p>
            </div>

            <p>
                Latest listings first
            </p>

        </div>


        <!-- PRODUCTS -->

        <section class="products-grid">

            <?php if (empty($items)): ?>

                <div class="empty-state">

                    <h3>No equipment found</h3>

                    <p>
                        Try changing your search or selecting another category.
                    </p>

                    <a href="index.php">
                        Clear filters
                    </a>

                </div>

            <?php else: ?>

                <?php foreach ($items as $item): ?>

                    <article class="product-card">

                        <div class="product-image">

                            <?php if (!empty($item["image"])): ?>

                                <img
                                    src="../assets/images/items/<?php echo e($item["image"]); ?>"
                                    alt="<?php echo e($item["item_name"]); ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <img
                                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80"
                                    alt="Electronic equipment"
                                    loading="lazy"
                                >

                            <?php endif; ?>

                            <span class="status-badge <?php echo $item["status"] !== "available" ? "unavailable" : ""; ?>">

                                <?php
                                echo $item["status"] === "available"
                                    ? "Available"
                                    : "Unavailable";
                                ?>

                            </span>

                        </div>


                        <div class="product-content">

                            <span class="product-category">
                                <?php echo e($item["category_name"]); ?>
                            </span>

                            <h3 class="product-name">
                                <?php echo e($item["item_name"]); ?>
                            </h3>

                            <p class="product-description">
                                <?php echo e($item["description"] ?: "No description provided."); ?>
                            </p>


                            <div class="product-details">

                                <span class="owner">
                                    Owner: <?php echo e($item["full_name"]); ?>
                                </span>

                                <span class="condition">
                                    <?php echo e($item["item_condition"] ?: "Not specified"); ?>
                                </span>

                            </div>


                            <?php if ($item["status"] !== "available"): ?>

                                <span class="unavailable-label">
                                    Currently unavailable
                                </span>

                            <?php elseif ($isLoggedIn && $item["owner_id"] == $currentUser): ?>

                                <span class="own-item-label">
                                    Your item
                                </span>

                            <?php elseif ($isLoggedIn): ?>

                                <a
                                    href="../requests/borrow.php?item_id=<?php echo (int)$item["item_id"]; ?>"
                                    class="product-action"
                                >
                                    Request to Borrow
                                </a>

                            <?php else: ?>

                                <a
                                    href="../auth/login.php"
                                    class="login-label"
                                >
                                    Log in to borrow
                                </a>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </div>
</main>


<!-- FOOTER -->

<footer class="footer">

    <div class="container footer-content">

        <a href="../index.php" class="footer-logo">
            Uni<span>Gear</span>.
        </a>

        <p>
            © <?php echo date("Y"); ?> UniGear. Built for student communities.
        </p>

        <a href="../dashboard/index.php" class="back-link">
            My Dashboard →
        </a>

    </div>

</footer>

</body>
</html>