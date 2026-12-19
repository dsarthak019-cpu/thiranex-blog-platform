

<?php
session_start();
require_once __DIR__ . "/config/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT posts.*, users.name FROM posts
     JOIN users ON posts.user_id = users.id
     WHERE posts.id=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    exit("Post not found.");
}

$comments = $conn->prepare(
    "SELECT comments.*, users.name FROM comments
     JOIN users ON comments.user_id = users.id
     WHERE comments.post_id=?
     ORDER BY comments.created_at DESC"
);
$comments->bind_param("i", $id);
$comments->execute();
$data = $comments->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Post</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Thiranex Blog</h1>
    <a href="index.php">Home</a>
    <?php if (isset($_SESSION["user_id"])): ?>
        <a href="dashboard.php">Dashboard</a>
    <?php endif; ?>
</header>

<main>
    <div class="post">
        <h2><?= htmlspecialchars($post["title"]) ?></h2>
        <p><?= nl2br(htmlspecialchars($post["content"])) ?></p>
        <small>By <?= htmlspecialchars($post["name"]) ?></small>
    </div>

    <h2>Comments</h2>

    <?php if (isset($_SESSION["user_id"])): ?>
        <form action="api/add_comment.php" method="POST">
            <input type="hidden" name="post_id" value="<?= $id ?>">
            <textarea name="comment" placeholder="Write a comment..." required></textarea>
            <button type="submit">Submit Comment</button>
        </form>
    <?php else: ?>
        <p><a href="login.php">Login</a> to comment.</p>
    <?php endif; ?>

    <?php while ($c = $data->fetch_assoc()): ?>
        <div class="post">
            <strong><?= htmlspecialchars($c["name"]) ?></strong>

            <p><?= nl2br(htmlspecialchars($c["comment"])) ?></p>

            <?php if (
                isset($_SESSION["user_id"]) &&
                (int)$_SESSION["user_id"] === (int)$c["user_id"]
            ): ?>

                <form action="api/edit_comment.php" method="POST">
                    <input type="hidden" name="id" value="<?= (int)$c["id"] ?>">
                    <input type="hidden" name="post_id" value="<?= $id ?>">
                    <textarea name="comment" required><?= htmlspecialchars($c["comment"]) ?></textarea>
                    <button type="submit">Update Comment</button>
                </form>

                <form action="api/delete_comment.php" method="POST"
                      onsubmit="return confirm('Delete this comment?');">
                    <input type="hidden" name="id" value="<?= (int)$c["id"] ?>">
                    <input type="hidden" name="post_id" value="<?= $id ?>">
                    <button type="submit">Delete Comment</button>
                </form>

            <?php endif; ?>
        </div>
    <?php endwhile; ?>

</main>
</body>
</html>
