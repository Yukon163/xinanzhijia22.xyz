<?php

    function uploadFile($fileInfo,$uploadPath='../uploads_hope_no_muma',$flag=true,$allowExt=array('jpg','jpeg','gif','png'),$maxSize=2097152){
            if($fileInfo['error']>0){
                switch ($fileInfo['error']) {
                    case 1:
                        $mes = '上传的文件超过了服务端配置中upload_max_filesize选项限制的值';
                        break;
                    case 2:
                        $mes = '上传的文件超过了HTML表单POST中MAX_FILE_SIZE选项限制的值';
                        break;
                    case 3:
                        $mes = '文件只有部分被上传';
                        break;  
                    case 4:
                        $mes = '没有任何文件被上传';
                        break;  
                    case 6:
                        $mes = '找不到临时的文件夹';
                        break;  
                    case 7:
                    case 8:
                        $mes = '系统文件错误';
                        break;      
                }
                echo "<script>alert('$mes');location='../upload.php'</script>";
            }

            $ext = pathinfo($fileInfo['name'],PATHINFO_EXTENSION);
            /*$allowExt = array('jpg','jpeg','gif','png');*/
            if(!in_array($ext,$allowExt)){
                echo "<script>alert('非法类型的文件');location='../upload.php'</script>";
            }

            if($fileInfo['size']>$maxSize){
                echo "<script>alert('文件过大，不符合规范');location='../upload.php'</script>";
            }
            if($flag){
                if(!getimagesize($fileInfo['tmp_name'])){
                    echo "<script>alert('请检查文件后缀是否正确');location='../upload.php'</script>";
                }
            }
            if(!is_uploaded_file($fileInfo['tmp_name'])){
                echo "<script>alert('文件不是以HTTP POST方式上传的');location='../upload.php'</script>";
            }
        $uniqName = md5(uniqid(microtime(true),true)).".".$ext;
        $destination = $uploadPath."/".$uniqName;
            if(!file_exists($uploadPath)){
                mkdir($uploadPath,0777,true);
                chmod($uploadPath, 0777);
            }
            if(!@move_uploaded_file($fileInfo['tmp_name'], $destination)){
                echo "<script>alert('文件上传失败');</script>";
            }
        return "<script>alert('文件上传成功！！！');location='../helloainhome.php'</script>";
        
    }