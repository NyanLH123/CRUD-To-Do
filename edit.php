<?php
require 'config.php';
if ($_POST) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $id = $_POST['id'];

    $pdostatement = $pdo->prepare("UPDATE todo SET Title='$title', Description='$desc' WHERE ID='$id'");
    $result = $pdostatement->execute();
    if ($result) {
        echo "<script>
            alert('To-Do updated successfully');
            window.location.href = 'index.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Error: Data not updated');</script>";
    }
} else {
    $pdostatement = $pdo->prepare('SELECT * FROM todo WHERE ID=' . $_GET['id']);
    $pdostatement->execute();
    $result = $pdostatement->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="card">

    </div>
</body>

<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Edit New ToDo</h2>
            </div>
            <div class="card-body">
                    <form class="" action="" method="post">
                    <input type="hidden" name="id" value="<?php echo $result[0]['ID'] ?>">
                    <div class="form-group mb-3">
                        <label for="">Title</label>
                        <input type="text" class="form-control" name="title" value="<?php echo $result[0]['Title'] ?>"
                            required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="8"
                            cols="80"><?php echo $result[0]['Description'] ?></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <input type="submit" class="btn btn-primary" name="" value="UPDATE">
                        <a href="index.php" type="button" class="btn btn-warning" name="">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>