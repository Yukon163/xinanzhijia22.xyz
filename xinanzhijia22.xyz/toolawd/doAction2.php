<?php
if ($_FILES['myFile3']['error'] > 0) {
    echo '文件上传错误： ' . $_FILES['myFile2']['error'];
} else {
    $fileName = $_FILES['myFile3']['name'];
    $fileType = $_FILES['myFile3']['type'];
    $fileSize = $_FILES['myFile3']['size'];
    $fileTmpName = $_FILES['myFile3']['tmp_name'];
    
    $allowedExtensions = ["pdf"];
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    if (!in_array(strtolower($extension), $allowedExtensions)) {
        echo '不允许的文件类型！';
        exit;
    }
    //$allowedPattern = '/^E\d{8}_[\x{4e00}-\x{9fa5}]{1,3}\.pdf$/u';
     //$allowedPattern = '/^E\d{8}_[\x{4e00}-\x{9fa5}]{1,3}\.pdf$/u';
    //if (preg_match($allowedPattern, $fileName)) {
        $uploadPath = '../file/网络安全作业/';
        //$timestamp = time();
        $filenameWithoutExtension = pathinfo($fileName, PATHINFO_FILENAME);
        $newFileName = $filenameWithoutExtension  .'.'. $extension;
        $destination = $uploadPath . $newFileName;

        if (move_uploaded_file($fileTmpName, $destination)) {
            setcookie("message", "文件上传成功！", time() + 60, "/");
            header("Location: ../upload.php");
            exit;
        } else {
            setcookie("message", "文件上传失败！", time() + 60, "/");
            header("Location: ../upload.php");
            exit;
        }
    //} else {
       // echo '文件名格式不符合要求（学号-姓名.doc或学号-姓名.docx）！';
   //}
}
?>
