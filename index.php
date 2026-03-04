<!DOCTYPE html>
<html lang="hu">
<?php include_once('connection.php');
$sql_posts = "SELECT * FROM posts";
$sql_comments = "SELECT * FROM comments";
?>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="../blog/style.css">
    <title>Az én blogom</title>
</head>
<body>
    <div class="blog_side">
        <p>Blog oldal</p>
        <!-- posts loop -->
        <div class="post_div">
            <div class="content_div">
                <p>Helló <strong>emberek</strong>!</p>
            </div>
            <!-- comments loop -->
            <div class="comment_div">
                <p>Komment</p>
            </div>
        </div>
    </div>
    <div class="sidebar">
        <p>Oldalsáv</p>
    </div>
</body>
<script src="menu.js"></script>
</html>