<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - YIC Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Library Management</h1>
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
            <h2>Add New Book</h2>
            <form action="add_book.php" method="POST">
                <input type="text" placeholder="Book Title" required>
                <input type="text" placeholder="Author" required>
                <input type="number" placeholder="Quantity" required>
                <button type="submit">Add Book</button>
            </form>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Yanbu Industrial College</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>