<?php
include 'database.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
</head>

<body>

    <h2>Edit Student</h2>

    <form method="POST" action="update.php">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">
        <input type="text" name="name" value="<?= $student['name'] ?>" required>
        <input type="email" name="email" value="<?= $student['email'] ?>" required>
        <input type="text" name="course" value="<?= $student['course'] ?>" required>
        <button type="submit">Update</button>
    </form>

</body>

</html>