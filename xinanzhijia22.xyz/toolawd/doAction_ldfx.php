<?php
session_start();
echo '<script>alert("结课了"); window.location.href = "../upload.php";</script>';
// if ($_FILES['myFile2']['error'] > 0) {
//     echo '<script>alert("文件上传错误： ' . $_FILES['myFile2']['error'] . '"); window.location.href = "../upload.php";</script>';
// // if () {
// //     echo '<script>alert("作业已截止"); window.location.href = "../upload.php";</script>';
// } else {
//     $fileName = $_FILES['myFile2']['name'];
//     $fileType = $_FILES['myFile2']['type'];
//     $fileSize = $_FILES['myFile2']['size'];
//     $fileTmpName = $_FILES['myFile2']['tmp_name'];
    
//     $allowedExtensions = ["pdf"];
//     $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    
//     if (!in_array(strtolower($extension), $allowedExtensions)) {
//         echo '<script>alert("不允许的文件类型！"); window.location.href = "../upload.php";</script>';
//         exit;
//     }
//     $allowedPattern = '/^([A-Z]\d{8})_[\x{4e00}-\x{9fa5}]{1,3}_(reLab|rePre)\d+\.pdf$/u';
//     if (preg_match($allowedPattern, $fileName, $matches)) {
//         $stu_name = $matches[1];
//         $username = $_SESSION['username'];
//         if ($stu_name != $username) {
//             $_SESSION['message'] = 'You are ' . $username . ', but u upload ' . $stu_name . '.';
//             echo "<script>alert(' 请先登录或者上传自己的作业');window.location.href = '../upload.php';</script>";
//             exit;
//         }
//         $uploadPath = '../file/ldfx/';
//         $timestamp = time();
//         $filenameWithoutExtension = pathinfo($fileName, PATHINFO_FILENAME);
//         $newFileName = $filenameWithoutExtension . '.' . $extension;
//         $destination = $uploadPath . $newFileName;
        
//         // var_dump($_FILES['myFile2']);
//         // exit;
//         if (move_uploaded_file($fileTmpName, $destination)) {
//             $counter = (int)file_get_contents("../count.txt");
//             $counter++;
//             file_put_contents("../count.txt", $counter);
//             setcookie("message", "文件上传成功！第" . $counter . "次上传", time() + 60, "/");
            
//             header("Location: ../upload.php");
//             exit;
//         } else {
//             setcookie("message", "文件上传失败！", time() + 60, "/");
//             header("Location: ../upload.php");
//             exit;
//         }
//     } else {
//         echo '<script>alert("文件名格式不符合要求（学号_姓名_reLab数字.pdf或者学号_姓名_rePre数字.pdf）！"); window.location.href = "../upload.php";</script>';
//     }
// }
?>
