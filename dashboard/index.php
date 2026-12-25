<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$full_name = $_SESSION["full_name"];

// Count user's items
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM items
    WHERE owner_id = ?
");
$stmt->execute([$user_id]);
$my_items = $stmt->fetchColumn();

// Count pending received requests
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM borrow_requests
    JOIN items ON borrow_requests.item_id = items.item_id
    WHERE items.owner_id = ?
    AND borrow_requests.status = 'pending'
");
$stmt->execute([$user_id]);
$pending_requests = $stmt->fetchColumn();

// Count user's borrowing requests
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM borrow_requests
    WHERE borrower_id = ?
");
$stmt->execute([$user_id]);
$my_requests = $stmt->fetchColumn();

// Get available items count
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM items
    WHERE owner_id = ?
    AND status = 'available'
");
$stmt->execute([$user_id]);
$available_items = $stmt->fetchColumn();

$first_name = explode(" ", trim($full_name))[0];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | UniGear</title>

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
            --green: #16866B;
            --green-light: #E8F5F0;
            --blue-light: #EEF2FF;
            --coral-light: #FFF0EC;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        /* Layout */

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */

        .sidebar {
            width: 250px;
            background: var(--navy);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 10px;
            margin-bottom: 55px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            background: var(--coral);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .nav-label {
            color: #AAB7CA;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 14px;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 9px;
            color: #CFD7E4;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,0.11);
            color: white;
        }

        .nav-link.active {
            border-left: 3px solid var(--coral);
            padding-left: 11px;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.13);
            margin-bottom: 20px;
        }

        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            color: #F5B4A7;
            font-size: 13px;
            font-weight: 600;
            border-radius: 9px;
            transition: 0.2s;
        }

        .logout-link:hover {
            background: rgba(240,120,97,0.12);
        }

        /* Main Content */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 34px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 38px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb span {
            color: var(--ink);
            font-weight: 700;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: var(--blue-light);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
        }

        .profile-info small {
            color: var(--muted);
            font-size: 11px;
        }

        /* Welcome Section */

        .welcome-section {
            background: var(--navy);
            border-radius: 16px;
            padding: 35px 38px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 34px;
        }

        .welcome-section::after {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: 70px;
            top: -145px;
        }

        .welcome-section::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            right: 110px;
            bottom: -130px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-tag {
            color: #F6A493;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .welcome-content h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .welcome-content p {
            color: #CBD5E3;
            font-size: 13px;
            line-height: 1.7;
        }

        .welcome-button {
            background: var(--coral);
            color: white;
            padding: 13px 20px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            position: relative;
            z-index: 1;
            transition: 0.2s;
        }

        .welcome-button:hover {
            background: #E9674F;
            transform: translateY(-2px);
        }

        /* Section Heading */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* Statistics */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 21px;
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(23,43,77,0.06);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 19px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .icon-blue {
            background: var(--blue-light);
            color: var(--blue);
        }

        .icon-coral {
            background: var(--coral-light);
            color: var(--coral);
        }

        .icon-green {
            background: var(--green-light);
            color: var(--green);
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1;
        }

        .stat-title {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
            font-weight: 500;
        }

        .stat-label {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        /* Main Grid */

        .content-grid {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 20px;
            align-items: stretch;
        }

        .panel {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 24px;
        }

        /* Quick Actions */

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .action-card {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 17px;
            transition: 0.2s;
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .action-card:hover {
            border-color: var(--blue);
            background: #FAFBFF;
            transform: translateY(-2px);
        }

        .action-icon {
            width: 37px;
            height: 37px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .action-text h3 {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .action-text p {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.5;
        }

        /* Account Panel */

        .account-panel {
            display: flex;
            flex-direction: column;
        }

        .account-intro {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .account-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid var(--line);
        }

        .account-item:last-child {
            border-bottom: none;
        }

        .account-item span {
            color: var(--muted);
            font-size: 12px;
        }

        .account-item strong {
            font-size: 12px;
            color: var(--navy);
        }

        .availability {
            color: var(--green) !important;
            background: var(--green-light);
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 10px !important;
        }

        .account-footer {
            margin-top: auto;
            padding-top: 20px;
        }

        .account-link {
            display: block;
            text-align: center;
            background: var(--blue-light);
            color: var(--blue);
            border-radius: 8px;
            padding: 12px;
            font-size: 11px;
            font-weight: 700;
            transition: 0.2s;
        }

        .account-link:hover {
            background: var(--blue);
            color: white;
        }

        /* Footer */

        .page-footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 11px;
        }

        /* Responsive */

        @media (max-width: 1100px) {

            .main-content {
                padding: 30px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .dashboard-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .nav-links {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-label {
                margin-bottom: 10px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 10px;
            }

            .main-content {
                padding: 22px 16px;
            }

            .topbar {
                margin-bottom: 24px;
            }

            .welcome-section {
                padding: 25px;
                align-items: flex-start;
                flex-direction: column;
                gap: 20px;
            }

            .welcome-content h1 {
                font-size: 23px;
            }

            .welcome-section::after,
            .welcome-section::before {
                display: none;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 24px;
            }

            .panel {
                padding: 17px;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .profile-info {
                display: none;
            }

            .page-footer {
                flex-direction: column;
                gap: 8px;
            }

        }

        @media (max-width: 380px) {

            .stats-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>
</head>

<body>

<div class="dashboard-layout">

    <!-- Sidebar -->

    <aside class="sidebar">

        <a href="../index.php" class="brand">
            <div class="brand-icon">U</div>
            <div class="brand-name">UniGear</div>
        </a>

        <div class="nav-label">Workspace</div>

        <nav class="nav-links">

            <a href="index.php" class="nav-link active">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="../items/index.php" class="nav-link">
                <span class="nav-icon">⌕</span>
                Browse Equipment
            </a>

            <a href="../items/my_items.php" class="nav-link">
                <span class="nav-icon">▤</span>
                My Items
            </a>

            <a href="../items/add.php" class="nav-link">
                <span class="nav-icon">＋</span>
                Add New Item
            </a>

            <a href="../requests/index.php" class="nav-link">
                <span class="nav-icon">⇄</span>
                Received Requests
            </a>

            <a href="../requests/my_requests.php" class="nav-link">
                <span class="nav-icon">◷</span>
                My Borrow Requests
            </a>

            <a href="../reviews/index.php" class="nav-link">
                <span class="nav-icon">☆</span>
                My Reviews
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-divider"></div>

            <a href="../auth/logout.php" class="logout-link">
                <span class="nav-icon">↪</span>
                Log Out
            </a>

        </div>

    </aside>


    <!-- Main Content -->

    <main class="main-content">

        <!-- Topbar -->

        <div class="topbar">

            <div class="breadcrumb">
                Workspace / <span>Dashboard</span>
            </div>

            <div class="profile">

                <div class="profile-avatar">
                    <?php echo strtoupper(substr($first_name, 0, 1)); ?>
                </div>

                <div class="profile-info">
                    <strong>
                        <?php echo htmlspecialchars($full_name); ?>
                    </strong>

                    <small>Student Account</small>
                </div>

            </div>

        </div>


        <!-- Welcome -->

        <section class="welcome-section">

            <div class="welcome-content">

                <div class="welcome-tag">
                    YOUR UNIGEAR WORKSPACE
                </div>

                <h1>
                    Welcome back, <?php echo htmlspecialchars($first_name); ?>.
                </h1>

                <p>
                    Manage your equipment, track borrowing requests,
                    and connect with students across your university.
                </p>

            </div>

            <a href="../items/add.php" class="welcome-button">
                + List an Equipment
            </a>

        </section>


        <!-- Statistics -->

        <div class="section-heading">

            <div>
                <h2>Dashboard Overview</h2>
                <p>Here's what's happening with your account.</p>
            </div>

        </div>


        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-blue">▤</div>
                    <span class="stat-label">YOUR LISTINGS</span>
                </div>

                <div class="stat-number">
                    <?php echo $my_items; ?>
                </div>

                <div class="stat-title">My Items</div>

            </div>


            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-coral">⇄</div>
                    <span class="stat-label">NEEDS ATTENTION</span>
                </div>

                <div class="stat-number">
                    <?php echo $pending_requests; ?>
                </div>

                <div class="stat-title">Pending Requests</div>

            </div>


            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-green">◷</div>
                    <span class="stat-label">YOUR ACTIVITY</span>
                </div>

                <div class="stat-number">
                    <?php echo $my_requests; ?>
                </div>

                <div class="stat-title">My Borrow Requests</div>

            </div>


            <div class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon icon-blue">✓</div>
                    <span class="stat-label">READY TO SHARE</span>
                </div>

                <div class="stat-number">
                    <?php echo $available_items; ?>
                </div>

                <div class="stat-title">Available Items</div>

            </div>

        </section>


        <!-- Main Dashboard Sections -->

        <div class="content-grid">

            <!-- Quick Actions -->

            <section class="panel">

                <div class="section-heading">

                    <div>
                        <h2>Quick Actions</h2>
                        <p>Everything you need, one click away.</p>
                    </div>

                </div>


                <div class="actions-grid">


                    <a href="../items/add.php" class="action-card">

                        <div class="action-icon icon-coral">＋</div>

                        <div class="action-text">
                            <h3>Add New Item</h3>
                            <p>Share equipment with other students.</p>
                        </div>

                    </a>


                    <a href="../items/index.php" class="action-card">

                        <div class="action-icon icon-blue">⌕</div>

                        <div class="action-text">
                            <h3>Browse Equipment</h3>
                            <p>Find tools and equipment to borrow.</p>
                        </div>

                    </a>


                    <a href="../requests/index.php" class="action-card">

                        <div class="action-icon icon-coral">⇄</div>

                        <div class="action-text">
                            <h3>Received Requests</h3>
                            <p>Review requests for your items.</p>
                        </div>

                    </a>


                    <a href="../requests/my_requests.php" class="action-card">

                        <div class="action-icon icon-green">◷</div>

                        <div class="action-text">
                            <h3>My Borrow Requests</h3>
                            <p>Track the equipment you requested.</p>
                        </div>

                    </a>


                    <a href="../items/my_items.php" class="action-card">

                        <div class="action-icon icon-blue">▤</div>

                        <div class="action-text">
                            <h3>Manage My Items</h3>
                            <p>Edit or manage your listings.</p>
                        </div>

                    </a>


                    <a href="../reviews/index.php" class="action-card">

                        <div class="action-icon icon-coral">☆</div>

                        <div class="action-text">
                            <h3>My Reviews</h3>
                            <p>See feedback from other students.</p>
                        </div>

                    </a>


                </div>

            </section>


            <!-- Account Summary -->

            <section class="panel account-panel">

                <div class="section-heading">

                    <div>
                        <h2>Account Summary</h2>
                        <p>Your current platform activity.</p>
                    </div>

                </div>


                <p class="account-intro">
                    Your UniGear account gives you access to a student
                    community where equipment can be shared and borrowed.
                </p>


                <div class="account-item">
                    <span>Account Status</span>
                    <strong class="availability">Active</strong>
                </div>


                <div class="account-item">
                    <span>Total Listed Items</span>
                    <strong><?php echo $my_items; ?></strong>
                </div>


                <div class="account-item">
                    <span>Available Items</span>
                    <strong><?php echo $available_items; ?></strong>
                </div>


                <div class="account-item">
                    <span>Pending Requests</span>
                    <strong><?php echo $pending_requests; ?></strong>
                </div>


                <div class="account-footer">

                    <a href="../items/my_items.php" class="account-link">
                        Manage Your Equipment →
                    </a>

                </div>

            </section>

        </div>


        <!-- Footer -->

        <footer class="page-footer">

            <span>© 2026 UniGear. All rights reserved.</span>

            <span>Built for students, powered by sharing.</span>

        </footer>

    </main>

</div>

</body>
</html>