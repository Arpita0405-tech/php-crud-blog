<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $content = $_POST['content'];

    $conn->query("INSERT INTO posts (title, author, content) VALUES ('$title', '$author', '$content')");

    header("Location: index.php");
}
?>

<h2>Add Post</h2>

<form method="POST">
    Title: <input type="text" name="title"><br><br>
    Author: <input type="text" name="author"><br><br>
    Content: <textarea name="content"></textarea><br><br>
    <button type="submit">Save</button>
</form>