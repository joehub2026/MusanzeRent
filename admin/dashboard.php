<?php
require_once '../config.php';
require_once '../includes/auth.php';
requireAdmin();

// fetch recent listings
$stmt = $conn->prepare("SELECT id, title, price, sector, bedrooms, created_at FROM houses ORDER BY created_at DESC LIMIT 10");
$stmt->execute();
$result = $stmt->get_result();
$houses = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MusanzeRent</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p><a href="add-house.php" class="btn-primary">Add New House</a> | <a href="logout.php">Logout</a></p>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>Price</th><th>Sector</th><th>Bedrooms</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if (!empty($houses)): ?>
            <?php foreach ($houses as $house): ?>
                <tr>
                    <td><?php echo $house['id']; ?></td>
                    <td><?php echo htmlspecialchars($house['title']); ?></td>
                    <td><?php echo number_format($house['price']); ?></td>
                    <td><?php echo htmlspecialchars($house['sector']); ?></td>
                    <td><?php echo $house['bedrooms']; ?></td>
                    <td><?php echo $house['created_at']; ?></td>
                    <td>
                        <a href="edit-house.php?id=<?php echo $house['id']; ?>">Edit</a> |
                        <a href="delete-house.php?id=<?php echo $house['id']; ?>" onclick="return confirm('Delete this listing?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">No listings yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>