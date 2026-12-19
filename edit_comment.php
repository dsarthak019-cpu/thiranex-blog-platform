
<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION["user_id"])) {
    exit("Please login.");
}

$id = (int)($_POST["id"] ?? 0);
$comment = trim($_POST["comment"] ?? "");

if ($id <= 0 || $comment === "") {
    exit("Invalid comment.");
}

$stmt = $conn->prepare(
    "UPDATE comments SET comment=? WHERE id=? AND user_id=?"
);

$stmt->bind_param("sii", $comment, $id, $_SESSION["user_id"]);

if ($stmt->execute()) {
    header("Location: ../post.php?id=" . (int)($_POST["post_id"] ?? 0));
    exit;
}

exit("Comment update failed.");
?>
