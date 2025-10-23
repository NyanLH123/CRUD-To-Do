<?php
require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Home</title>
</head>

<body>
    <?php
    $pdostatement = $pdo->prepare('SELECT * FROM todo ORDER BY ID DESC');
    $pdostatement->execute();
    $result = $pdostatement->fetchAll();
    ?>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title mb-3">Home Page - ToDo</h2>

            <div>
                <a href="add.php" type="button" class="btn btn-success">Create New</a>
            </div>

            <table class="table table-striped mb-3 mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result) {
                        foreach ($result as $value) {
                            ?>
                            <tr>
                                <td><?php echo $value['ID']; ?></td>
                                <td><?php echo $value['Title']; ?></td>
                                <td><?php echo $value['Description']; ?></td>
                                <td><?php echo date("Y-m-d", strtotime($value['Created At'])); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $value['ID']; ?>" type="button"
                                        class="btn btn-warning">Edit</a>
                                    <a href="delete.php?id=<?php echo $value['ID']; ?>" type="button" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">No records found</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>