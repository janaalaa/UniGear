<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$item_id = $_GET["id"] ?? 0;

$stmt = $conn->prepare("
    SELECT * FROM items
    WHERE item_id = ? AND owner_id = ?
");
$stmt->execute([$item_id, $user_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found or access denied.");
}

$categories = $conn->query(
    "SELECT * FROM categories"
)->fetchAll(PDO::FETCH_ASSOC);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["item_name"]);
    $category_id = $_POST["category_id"];
    $description = trim($_POST["description"]);
    $condition = $_POST["item_condition"];
    $status = $_POST["status"];

    if ($name === "") {
        $message = "Item name is required.";
    } elseif (!in_array($status, ["available", "unavailable"])) {
        $message = "Invalid item status.";
    } else {

        $stmt = $conn->prepare("
            UPDATE items
            SET item_name = ?,
                category_id = ?,
                description = ?,
                item_condition = ?,
                status = ?
            WHERE item_id = ? AND owner_id = ?
        ");

        $stmt->execute([
            $name,
            $category_id,
            $description,
            $condition,
            $status,
            $item_id,
            $user_id
        ]);

        header("Location: my_items.php?updated=success");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item - UniGear</title>
</head>
<body>

<h1>Edit Item</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Item Name</label><br>
    <input type="text" name="item_name"
        value="<?php echo htmlspecialchars($item['item_name']); ?>"
        required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo $category['category_id']; ?>"
                <?php echo $category['category_id'] == $item['category_id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category['category_name']); ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Description</label><br>
    <textarea name="description"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea><br><br>

    <label>Condition</label><br>
    <select name="item_condition">
        <?php foreach (["New", "Good", "Fair", "Poor"] as $condition): ?>
            <option value="<?php echo $condition; ?>"
                <?php echo $item['item_condition'] == $condition ? 'selected' : ''; ?>>
                <?php echo $condition; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Availability Status</label><br>
    <select name="status">
        <option value="available"
            <?php echo $item['status'] == 'available' ? 'selected' : ''; ?>>
            Available
        </option>

        <option value="unavailable"
            <?php echo $item['status'] == 'unavailable' ? 'selected' : ''; ?>>
            Unavailable
        </option>
    </select><br><br>

    <button type="submit">Save Changes</button>

</form>

<br>
<a href="my_items.php">Back to My Items</a>

</body>
</html>