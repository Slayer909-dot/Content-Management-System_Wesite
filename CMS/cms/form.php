<?php
session_start();

$error = "";
$success="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $correct_user = "admin";
    $correct_pass = "123";

    if ($username === $correct_user && $password === $correct_pass) {
        $_SESSION["user"] = $username;
        header("Location: admin.php");
        $success="Successfuly";
        exit();
    } else {
        $error = "ព័ត៌មានមិនត្រឹមត្រូវ!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- CSS នៅក្នុងនេះតែម្តង -->
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center; /* កណ្តាលផ្ដេក */
            align-items: center;     /* កណ្តាលបញ្ឈរ */
            background: #f2f2f2;
            font-family: Arial;
        }

        .login-box {
            width: 300px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
            text-align: center;
        }

        .login-box input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }

        .login-box button {
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .login-box button:hover {
            background: darkgreen;
        }

        .error {
            color: red;
        }
    </style>

</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required >
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>