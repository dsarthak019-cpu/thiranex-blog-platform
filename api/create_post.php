

<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    exit("Please login first.");
}

$title = trim($_POST["title"] ?? "");
$content = trim($_POST["content"] ?? "");

if ($title === "" || $content === "") {
    exit("Title and content are required.");
}

$stmt = $conn->prepare("INSERT INTO posts (user_id,title,content) VALUES (?,?,?)");
$stmt->bind_param("iss", $_SESSION["user_id"], $title, $content);

if ($stmt->execute()) {
    header("Location: ../dashboard.php");
    exit;
}
echo "Post creation failed.";
?>
