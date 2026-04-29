<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - YIC Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Admin Portal</h1>
    </header>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage_books.php">Manage Books</a></li>
            <li><a href="login.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <section class="container">
            <h2>System Overview</h2>
            <div style="display: flex; justify-content: space-around; flex-wrap: wrap;">
                <div style="padding: 20px; background: #e7f3ff; border-radius: 10px; margin: 10px;">
                    <h3>Total Books</h3>
                    <p>150</p>
                </div>
                <div style="padding: 20px; background: #e7f3ff; border-radius: 10px; margin: 10px;">
                    <h3>Active Borrows</h3>
                    <p>45</p>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Yanbu Industrial College</p>
    </footer>
</body>
</html>