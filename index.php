

<?php
session_start();
require_once "config/db.php";

$result = $conn->query(
    "SELECT posts.*, users.name FROM posts
     JOIN users ON posts.user_id=users.id
     ORDER BY posts.created_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Thiranex Blog</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<h1>Thiranex Blog</h1>
<nav>
<a href="index.php">Home</a>
<?php if(isset($_SESSION["user_id"])): ?>
<a href="dashboard.php">Dashboard</a>
<a href="api/logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
</nav>
</header>

<main>
<h2>Latest Blogs</h2>

<?php while($post = $result->fetch_assoc()): ?>
<div class="post">
<h2><?= htmlspecialchars($post["title"]) ?></h2>
<p><?= nl2br(htmlspecialchars(substr($post["content"],0,250))) ?></p>
<small>By <?= htmlspecialchars($post["name"]) ?></small>
<br>
<a href="post.php?id=<?= $post["id"] ?>">Read More & Comments</a>
</div>
<?php endwhile; ?>

</main>
</body>
</html>
