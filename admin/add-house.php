<?php
require_once '../config.php';
require_once '../includes/auth.php';
requireAdmin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $sector = trim($_POST['sector'] ?? '');
    $bedrooms = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms = (int)($_POST['bathrooms'] ?? 0);
    $features = trim($_POST['features'] ?? '');

    // handle uploads
    $images = [];
    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_FILES['image'.$i]['name'])) {
            $target = '../uploads/' . basename($_FILES['image'.$i]['name']);
            if (move_uploaded_file($_FILES['image'.$i]['tmp_name'], $target)) {
                $images[$i] = '/uploads/' . basename($_FILES['image'.$i]['name']);
            }
        }
    }

    if ($title && $price && $sector) {
        $stmt = $conn->prepare("INSERT INTO houses (title, description, price, sector, bedrooms, bathrooms, features, image1, image2, image3) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssisiisss', $title, $description, $price, $sector, $bedrooms, $bathrooms, $features, $images[1] ?? '', $images[2] ?? '', $images[3] ?? '');
        if ($stmt->execute()) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    } else {
        $error = 'Please fill required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add House - MusanzeRent Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Add New House</h1>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Description</label>
        <textarea name="description"></textarea>
        <label>Price (RWF)</label>
        <input type="number" name="price" required>
        <label>Sector</label>
        <input type="text" name="sector" required>
        <label>Bedrooms</label>
        <input type="number" name="bedrooms">
        <label>Bathrooms</label>
        <input type="number" name="bathrooms">
        <label>Features</label>
        <input type="text" name="features">
        <label>Image 1</label>
        <input type="file" name="image1">
        <label>Image 2</label>
        <input type="file" name="image2">
        <label>Image 3</label>
        <input type="file" name="image3">
        <button type="submit" class="btn-primary">Add House</button>
    </form>
</body>
</html>