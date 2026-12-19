

<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM posts WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$posts = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<h1>My Dashboard</h1>
<a href="index.php">Home</a>
<a href="api/logout.php">Logout</a>
</header>

<main>
<h2>Welcome, <?= htmlspecialchars($_SESSION["name"]) ?></h2>

<div class="container">
<h3>Create New Blog</h3>
<form action="api/create_post.php" method="POST">
<input name="title" placeholder="Blog Title" required>
<textarea name="content" placeholder="Write your blog..." required></textarea>
<button type="submit">Publish Blog</button>
</form>
</div>

<h2>My Posts</h2>

<?php while($post=$posts->fetch_assoc()): ?>
<div class="post">
<h3><?= htmlspecialchars($post["title"]) ?></h3>
<a href="post.php?id=<?= $post["id"] ?>">View</a>

<form action="api/update_post.php" method="POST">
<input type="hidden" name="id" value="<?= $post["id"] ?>">
<input name="title" value="<?= htmlspecialchars($post["title"]) ?>" required>
<textarea name="content" required><?= htmlspecialchars($post["content"]) ?></textarea>
<button>Update</button>
</form>

<form action="api/delete_post.php" method="POST">
<input type="hidden" name="id" value="<?= $post["id"] ?>">
<button class="delete">Delete</button>
</form>
</div>
<?php endwhile; ?>
</main>
</body>
</html>
