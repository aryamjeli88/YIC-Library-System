<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Library Catalog</h1>
    </header>
    <nav>
        <ul>
            <li><a href="browse.php">Browse</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="login.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <div class="container">
            <h2>Find a Book</h2>
            <form action="" method="GET">
                <input type="text" placeholder="Search by title or author..." required>
                <button type="submit">Search</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Book Title">Web Development</td>
                        <td data-label="Author">John Smith</td>
                        <td data-label="Action"><button style="padding:5px">Borrow</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 Yanbu Industrial College</p>
    </footer>
</body>
</html>