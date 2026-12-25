
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT
        br.*,
        i.item_name,
        i.image,
        u.full_name AS owner_name,
        u.email AS owner_email,
        r.review_id
    FROM borrow_requests br
    JOIN items i ON br.item_id = i.item_id
    JOIN users u ON i.owner_id = u.user_id
    LEFT JOIN reviews r
        ON r.request_id = br.request_id
        AND r.reviewer_id = br.borrower_id
    WHERE br.borrower_id = ?
    ORDER BY br.request_date DESC
");

$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Borrow Requests - UniGear</title>
</head>

<body>

    <h1>My Borrow Requests</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <a href="../dashboard/index.php">Back to Dashboard</a>

    <hr>

    <?php if (count($requests) > 0): ?>

        <?php foreach ($requests as $request): ?>

            <div>

                <?php if (!empty($request["image"])): ?>
                    <img
                        src="../assets/images/items/<?php echo htmlspecialchars($request["image"]); ?>"
                        width="120"
                        alt="Item Image"
                    >
                <?php endif; ?>

                <h3>
                    <?php echo htmlspecialchars($request["item_name"]); ?>
                </h3>

                <p>
                    Owner:
                    <?php echo htmlspecialchars($request["owner_name"]); ?>
                </p>

                <p>
                    Owner Email:
                    <?php echo htmlspecialchars($request["owner_email"]); ?>
                </p>

                <p>
                    Start Date:
                    <?php echo htmlspecialchars($request["start_date"]); ?>
                </p>

                <p>
                    End Date:
                    <?php echo htmlspecialchars($request["end_date"]); ?>
                </p>

                <p>
                    Request Date:
                    <?php echo htmlspecialchars($request["request_date"]); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($request["status"]); ?>
                </p>

                <?php if ($request["status"] === "completed"): ?>

                    <?php if (empty($request["review_id"])): ?>

                        <a href="../reviews/add.php?request_id=<?php echo $request['request_id']; ?>">
                            Review Owner
                        </a>

                    <?php else: ?>

                        <p>You have already reviewed this owner.</p>

                    <?php endif; ?>

                <?php endif; ?>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You haven't made any borrowing requests yet.</p>

    <?php endif; ?>

</body>
</html>