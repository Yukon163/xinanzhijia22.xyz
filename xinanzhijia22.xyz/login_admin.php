<?php
session_start();
header('content-type:text/html;charset=utf-8');
require_once 'toolawd/login_db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $class = $_POST['class'];
    
    if (preg_match('/^[a-zA-Z0-9]{1,10}$/', $username) && preg_match('/^[a-zA-Z0-9]{1,10}$/', $password)) {
        $query = "SELECT admin_name, admin_psw FROM admin WHERE admin_name = '$username' AND admin_psw = '$password'";

        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $_SESSION['username_admin'] = $username;
    
            header('Location: /toolawd/ldfx_zip.php?class='.$class);
            exit;
        } else {
            $error_message = "用户名或密码错误，请重试。";
        }
    } else {
        $error_message = "用户名和密码只能由字母和数字组成且不可超过10个字符长度!!";
    }
}
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }
        h2 {
            color: #333;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            text-align: left;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            background: #007BFF;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>登录</h2>
        <form method="POST" action="">
            <input type="hidden" name="folderName" value="<?php echo htmlspecialchars($_GET['folderName']); ?>">
            <label for="username">用户名:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">密码:</label>
            <input type="password" id="password" name="password" required>
            
            <label for="class">班级:（填写数字 1 或 2）</label>
            <input type="text" id="class" name="class" required>
            
            <button type="submit">登录</button>
        </form>
    </div>
</body>
</html>
