
<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"])) {
    exit("Please login first.");
}

$id = (int)($_POST["id"] ?? 0);
$post_id = (int)($_POST["post_id"] ?? 0);

if ($id <= 0 || $post_id <= 0) {
    exit("Invalid request.");
}

$stmt = $conn->prepare(
    "DELETE FROM comments WHERE id=? AND user_id=? AND post_id=?"
);

$stmt->bind_param("iii", $id, $_SESSION["user_id"], $post_id);
$stmt->execute();

header("Location: ../post.php?id=" . $post_id);
exit;
?>
