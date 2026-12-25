
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_items.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$item_id = $_POST["item_id"] ?? 0;

$stmt = $conn->prepare("
    DELETE FROM items
    WHERE item_id = ? AND owner_id = ?
");

$stmt->execute([$item_id, $user_id]);

header("Location: my_items.php?deleted=success");
exit;
?>