<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $request_id = $_POST["request_id"] ?? 0;
    $action = $_POST["action"] ?? "";

    // Check that this request belongs to an item owned by the logged-in user
    $stmt = $conn->prepare("
        SELECT br.*, i.owner_id
        FROM borrow_requests br
        JOIN items i ON br.item_id = i.item_id
        WHERE br.request_id = ? AND i.owner_id = ?
    ");

    $stmt->execute([$request_id, $user_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        $message = "Request not found or access denied.";

    } elseif ($request["status"] !== "pending" && $action !== "complete") {
        $message = "This request has already been processed.";

    } elseif ($action === "approve" && $request["status"] === "pending") {

        // Check for overlapping approved requests
        $stmt = $conn->prepare("
            SELECT COUNT(*)
            FROM borrow_requests
            WHERE item_id = ?
            AND status = 'approved'
            AND request_id != ?
            AND start_date <= ?
            AND end_date >= ?
        ");

        $stmt->execute([
            $request["item_id"],
            $request_id,
            $request["end_date"],
            $request["start_date"]
        ]);

        if ($stmt->fetchColumn() > 0) {
            $message = "This item already has an approved request during these dates.";

        } else {
            $stmt = $conn->prepare("
                UPDATE borrow_requests
                SET status = 'approved'
                WHERE request_id = ?
            ");

            $stmt->execute([$request_id]);

            $message = "Request approved successfully!";
        }

    } elseif ($action === "reject" && $request["status"] === "pending") {

        $stmt = $conn->prepare("
            UPDATE borrow_requests
            SET status = 'rejected'
            WHERE request_id = ?
        ");

        $stmt->execute([$request_id]);

        $message = "Request rejected successfully!";

    } elseif ($action === "complete" && $request["status"] === "approved") {

        $stmt = $conn->prepare("
            UPDATE borrow_requests
            SET status = 'completed'
            WHERE request_id = ?
        ");

        $stmt->execute([$request_id]);

        $message = "Request marked as completed successfully!";

    } else {
        $message = "Invalid action.";
    }
}

// Get requests for items owned by the logged-in user
$stmt = $conn->prepare("
    SELECT
        br.*,
        i.item_name,
        u.full_name AS borrower_name,
        u.email AS borrower_email
    FROM borrow_requests br
    JOIN items i ON br.item_id = i.item_id
    JOIN users u ON br.borrower_id = u.user_id
    WHERE i.owner_id = ?
    ORDER BY br.request_date DESC
");

$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Received Requests - UniGear</title>
</head>

<body>

    <h1>Received Borrow Requests</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <a href="../dashboard/index.php">Back to Dashboard</a>

    <hr>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (count($requests) > 0): ?>

        <?php foreach ($requests as $request): ?>

            <div>

                <h3>
                    Item:
                    <?php echo htmlspecialchars($request["item_name"]); ?>
                </h3>

                <p>
                    Borrower:
                    <?php echo htmlspecialchars($request["borrower_name"]); ?>
                </p>

                <p>
                    Email:
                    <?php echo htmlspecialchars($request["borrower_email"]); ?>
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
                    Status:
                    <?php echo htmlspecialchars($request["status"]); ?>
                </p>

                <?php if ($request["status"] === "pending"): ?>

                    <form method="POST">

                        <input type="hidden" name="request_id"
                            value="<?php echo $request['request_id']; ?>">

                        <button type="submit" name="action" value="approve">
                            Approve
                        </button>

                        <button type="submit" name="action" value="reject">
                            Reject
                        </button>

                    </form>

                <?php elseif ($request["status"] === "approved"): ?>

                    <form method="POST"
                        onsubmit="return confirm('Confirm that the item has been returned?');">

                        <input type="hidden" name="request_id"
                            value="<?php echo $request['request_id']; ?>">

                        <button type="submit" name="action" value="complete">
                            Mark as Returned
                        </button>

                    </form>

                <?php endif; ?>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You haven't received any borrowing requests yet.</p>

    <?php endif; ?>

</body>
</html>