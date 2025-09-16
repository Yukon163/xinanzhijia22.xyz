<?php
session_start();
header('content-type:text/html;charset=utf-8');

$path = './file';
$result_dir = scanDirectories($path);
require_once 'toolawd/login_db_connect.php';

function scanDirectories($path) {
    global $result_dir;

    $files = scandir($path);

    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            if (is_dir($path . '/' . $file)) {
                $result_dir[] = basename($file);
                scanDirectories($path . '/' . $file);
            }
        }
    }

    return $result_dir;
}
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文件夹列表</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 350px;
        }
        h2 {
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin: 10px 0;
        }
        a {
            text-decoration: none;
            color: #007BFF;
            font-size: 18px;
            transition: color 0.3s;
        }
        a:hover {
            color: #0056b3;
        }
    </style>
    <script>
        function handleDirectoryClick(folderName) {
            window.location.href = 'login_admin.php?folderName=' + encodeURIComponent(folderName);
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>当前网站有以下文件夹:</h2>
        <ul>
            <?php
            for ($i = 0; $i < count($result_dir); $i++) {
                if ($result_dir[$i] === "ldfx") {
                    echo '<li><a href="#" onclick="handleDirectoryClick(\'' . $result_dir[$i] . '\')">' . $result_dir[$i] . '</a></li>';
                    break;
                }
            }
            ?>
        </ul>
    </div>
</body>
</html>
