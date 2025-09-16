<?php
session_start();
header('content-type:text/html;charset=utf-8');
$path = './file';
$result_dir = scanDirectories($path);
$zip = new ZipArchive();
require 'toolawd/login_db_connect.php';//连接数据库
// $_SESSION['loginflag'] ="";
function scanDirectories($path) {
    global $result_dir;

    // 获取指定路径下的所有文件和目录
    $files = scandir($path);

    // 遍历文件和目录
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

// session_start(); // 启用 session

if (isset($_POST['username']) && isset($_POST['password'])) {
    // 获取用户输入的用户名和密码
    $username = $_POST['username'];
    $pwd = $_POST['password'];

    // 验证用户名和密码格式
    // if (preg_match('/^[a-zA-Z0-9]{1,10}$/', $username) && preg_match('/^[a-zA-Z0-9]{1,10}$/', $pwd)) {
    if (TRUE) {
        // 数据库验证
        // $con = mysqli_connect('localhost', 'root', '', 'your_database'); // 修改为你的数据库信息
        if (!$con) {
            die("数据库连接失败：" . mysqli_connect_error());
        }

        $sql = "SELECT admin_name,admin_psw FROM admin WHERE admin_name='$username' AND admin_psw='$pwd';";
        $result = mysqli_query($con, $sql);
        $row = mysqli_num_rows($result);

        if (!$row) {
            echo "$row";
            echo "<script>alert('账号不存在或密码错误');</script>";
        } else {
            // $_SESSION['username'] = $username;
            // echo "<script>alert('Welcome To Our Big Family!!!');location='./helloainhome.php'</script>";
            // $_SESSION['loginflag'] = "flag";
            // echo "<script>
            //             alert('Welcome!!!');
            //             let choice = prompt('请输入数字: 1 或 2 (班)：');
            //             if (choice === '1') {
            //                 $class_index =  1;
            //             } else if (choice === '2') {
            //                 $class_index = 2;
            //             } else {
            //                 alert('无效输入，请重新登录。');
            //             }
            //       </script>";
            $class_index =  1;
            $folderPath = $path . '/' . $username;
            if (is_dir($folderPath)) {
                $zip = new ZipArchive();
                // $zipFilename = tempnam(sys_get_temp_dir(), 'zip');
                // $zipFilename = $username.'_'.$class_index.'.zip';
                $zipFilename = sys_get_temp_dir() . '/' . $username.'_'.$class_index.'.zip';
                if ($zip->open($zipFilename, ZipArchive::CREATE) === TRUE){
                    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folderPath), RecursiveIteratorIterator::LEAVES_ONLY);
                    
                    $fileMap = [];
                    
                    foreach ($files as $file) {
                        if (!$file->isDir()) {
                            $filePath = $file->getRealPath();
                            $fileName = basename($filePath);
                            
                            // 解析文件名
                            if (preg_match('/^(\d+)_([^_]+)_(.*?)_(\d+)\.pdf$/', $fileName, $matches)) {
                                $studentID = $matches[1];
                                $studentName = $matches[2];
                                $other = $matches[3];
                                $timestamp = $matches[4];
                
                                // 使用学号和其他信息作为键来存储文件路径
                                if (!isset($fileMap[$studentID]) || $timestamp > $fileMap[$studentID]['timestamp']) {
                                    $fileMap[$studentID] = [
                                        'path' => $filePath,
                                        'timestamp' => $timestamp,
                                        'filename' => $fileName,
                                    ];
                                }
                            }
                        }
                    }
                
                    // 选择奇数学号或偶数学号文件
                    $selectedFiles = array_filter($fileMap, function($studentID) {
                        return ($studentID % 2 === 0); // 选择偶数学号文件
                    }, ARRAY_FILTER_USE_KEY);
                
                    foreach ($selectedFiles as $fileInfo) {
                        $zip->addFile($fileInfo['path'], $fileInfo['filename']);
                    }
                
                    $zip->close();
                
                    // 提供下载
                    header('Content-Type: application/zip');
                    header('Accept: application/zip');
                    header('Content-Disposition: attachment; filename="'.basename($zipFilename).'"');
                    header('Content-Length: ' . filesize($zipFilename));
                    readfile($zipFilename);
                    unlink($zipFilename); // 删除临时文件
                    exit;
                } else {
                    echo "无法创建压缩包";
                }
            } else {
                echo "文件夹不存在";
            }
        }
    } else {
        echo "<script>alert('用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>文件夹列表</title>
    <script>
        // 处理目录点击事件，弹出输入密码框
        function handleDirectoryClick(folderName) {
            let password = prompt('请输入密码:');
            if (password !== null && password.trim() !== '') {
                // 创建一个隐藏表单，将用户名和密码提交到后端
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = '';

                let usernameInput = document.createElement('input');
                usernameInput.type = 'hidden';
                usernameInput.name = 'username';
                // usernameInput.value = folderName;

                let passwordInput = document.createElement('input');
                passwordInput.type = 'hidden';
                passwordInput.name = 'password';
                // passwordInput.value = password;

                form.appendChild(usernameInput);
                form.appendChild(passwordInput);

                document.body.appendChild(form);
                form.submit();
            } else {
                alert('密码不能为空!');
            }
        }
    </script>
</head>
<body>
    <h2>当前网站有以下文件夹:</h2>
    <ul>
        <?php
        // 使用 for 循环输出所有找到的文件夹，并为目录名称绑定点击事件
        for ($i = 0; $i < count($result_dir); $i++) {
            echo '<li><a href="#" onclick="handleDirectoryClick(\'' . $result_dir[$i] . '\')">' . $result_dir[$i] . '</a></li>';
        }
        ?>
    </ul>
</body>
</html>
