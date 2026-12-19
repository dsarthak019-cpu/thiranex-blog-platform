
<!DOCTYPE html>
<html>
<head>
    <title>Register - Thiranex Blog</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Create Account</h2>

    <form action="api/register.php" method="POST">
        <input
            type="text"
            name="name"
            placeholder="Full Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password (minimum 8 characters)"
            minlength="8"
            required
        >

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
