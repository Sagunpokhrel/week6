<?php
require_once __DIR__ . '/db.php';

// Search functionality
$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $query = "SELECT * FROM books WHERE category LIKE '%$search%'";
} else {
    $query = "SELECT * FROM books";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Library Management System</h2>

<!-- Add Book Form -->
<form action="add_book.php" method="post" class="form-box">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Add Book</button>
</form>

<!-- Search Form -->
<form method="get" class="form-box">
    <input type="text" name="search" placeholder="Search by Category">
    <button type="submit">Search</button>
</form>

<!-- Book Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['book_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
                <a href="delete_book.php?id=<?php echo $row['book_id']; ?>" class="delete-btn">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
