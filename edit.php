<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $content = $_POST['content'];

    $conn->query("UPDATE posts SET title='$title', author='$author', content='$content' WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Edit Post</h2>

<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
    Author: <input type="text" name="author" value="<?php echo $row['author']; ?>"><br><br>
    Content: <textarea name="content"><?php echo $row['content']; ?></textarea><br><br>
    <button type="submit">Update</button>
</form>