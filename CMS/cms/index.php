<?php require_once 'function.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Site</title>
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; background: #f0f2f5; margin: 0; }
        nav { background: #2c3e50; padding: 15px 10%; display: flex; gap: 20px; }
        nav a { color: white; text-decoration: none; font-weight: bold; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
        .post { background: white; border-radius: 10px; overflow: hidden; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .post img { width: 100%; height: 400px; object-fit: cover; }
        .post-info { padding: 25px; }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <?php $menus = mysqli_query($conn, "SELECT * FROM categories"); while($m = mysqli_fetch_assoc($menus)) echo "<a href='index.php?cat={$m['id']}'>{$m['cat_name']}</a>"; ?>
</nav>

<div class="container">
    <?php
    $cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
    $sql = ($cat > 0) ? "SELECT * FROM articles WHERE cat_id=$cat ORDER BY id DESC" : "SELECT * FROM articles ORDER BY id DESC";
    $res = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($res)): ?>
        <div class="post">
            <img src="uploads/<?= $row['image'] ?>">
            <div class="post-info">
                <h2><?= $row['title'] ?></h2>
                <div><?= $row['content'] ?></div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>