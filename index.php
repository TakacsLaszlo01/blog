<!DOCTYPE html>
<html lang="hu">
<?php include_once('connection.php');
$sql_posts = "SELECT id, title, content, user, date FROM posts";
$sql_comments = "SELECT post_id, comment_id, c.content, c.user, c.date FROM comments AS c
    INNER JOIN posts AS p ON (p.id = post_id) WHERE post_id = ?";
$stmt = $conn->prepare($sql_comments);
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
            <div class="comment_div">
                <p>Új Komment</p>
            </div>
        </div>

        <?php
        $result = $conn->query($sql_posts);
        while($row = $result->fetch()) {
            $id = $row["id"];
            $user = $row["user"];
            $date = $row["date"];
            $title = $row["title"];
            $content = $row["content"]; ?>
        <div class="post_div">
            <p><?=$row["content"]?></p>
            <?php
            $params = [$id];
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            foreach ($data as $comment_row) { ?>
                <div class="comment_div">
                    <p><?=$comment_row["content"]?></p>
                </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
    <div class="sidebar">
        <p>Oldalsáv</p>
    </div>
</body>
<script src="menu.js"></script>
</html>