<?php require_once 'function.php'; ?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Admin CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#full-editor',
        plugins: 'advlist autolink lists link image charmap preview code table wordcount',
        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | table code',
        height: 300, branding: false, promotion: false
      });
    </script>
    <style>
        :root { --dark: #44a1ff; --blue: #3498db; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Kantumruy Pro', 'Segoe UI'; }
        body { display: flex; background: #f4f7f6; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--dark); color: white; position: fixed; height: 100%; }
        .sidebar-brand { padding: 25px; text-align: center; font-size: 20px; border-bottom: 1px solid #18538e; }
        .sidebar-menu { list-style: none; padding: 10px 0; }
        .sidebar-menu li a { color: #e7f4fd; text-decoration: none; padding: 15px 25px; display: block; }
        .sidebar-menu li a.active { background: #0378ed; color: white; border-left: 4px solid var(--blue); }
        .main { margin-left: 250px; flex: 1; padding: 30px; }
        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; color: white; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-green { background: #2ecc71; } .btn-blue { background: var(--blue); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>

<?php $page = $_GET['page'] ?? 'dashboard'; ?>

<div class="sidebar">
    <div class="sidebar-brand">ADMIN PANEL</div>
    <ul class="sidebar-menu">
        <li><a href="admin.php" class="<?= $page == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="admin.php?page=articles" class="<?= $page == 'articles' || $page == 'edit_art' ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> Articles</a></li>
        <li><a href="admin.php?page=menus" class="<?= $page == 'menus' ? 'active' : '' ?>"><i class="fas fa-bars"></i> Menus</a></li>
        <li><a href="index.php" target="_blank"><i class="fas fa-globe"></i> View Site</a></li>
    </ul>
</div>

<div class="main">
    <?php if ($page == 'dashboard'): ?>
        <h1>Dashboard</h1>
        <div style="display:flex; gap:20px; margin-top:20px;">
            <div class="card" style="flex:1;"><h3>Articles: <?= mysqli_num_rows(mysqli_query($conn,"SELECT id FROM articles")) ?></h3></div>
            <div class="card" style="flex:1;"><h3>Menus: <?= mysqli_num_rows(mysqli_query($conn,"SELECT id FROM categories")) ?></h3></div>
        </div>

    <?php elseif ($page == 'articles'): ?>
        <h1>Articles</h1>
        <div class="card">
            <h3>Add New Article</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Title" required>
                <select name="cat_id" required>
                    <option value="">Select Menu</option>
                    <?php $res = mysqli_query($conn, "SELECT * FROM categories"); while($c = mysqli_fetch_assoc($res)) echo "<option value='{$c['id']}'>{$c['cat_name']}</option>"; ?>
                </select>
                <label>Featured Image:</label>
                <input type="file" name="image" accept="image/*" required>
                <textarea id="full-editor" name="content"></textarea>
                <button type="submit" name="add_article" class="btn btn-green">Publish</button>
            </form>
        </div>
        <div class="card">
            <table>
                <thead><tr><th>Image</th><th>Title</th><th>Action</th></tr></thead>
                <tbody>
                    <?php $arts = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC"); while($row = mysqli_fetch_assoc($arts)): ?>
                    <tr>
                        <td><img src="uploads/<?= $row['image'] ?>" width="60" style="border-radius:4px;"></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td>
                            <a href="admin.php?page=edit_art&id=<?= $row['id'] ?>" style="color:orange; margin-right:10px;"><i class="fas fa-edit"></i></a>
                            <a href="function.php?delete_art=<?= $row['id'] ?>" style="color:red;" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($page == 'edit_art'): 
        $id = (int)$_GET['id'];
        $art = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM articles WHERE id=$id"));
    ?>
        <h1>Edit Article</h1>
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $art['id'] ?>">
                <input type="text" name="title" value="<?= $art['title'] ?>" required>
                <select name="cat_id" required>
                    <?php $res = mysqli_query($conn, "SELECT * FROM categories"); while($c = mysqli_fetch_assoc($res)) {
                        $sel = ($c['id'] == $art['cat_id']) ? 'selected' : '';
                        echo "<option value='{$c['id']}' $sel>{$c['cat_name']}</option>";
                    } ?>
                </select>
                <td>
                    <?php if(!empty($row['image'])): ?>
                        <img src="uploads/<?= $row['image'] ?>" width="20" height="20" style="object-fit: cover; border-radius:4px;">
                    <?php else: ?>
                        <small>គ្មានរូបភាព</small>
                    <?php endif; ?>
                    <textarea id="full-editor" name="content"><?= $art['content'] ?></textarea>
                    <button type="submit" name="update_article" class="btn btn-blue">Update</button>
                </td>
                
            </form>
        </div>

    <?php elseif ($page == 'menus'): ?>
        <h1>Menus</h1>
        <div class="card">
            <form method="POST" style="display:flex; gap:10px;">
                <input type="text" name="cat_name" placeholder="Menu Name" required>
                <button type="submit" name="add_category" class="btn btn-blue" style="margin-top:10px;">Add</button>
            </form>
            <table>
                <thead><tr><th>Name</th><th>Action</th></tr></thead>
                <tbody>
                    <?php $res = mysqli_query($conn, "SELECT * FROM categories"); while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?= $row['cat_name'] ?></td>
                        <td><a href="function.php?delete_menu=<?= $row['id'] ?>" style="color:red;" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>