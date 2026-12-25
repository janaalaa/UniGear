
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Get average rating and total reviews
$stmt = $conn->prepare("
    SELECT
        COUNT(*) AS total_reviews,
        AVG(rating) AS average_rating
    FROM reviews
    WHERE reviewed_id = ?
");

$stmt->execute([$user_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get all reviews received by the user
$stmt = $conn->prepare("
    SELECT
        reviews.*,
        users.full_name AS reviewer_name,
        items.item_name
    FROM reviews
    JOIN users ON reviews.reviewer_id = users.user_id
    JOIN borrow_requests ON reviews.request_id = borrow_requests.request_id
    JOIN items ON borrow_requests.item_id = items.item_id
    WHERE reviews.reviewed_id = ?
    ORDER BY reviews.created_at DESC
");

$stmt->execute([$user_id]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Reviews - UniGear</title>
</head>

<body>

    <h1>My Reviews</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <a href="../dashboard/index.php">Back to Dashboard</a>

    <hr>

    <h2>Rating Summary</h2>

    <p>
        Total Reviews:
        <?php echo $stats["total_reviews"]; ?>
    </p>

    <p>
        Average Rating:
        <?php echo $stats["average_rating"] !== null
            ? number_format((float)$stats["average_rating"], 1) . " / 5"
            : "No ratings yet"; ?>
    </p>

    <hr>

    <h2>Received Reviews</h2>

    <?php if (count($reviews) > 0): ?>

        <?php foreach ($reviews as $review): ?>

            <div>

                <h3>
                    <?php echo htmlspecialchars($review["item_name"]); ?>
                </h3>

                <p>
                    Reviewer:
                    <?php echo htmlspecialchars($review["reviewer_name"]); ?>
                </p>

                <p>
                    Rating:
                    <?php echo str_repeat("★", (int)$review["rating"]); ?>
                    <?php echo $review["rating"]; ?>/5
                </p>

                <p>
                    Comment:
                    <?php echo htmlspecialchars($review["comment"] ?? "No comment"); ?>
                </p>

                <p>
                    Date:
                    <?php echo htmlspecialchars($review["created_at"]); ?>
                </p>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You haven't received any reviews yet.</p>

    <?php endif; ?>

</body>
</html>