<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Halaman Login</h2>

    <?php if (isset($_GET['error'])): ?>
        <p style="color: red;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <form action="proses_login.php" method="post">
        <div>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
        </div>

        <div>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
        </div>

        <button type="submit">Login</button>
    </form>

    <p><a href="register.php">Belum punya akun? Register di sini</a></p>
</body>
</html>