<?php
$conn = mysqli_connect("localhost","root","","simple_cms");

// =====================
// ADD ARTICLE
// =====================
if(isset($_POST['add_article'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $cat_id = (int)$_POST['cat_id'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $newName = time() . "_" . $image;
    move_uploaded_file($tmp, "uploads/" . $newName);

    mysqli_query($conn, "INSERT INTO articles(title,cat_id,image,content) 
    VALUES('$title','$cat_id','$newName','$content')");

    header("Location: admin.php?page=articles");
}

// =====================
// UPDATE ARTICLE
// =====================
if(isset($_POST['update_article'])){
    $id = (int)$_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $cat_id = (int)$_POST['cat_id'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);

        mysqli_query($conn, "UPDATE articles 
        SET title='$title', cat_id='$cat_id', image='$image', content='$content'
        WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE articles 
        SET title='$title', cat_id='$cat_id', content='$content'
        WHERE id=$id");
    }

    header("Location: admin.php?page=articles");
}

// =====================
// DELETE ARTICLE
// =====================
if(isset($_GET['delete_art'])){
    $id = (int)$_GET['delete_art'];
    mysqli_query($conn, "DELETE FROM articles WHERE id=$id");
    header("Location: admin.php?page=articles");
}

// =====================
// ADD MENU
// =====================
if(isset($_POST['add_category'])){
    $name = mysqli_real_escape_string($conn, $_POST['cat_name']);
    mysqli_query($conn, "INSERT INTO categories(cat_name) VALUES('$name')");
    header("Location: admin.php?page=menus");
}

// =====================
// UPDATE MENU
// =====================
if(isset($_POST['update_menu'])){
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['cat_name']);
    mysqli_query($conn, "UPDATE categories SET cat_name='$name' WHERE id=$id");
    header("Location: admin.php?page=menus");
}

// =====================
// DELETE MENU
// =====================
if(isset($_GET['delete_menu'])){
    $id = (int)$_GET['delete_menu'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
    header("Location: admin.php?page=menus");
}
?>