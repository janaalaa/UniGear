<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

$stmt = $conn->query("SELECT * FROM categories ORDER BY category_name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["item_name"]);
    $category = $_POST["category_id"];
    $description = trim($_POST["description"]);
    $condition = $_POST["item_condition"];

    if (
        empty($name) || empty($category) ||
        empty($description) || empty($condition)
    ) {
        $message = "Please fill in all required fields.";

    } elseif (!ctype_digit($category)) {
        $message = "Invalid category.";

    } elseif (empty($_FILES["image"]["name"])) {
        $message = "Please upload an item image.";

    } else {

        $file = $_FILES["image"];
        $allowedTypes = ["image/jpeg", "image/png", "image/webp"];
        $fileType = mime_content_type($file["tmp_name"]);

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $message = "Image upload failed.";

        } elseif (!in_array($fileType, $allowedTypes)) {
            $message = "Only JPG, PNG and WEBP images are allowed.";

        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $message = "Image must be smaller than 2MB.";

        } else {

            $extensions = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $filename = bin2hex(random_bytes(16)) . "." . $extensions[$fileType];

            $uploadPath = "../assets/images/items/" . $filename;

            if (move_uploaded_file($file["tmp_name"], $uploadPath)) {

                $sql = "INSERT INTO items
                        (owner_id, category_id, item_name, description, item_condition, image)
                        VALUES (?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $_SESSION["user_id"],
                    $category,
                    $name,
                    $description,
                    $condition,
                    $filename
                ]);

                $message = "Item added successfully!";

            } else {
                $message = "Could not save the image.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UniGear - Add Item</title>
</head>
<body>

    <h1>Add New Item</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="item_name"
               placeholder="Item Name" required>
        <br><br>

        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category["category_id"]; ?>">
                    <?php echo htmlspecialchars($category["category_name"]); ?>
                </option>
            <?php endforeach; ?>

        </select>
        <br><br>

        <textarea name="description"
                  placeholder="Item Description" required></textarea>
        <br><br>

        <select name="item_condition" required>
            <option value="">Select Condition</option>
            <option value="New">New</option>
            <option value="Like New">Like New</option>
            <option value="Good">Good</option>
            <option value="Fair">Fair</option>
        </select>
        <br><br>

        <label>Upload Item Image:</label>
        <input type="file" name="image"
               accept="image/jpeg,image/png,image/webp" required>
        <br><br>

        <button type="submit">Add Item</button>

    </form>

    <br>
    <a href="../dashboard/index.php">Back to Dashboard</a>

</body>
</html>