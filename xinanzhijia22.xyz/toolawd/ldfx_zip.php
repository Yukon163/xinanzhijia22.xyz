<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

if (!isset($_SESSION['username_admin'])) {
    echo "请先登录。";
    exit;
}

$username = $_SESSION['username_admin'];
$path = '../file/'.$username;
// var_dump($path);
$class_index = $_GET["class"];
$folderPath = sys_get_temp_dir() . '/' . $username;
if (!is_dir($folderPath)) {
    mkdir($folderPath, 0777, true); 
}
if (is_dir($folderPath)) {
    $zip = new ZipArchive();
    $zipFilename = sys_get_temp_dir() . '/' . $username . '_' . $class_index . '.zip';
    
    if ($zip->open($zipFilename, ZipArchive::CREATE) === TRUE) {
        $files = glob($path . '/*.pdf');
        $latestFiles = [];
    
        foreach ($files as $file) {
            $fileName = basename($file);
    
            // if (preg_match('/^E(\d+)_([^_]+)_(.*?)_(\d+)\.pdf$/', $fileName, $matches)) {
            if (preg_match('/^([A-Z])(\d+)_([^_]+)_(.*?)\.pdf$/', $fileName, $matches)) {
                $letter = $matches[1];         // 学号大写字母
                $studentID = intval($matches[2]);
                $studentName = $matches[3];    // 姓名
                $other = $matches[4];          // PreX 或 LabX
            
                $key = $letter . $studentID . '_' . $studentName . '_' . $other;
                if (!isset($latestFiles[$key])) {
                    $latestFiles[$key] = [
                        'file' => $file,
                        'fileName' => $fileName,
                        'other' => $other,
                        'studentName' => $studentName
                    ];
                }
            }

        }
        
        $lab_missing = [];
        $pre_missing = [];
        $lab_num = '';
        $pre_num = '';

        foreach ($latestFiles as $key => $fileInfo) {
            list($letterStudentID, $studentName, $other) = explode('_', $key);
            
            preg_match('/([A-Z])(\d+)/', $letterStudentID, $matches);
            $letter = $matches[1];
            $studentID = intval($matches[2]);
        
            if (($class_index % 2 == 1 && $studentID % 2 == 1) || ($class_index % 2 == 0 && $studentID % 2 == 0)) {
                $newFileName = preg_replace('/_(\d+)\.pdf$/', '.pdf', $fileInfo['fileName']);
        
                if (strpos($fileInfo['other'], 'rePre') === 0) {
                    $folderPathInZip = 'Pre/';
                } elseif (strpos($fileInfo['other'], 'reLab') === 0) {
                    $folderPathInZip = 'Lab/';
                } else {
                    continue;
                }
        
                $newFilePathInZip = $folderPathInZip . $newFileName;
        
                if (!$zip->addFile($fileInfo['file'], $newFilePathInZip)) {
                    echo "无法添加文件到压缩包: {$newFilePathInZip}";
                }
            }
        }
        
        if ($class_index % 2 == 0) {
            $start_id = 42214002;
            $end_id = 42214092;
        
            for ($student_id = $start_id; $student_id <= $end_id; $student_id += 2) {
                $student_id_str = "E{$student_id}";
                $hasLab = false;
                $hasPre = false;
        
                foreach ($latestFiles as $key => $fileInfo) {
                    if (strpos($fileInfo['fileName'], $student_id_str) === 0) {
                        if (strpos($fileInfo['other'], "reLab$lab_num") === 0) {
                            $hasLab = true;
                        }
                        if (strpos($fileInfo['other'], "rePre$pre_num") === 0) {
                            $hasPre = true;
                        }
                    }
                }
        
                if (!$hasLab) {
                    $lab_missing[] = $student_id_str;
                }
                if (!$hasPre) {
                    $pre_missing[] = $student_id_str;
                }
            }
            
            $missingFilePath = $folderPath . '/未交名单.txt';
            $missingContent = "未交 reLab{$lab_num} 的学生：\n";
            $missingContent .= empty($lab_missing) ? "无\n" : implode(" ", $lab_missing) . "\n";
            $missingContent .= "\n未交 rePre{$pre_num} 的学生：\n";
            $missingContent .= empty($pre_missing) ? "无\n" : implode(" ", $pre_missing) . "\n";
        
            file_put_contents($missingFilePath, $missingContent);
        
            $zip->addFile($missingFilePath, '未交名单.txt');
        }

    
        $zip->close();
    
        if (file_exists($zipFilename)) {
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="'.basename($zipFilename).'"');
            header('Content-Length: ' . filesize($zipFilename));
            readfile($zipFilename);
            unlink($zipFilename);
        } else {
            echo "ZIP 文件未创建成功。";
        }
        
        exit;
    } else {
        $error = error_get_last();
        echo "无法创建压缩包: " . $error['message'];
    }
} else {
    echo "文件夹不存在";
}
?>
