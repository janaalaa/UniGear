<?php
session_start();
require_once "../config/database.php";

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$item_id = $_GET["item_id"] ?? "";

$message = "";

// Validate item ID
if (!ctype_digit((string)$item_id) || $item_id <= 0) {
    die("Invalid item ID.");
}

// Get item information
$stmt = $conn->prepare("
    SELECT items.*, users.full_name AS owner_name
    FROM items
    JOIN users ON items.owner_id = users.user_id
    WHERE items.item_id = ?
");

$stmt->execute([$item_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

// Process borrowing request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $start_date = $_POST["start_date"] ?? "";
    $end_date = $_POST["end_date"] ?? "";

    if (empty($start_date) || empty($end_date)) {
        $message = "Please select both dates.";

    } elseif ($start_date < date("Y-m-d") || $end_date < $start_date) {
        $message = "Please select valid dates.";

    } elseif ($item["owner_id"] == $user_id) {
        $message = "You cannot borrow your own item.";

    } elseif ($item["status"] !== "available") {
        $message = "This item is not available.";

    } else {

        // Check for overlapping approved requests
        $check = $conn->prepare("
            SELECT COUNT(*)
            FROM borrow_requests
            WHERE item_id = ?
            AND status = 'approved'
            AND start_date <= ?
            AND end_date >= ?
        ");

        $check->execute([$item_id, $end_date, $start_date]);

        $overlap = $check->fetchColumn();

        if ($overlap > 0) {
            $message = "This item is already booked during these dates.";

        } else {

            // Create borrowing request
            $insert = $conn->prepare("
                INSERT INTO borrow_requests
                (item_id, borrower_id, start_date, end_date)
                VALUES (?, ?, ?, ?)
            ");

            $insert->execute([
                $item_id,
                $user_id,
                $start_date,
                $end_date
            ]);

            $message = "Your borrowing request was sent successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrow Item - UniGear</title>
</head>
<body>

    <h1>Borrow Item</h1>

    <h2><?php echo htmlspecialchars($item["item_name"]); ?></h2>

    <p>Owner: <?php echo htmlspecialchars($item["owner_name"]); ?></p>

    <p>Status: <?php echo htmlspecialchars($item["status"]); ?></p>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (
        $item["owner_id"] != $user_id &&
        $item["status"] === "available"
    ): ?>

        <form method="POST">

            <label>Start Date:</label>
            <input type="date" name="start_date" required>

            <br><br>

            <label>End Date:</label>
            <input type="date" name="end_date" required>

            <br><br>

            <button type="submit">Send Borrow Request</button>

        </form>

    <?php endif; ?>

    <br>

    <a href="../items/index.php">Back to Items</a>

</body>
</html>