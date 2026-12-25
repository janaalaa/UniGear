
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT items.*, categories.category_name
    FROM items
    JOIN categories ON items.category_id = categories.category_id
    WHERE items.owner_id = ?
    ORDER BY items.created_at DESC
");

$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Items - UniGear</title>
</head>

<body>

    <h1>My Items</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <a href="add.php">Add New Item</a>
    <a href="../dashboard/index.php">Back to Dashboard</a>

    <hr>

    <?php if (count($items) > 0): ?>

        <?php foreach ($items as $item): ?>

            <div>

                <?php if (!empty($item["image"])): ?>

                    <img
                        src="../assets/images/items/<?php echo htmlspecialchars($item["image"]); ?>"
                        width="150"
                        alt="Item Image"
                    >

                <?php endif; ?>

                <h3>
                    <?php echo htmlspecialchars($item["item_name"]); ?>
                </h3>

                <p>
                    Category:
                    <?php echo htmlspecialchars($item["category_name"]); ?>
                </p>

                <p>
                    Description:
                    <?php echo htmlspecialchars($item["description"] ?? "No description"); ?>
                </p>

                <p>
                    Condition:
                    <?php echo htmlspecialchars($item["item_condition"] ?? "Not specified"); ?>
                </p>

                <p>
                    Status:
                    <?php echo htmlspecialchars($item["status"]); ?>
                </p>

                <a href="edit.php?id=<?php echo $item['item_id']; ?>">
                    Edit
                </a>

                <form method="POST" action="delete.php"
                    onsubmit="return confirm('Are you sure you want to delete this item?');">

                    <input
                        type="hidden"
                        name="item_id"
                        value="<?php echo $item['item_id']; ?>"
                    >

                    <button type="submit">Delete</button>

                </form>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You haven't added any items yet.</p>

    <?php endif; ?>

</body>
</html>
