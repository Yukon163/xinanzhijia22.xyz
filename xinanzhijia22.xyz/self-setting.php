<?php
session_start();
require "view/self-setting.html";
require 'toolawd/login_db_connect.php';
if($_SESSION['loginflag'] !=="flag"){
    echo "<script>alert('管理人员提醒你：请先登录!!!');location='../index.php'</script>";
}

if (isset($_POST['user_name'])&&isset($_POST['old_pass'])){
    $user=$_POST["user_name"];
    if($_SESSION['user_name'] !==$user){
    echo "<script>alert('管理人员提醒你：请先登录!!!');location='../index.php'</script>";
    }
    $pwd2=$_POST["old_pass"];
    $pwd3=$_POST["new_pass"];
    $flag1=0;
    $len=strlen($user);
    for ($i=0;$i<$len;$i++){
        if((($user[$i]>='0'&&$user[$i]<='9')||($user[$i]>='a'&&$user[$i]<='z')||($user[$i]>='A'&&$user[$i]<='Z'))&&$len<=10){
            ;
        }else{
            $flag1=1;
        }
    }if($flag1==1){
        echo "<script>alert('用户名和密码只能由字母和数字组成且不可超过10个字符长度!!');location='./index.php'</script>";
    }
    $flag2=0;
    $len=strlen($pwd2);
    for ($i=0;$i<$len;$i++){
        if((($pwd2[$i]>='0'&&$pwd2[$i]<='9')||($pwd2[$i]>='a'&&$pwd2[$i]<='z')||($pwd2[$i]>='A'&&$pwd2[$i]<='Z'))&&$len<=10){
            ;
        }else{
            $flag2=1;
        }
    }
    if($flag1==0&&$flag2==0){
         $sql="select username,password from user where username='$user' and password='$pwd2';";
                $result=mysqli_query($con, $sql);
                $row=mysqli_num_rows($result);
                if (!$row){
                    echo "<script>alert('账号不存在或旧密码错误!!!');</script>";
                    //exit('账号或密码错误');
                }else{
                    
                    $flag3=0;
                    $len=strlen($pwd3);
                    for ($i=0;$i<$len;$i++){
                        if((($pwd3[$i]>='0'&&$pwd3[$i]<='9')||($pwd3[$i]>='a'&&$pwd3[$i]<='z')||($pwd3[$i]>='A'&&$pwd3[$i]<='Z'))&&$len<=10){
                            ;
                        }else{
                            $flag3=1;
                        }
                    }
                    if($flag3==0){
                    $sql2="update user set password='$pwd3' where username='$user';";
                    mysqli_query($con, $sql2);
                    echo "<script>alert('修改成功,请重新登录!!!');location='./index.php'</script>";
                    }
                    else{
                    echo "<script>alert('新密码格式要求：长度小于等于10且只能由数字和字母组成!!!');</script>";
                    }
            }  
        
    }else{
        echo "<script>alert('要修改的账号密码不合规！！！');</script>";
    }
    



}