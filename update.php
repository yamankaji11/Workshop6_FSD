<?php
include 'database.php';

$stmt = $conn->prepare(
    "UPDATE students SET name=?, email=?, course=? WHERE id=?"
);
$stmt->execute([
    $_POST['name'],
    $_POST['email'],
    $_POST['course'],
    $_POST['id']
]);

header("Location: index.php");
