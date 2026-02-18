<?php
require_once '../config.php';
require_once '../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM houses WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$house = $result->fetch_assoc();

if (!$house) {
    echo '<p>House not found.</p>';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $sector = trim($_POST['sector'] ?? '');
    $bedrooms = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms = (int)($_POST['bathrooms'] ?? 0);
    $features = trim($_POST['features'] ?? '');

    // handle uploads (replace if new files provided)
    for ($i = 1; $i <= 3; $i++) {
        if (!empty($_FILES['image'.$i]['name'])) {
            $target = '../uploads/' . basename($_FILES['image'.$i]['name']);
            if (move_uploaded_file($_FILES['image'.$i]['tmp_name'], $target)) {
                $house['image'.$i] = '/uploads/' . basename($_FILES['image'.$i]['name']);
            }
        }
    }

    if ($title && $price && $sector) {
        $stmt = $conn->prepare("UPDATE houses SET title=?, description=?, price=?, sector=?, bedrooms=?, bathrooms=?, features=?, image1=?, image2=?, image3=? WHERE id=?");
        $stmt->bind_param('ssisiisssi', $title, $description, $price, $sector, $bedrooms, $bathrooms, $features, $house['image1'], $house['image2'], $house['image3'], $id);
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
    <title>Edit House - MusanzeRent Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Edit House</h1>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($house['title']); ?>" required>
        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($house['description']); ?></textarea>
        <label>Price (RWF)</label>
        <input type="number" name="price" value="<?php echo htmlspecialchars($house['price']); ?>" required>
        <label>Sector</label>
        <input type="text" name="sector" value="<?php echo htmlspecialchars($house['sector']); ?>" required>
        <label>Bedrooms</label>
        <input type="number" name="bedrooms" value="<?php echo htmlspecialchars($house['bedrooms']); ?>">
        <label>Bathrooms</label>
        <input type="number" name="bathrooms" value="<?php echo htmlspecialchars($house['bathrooms']); ?>">
        <label>Features</label>
        <input type="text" name="features" value="<?php echo htmlspecialchars($house['features']); ?>">
        <label>Image 1</label>
        <input type="file" name="image1">
        <label>Image 2</label>
        <input type="file" name="image2">
        <label>Image 3</label>
        <input type="file" name="image3">
        <button type="submit" class="btn-primary">Update House</button>
    </form>
</body>
</html>