<?php
session_start();
header('content-type:text/html;charset=utf-8');
require 'toolawd/login_db_connect.php';
require 'view/index.html';
include("./yukon.php");
show_msg();

$_SESSION['loginflag'] ="";

require('sender/PHPMailer.php');
require('sender/SMTP.php');


if (isset($_POST['username'])&&isset($_POST['password'])){
    $captcha = isset($_POST['captcha']) ? trim($_POST['captcha']) : '';
    if(empty($_SESSION['captcha'])){
        // echo "<script>alert('验证码已过期，请刷新重试')</script>";
        show_msg('验证码已过期，请刷新重试');
    }
    $true_captcha = $_SESSION['captcha'];
    unset($_SESSION['captcha']);
    if(strtolower($captcha) == strtolower($true_captcha)){
            $username=$_POST["username"];
            $pwd=$_POST["password"];
            
            $flag1=0;
            $len=strlen($username);
            for ($i=0;$i<$len;$i++){
                if((($username[$i]>='0'&&$username[$i]<='9')||($username[$i]>='a'&&$username[$i]<='z')||($username[$i]>='A'&&$username[$i]<='Z'))&&$len<=10){
                    ;
                }else{
                    $flag1=1;
                }
            }
            $flag2=0;
            $len=strlen($pwd);
            for ($i=0;$i<$len;$i++){
                if((($pwd[$i]>='0'&&$pwd[$i]<='9')||($pwd[$i]>='a'&&$pwd[$i]<='z')||($pwd[$i]>='A'&&$pwd[$i]<='Z'))&&$len<=10){
                    ;
                }else{
                    $flag2=1;
                }
            }if($flag1==0&&$flag2==0){
                $sql="select id,username,password from user where username='$username' and password='$pwd';";
                $result=mysqli_query($con, $sql);
                $row=mysqli_num_rows($result);
                if (!$row){
                    // echo "<script>alert('账号不存在或密码错误，点击页面右下角Sign up前往注册');location='./index.php'</script>";
                    show_msg('账号不存在或密码错误');
                    // header("Location: ./index.php");
                    // exit();
                    //exit('账号或密码错误');
                }else{
                    // session_start();
                    $_SESSION['username']=$_POST['username'];
                    // $_SESSION['message'] = 'Welcome To Our Big Family!!!';
                    // show_msg('Welcome To Our Big Family!!!');
                    // echo "<script>
                    //     setTimeout(function() {
                    //         location='./helloainhome.php';
                    //     }, 1000); // 1000 毫秒 = 1 秒
                    // </script>";
                    echo "<script>location='./helloainhome.php'</script>";
                    $_SESSION['loginflag'] ="flag";
                    // header("Location: /helloainhome.php");
                    exit();
                }     
            }
            else{
            // echo "<script>alert('用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');location='./index.php'</script>";
            show_msg('用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');
            // header("Location: ./index.php");
            // exit();
        }
    }else{
        //  echo "<script>alert('您输入的验证码不正确!请重新填写!!');location='./index.php'</script>";
         show_msg('您输入的验证码不正确!请重新填写!!');
        //  header("Location: ./index.php");
        //  exit();
    }
}

// if (isset($_POST['email']) && isset($_POST['formNum']) && $_POST['formNum'] == 1){
    
//     // $_SESSION['registerflag']="";
//     //use PHPMailer\PHPMailer\PHPMailer;
//     $mail = new PHPMailer();
//     $mail->SMTPDebug = 1;
//     $mail->isSMTP();
//     $mail->SMTPAuth = true;
//     $mail->Host = 'smtp.qq.com';
//     $mail->SMTPSecure = 'ssl';
//     $mail->Port = 465;
//     $mail->CharSet = 'UTF-8';
//     $mail->FromName = '班级网站管理员';
//     $mail->Username = '1239453247@qq.com';
//     $mail->Password = 'lrkhlpxkkysghgde';
//     $mail->From = '1239453247@qq.com';
//     $mail->isHTML(true);
//     // $mail->addAddress('1239453247@qq.com');
//     //$mail->addAddress('87654321@163.com');
//     $mail->Subject = 'xinanzhijia22注册邮箱验证码';
//     $number=range(0,9); 
//     $character=range("Z","A"); 
//     $result=array_merge($number,$character);
//     $string=""; 
//     $len=count($result); 
//     for($i=0;$i<4;$i++)
//     {
//         $new_number[$i]=$result[rand(0,$len-1)];
//         $string=$string.$new_number[$i];
//     }
    
//     $mail->Body = '同学你好！欢迎注册xinanzhijia22班级，验证码为:'.$string;
//     $flag=$string;
//     // $file="test/captcha.txt";
//     // $f=fopen($file,'w');
//     // fwrite($f,$string);
//     // fclose($f);
    
//     // $sendmail= isset($_POST['sendmail']) ? trim($_POST['sendmail']) : '';
//     // $email= isset($_POST['email']) ? trim($_POST['email']) : '';
//     //$mail->addAttachment("test/captcha.txt");

//     //$status = $mail->send();
//     $email=$_POST['email'];
//     session_start();
//     $_SESSION['email']=$email;
    
//     $mail->addAddress($email);    
    
//     $mail->send();
//  }

// if (isset($_POST['username2'])&&isset($_POST['password2'])){
//     $user=$_POST["username2"];
//     $pwd2=$_POST["password2"];
//     $flag1=0;
//     $len=strlen($user);
//     for ($i=0;$i<$len;$i++){
//         if((($user[$i]>='0'&&$user[$i]<='9')||($user[$i]>='a'&&$user[$i]<='z')||($user[$i]>='A'&&$user[$i]<='Z'))&&$len<=10){
//             ;
//         }else{
//             $flag1=1;
//         }
//     }if($flag1==1){
//         echo "<script>alert('注册的用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');location='./index.php'</script>";
//     }
//     $flag2=0;
//     $len=strlen($pwd2);
//     for ($i=0;$i<$len;$i++){
//         if((($pwd2[$i]>='0'&&$pwd2[$i]<='9')||($pwd2[$i]>='a'&&$pwd2[$i]<='z')||($pwd2[$i]>='A'&&$pwd2[$i]<='Z'))&&$len<=10){
//             ;
//         }else{
//             $flag2=1;
//         }
//     }if($flag1==0&&$flag2==0){
//                     if ($user=='' || $pwd2==''){
//                     exit('账号或密码不能为空');
//                     }else {
//                             if(1==1){
//                                  session_start();
//                                 $email=$_SESSION['$email'];
//                                 $sql="insert into user(username,password,email) values ('$user','$pwd2','$email');";//添加账户sql语句
//                                 $select="select username from user where username='$user'";
//                                 $result=mysqli_query($con, $select);
//                                 $row=mysqli_num_rows($result);
//                                 if(!$row){
//                                     if (mysqli_query($con,$sql)){
//                             echo "<script>alert('注册成功,请登录');location='index.php'</script>";
//                         }else{
//                             echo "<script>alert('注册失败,请重新注册');location='index.php'</script>";
//                         }
//                     }else{
//                         echo "<script>alert('该用户已经存在,请直接登录');location='index.php'</script>";
//                     }
//                 }else{
//                     echo "<script>alert('验证码输入有误,请重试!!!');</script>";
//                 }
//         }
//     }
//     else{
//         echo "<script>alert('用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');location='./index.php'</script>";
//     }  
// }




