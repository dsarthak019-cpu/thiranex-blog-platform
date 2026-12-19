

<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) exit("Login required.");

$id = (int)($_POST["id"] ?? 0);

$stmt = $conn->prepare(
    "DELETE FROM posts WHERE id=? AND user_id=?"
);
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();

header("Location: ../dashboard.php");
exit;
?>
