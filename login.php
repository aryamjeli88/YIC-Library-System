<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - YIC Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>YIC Library System</h1>
    </header>
    <main>
        <div class="container">
            <h2>Login</h2>
            <form action="browse.php" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
                <p style="text-align:center">Don't have an account? <a href="register.php">Register</a></p>
            </form>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 Yanbu Industrial College</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>