
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$request_id = $_GET["request_id"] ?? $_POST["request_id"] ?? 0;

// Get completed request
$stmt = $conn->prepare("
    SELECT br.*, i.item_name, i.owner_id
    FROM borrow_requests br
    JOIN items i ON br.item_id = i.item_id
    WHERE br.request_id = ?
    AND br.borrower_id = ?
    AND br.status = 'completed'
");

$stmt->execute([$request_id, $user_id]);
$request = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    die("Request not found or not eligible for review.");
}

// Check if already reviewed
$stmt = $conn->prepare("
    SELECT review_id FROM reviews
    WHERE request_id = ? AND reviewer_id = ?
");

$stmt->execute([$request_id, $user_id]);

if ($stmt->fetch()) {
    die("You have already reviewed this request.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $rating = (int)($_POST["rating"] ?? 0);
    $comment = trim($_POST["comment"] ?? "");

    if ($rating < 1 || $rating > 5) {
        $message = "Please select a valid rating.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO reviews
            (request_id, reviewer_id, reviewed_id, rating, comment)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $request_id,
            $user_id,
            $request["owner_id"],
            $rating,
            $comment
        ]);

        header("Location: ../requests/my_requests.php?reviewed=success");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review Item Owner - UniGear</title>
</head>
<body>

    <h1>Review Item Owner</h1>

    <h3><?php echo htmlspecialchars($request["item_name"]); ?></h3>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <input type="hidden" name="request_id"
            value="<?php echo $request_id; ?>">

        <label>Rating</label><br>

        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="1">1 Star</option>
            <option value="2">2 Stars</option>
            <option value="3">3 Stars</option>
            <option value="4">4 Stars</option>
            <option value="5">5 Stars</option>
        </select>

        <br><br>

        <label>Comment</label><br>

        <textarea name="comment" rows="4"></textarea>

        <br><br>

        <button type="submit">Submit Review</button>

    </form>

    <br>

    <a href="my_requests.php">Back to My Requests</a>

</body>
</html>