

<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) exit("Login required.");

$id = (int)($_POST["id"] ?? 0);
$title = trim($_POST["title"] ?? "");
$content = trim($_POST["content"] ?? "");

$stmt = $conn->prepare(
    "UPDATE posts SET title=?, content=? WHERE id=? AND user_id=?"
);
$stmt->bind_param("ssii", $title, $content, $id, $_SESSION["user_id"]);

if ($stmt->execute() && $stmt->affected_rows >= 0) {
    header("Location: ../dashboard.php");
    exit;
}
echo "Update failed.";
?>
