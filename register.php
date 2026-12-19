
<?php
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../register.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8
) {
    exit("Invalid details. Password must be at least 8 characters.");
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $email, $hash);
    $stmt->execute();

    $_SESSION["registration_message"] =
        "Registration successful! Please login.";

    header("Location: ../login.php");
    exit;

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        exit("This email is already registered. Please login.");
    }

    error_log($e->getMessage());
    exit("Registration failed. Please try again.");
}
?>
