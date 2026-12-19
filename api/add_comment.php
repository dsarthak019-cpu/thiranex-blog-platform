

<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) exit("Please login.");

$post_id = (int)($_POST["post_id"] ?? 0);
$comment = trim($_POST["comment"] ?? "");

if ($post_id <= 0 || $comment === "") exit("Invalid comment.");

$check = $conn->prepare("SELECT id FROM posts WHERE id=?");
$check->bind_param("i", $post_id);
$check->execute();

if (!$check->get_result()->fetch_assoc()) exit("Post not found.");

$stmt = $conn->prepare(
    "INSERT INTO comments (post_id,user_id,comment) VALUES (?,?,?)"
);
$stmt->bind_param("iis", $post_id, $_SESSION["user_id"], $comment);

if ($stmt->execute()) {
    header("Location: ../post.php?id=" . $post_id);
    exit;
}
echo "Comment failed.";
?>
