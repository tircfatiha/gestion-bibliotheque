<?php
include 'config.php';
$results = null;

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $conn->prepare("
        SELECT title, author, isbn, quantity
        FROM books
        WHERE title LIKE ? OR author LIKE ?
    ");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  
    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            border-radius: 15px;
        }
        h2 {
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4"> Search Books</h2>

        <form method="get" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Title or Author" required>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Search</button>
            </div>
        </form>

        <?php if ($results && $results->num_rows > 0) { ?>
        <table class="table table-striped table-hover mt-4">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $results->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['title'] ?></td>
                    <td><?= $row['author'] ?></td>
                    <td><?= $row['isbn'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php } ?>
    </div>
</div>

</body>
</html>
