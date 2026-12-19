

<?php
require_once "../config/db.php";

$post_id = (int)($_GET["post_id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT comments.*, users.name
     FROM comments
     JOIN users ON comments.user_id = users.id
     WHERE comments.post_id=?
     ORDER BY comments.created_at DESC"
);

$stmt->bind_param("i", $post_id);
$stmt->execute();

$result = $stmt->get_result();
$comments = [];

while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}

header("Content-Type: application/json");
echo json_encode($comments);
?>
