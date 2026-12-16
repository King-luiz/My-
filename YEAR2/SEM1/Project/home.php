<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = $_POST['content'];
    $stmt = $pdo->prepare("INSERT INTO user_data (user_id, content) VALUES (?, ?)");
    $stmt->execute([$user_id, $content]);
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM user_data WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
}

$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM user_data WHERE user_id = ? AND content LIKE ?");
$stmt->execute([$user_id, "%$search%"]);
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Home</title>
</head>
<body>
    <div class="container">
        <h2>Welcome, User!</h2>
        
        <form action="home.php" method="POST">
            <textarea name="content" placeholder="Enter content"></textarea>
            <button type="submit">Save</button>
        </form>

        <form action="home.php" method="GET">
            <input type="text" name="search" placeholder="Search data" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <tr>
                <th>Content</th>
                <th>Action</th>
            </tr>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['content']); ?></td>
                    <td><a href="home.php?delete_id=<?php echo $row['id']; ?>">Delete</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
