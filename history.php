<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Borrowing History</h1>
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
            <h2>Your Loans</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Title">Database Systems</td>
                        <td data-label="Due Date">2026-05-10</td>
                        <td data-label="Status">Active</td>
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