<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "blog");

// agar login nahi hai → login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM posts WHERE id=$id");
    header("Location: index.php");
    exit();
}

// FETCH POSTS
$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
</head>
<body>

<h1>My Blog</h1>

<!-- USER + LOGOUT -->
<p>
    Welcome, <?php echo $_SESSION['user']; ?> |
    <a href="logout.php">Logout</a>
</p>

<!-- ADD POST -->
<a href="create.php">+ Add New Post</a>

<hr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>

    <h2><?php echo $row['title']; ?></h2>
    <p><b>Author:</b> <?php echo $row['author']; ?></p>
    <p><?php echo $row['content']; ?></p>
    <small><?php echo $row['created_at']; ?></small><br>

    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="index.php?delete=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure?')">Delete</a>

    <hr>

<?php
    }
} else {
    echo "No posts found";
}
?>

</body>
</html>