<?php
require 'db.php';
require 'functions.php';

/* ------------------ HANDLE FORM SUBMISSION ------------------ */

// CREATE
if (isset($_POST['create'])) {
    createUser($pdo, $_POST['name'], $_POST['email']);
}

// UPDATE
if (isset($_POST['update'])) {
    updateUser($pdo, $_POST['id'], $_POST['name'], $_POST['email']);
}

// DELETE
if (isset($_POST['delete'])) {
    deleteUser($pdo, $_POST['id']);
}

// GET ALL USERS
$users = getUsers($pdo);
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD</title>
</head>
<body>

<h2>Create User</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <button type="submit" name="create">Create</button>
</form>

<hr>

<h2>All Users</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['name']; ?></td>
            <td><?= $user['email']; ?></td>
            <td>
                <!-- UPDATE FORM -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $user['id']; ?>">
                    <input type="text" name="name" value="<?= $user['name']; ?>" required>
                    <input type="email" name="email" value="<?= $user['email']; ?>" required>
                    <button type="submit" name="update">Update</button>
                </form>

                <!-- DELETE FORM -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $user['id']; ?>">
                    <button type="submit" name="delete"
                        onclick="return confirm('Delete this user?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>