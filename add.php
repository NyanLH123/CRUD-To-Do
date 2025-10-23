<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    
    // Remove single quotes around table name
    $sql = "INSERT INTO todo (Title, Description) VALUES (:title, :description)";
    $pdostatement = $pdo->prepare($sql);
    $result = $pdostatement->execute(array('title'=>$title, 'description'=>$desc));
    
    if ($result) {
        // Fixed: Proper JavaScript with redirect
        echo "<script>
            alert('New To-Do saved successfully');
            window.location.href = 'index.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Error: Data not saved');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New ToDo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Create New ToDo</h2>
            </div>
            <div class="card-body">
                <form action="add.php" method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="index.php" class="btn btn-warning">Back</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
