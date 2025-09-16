<?php
// session_start();
if(isset($_SESSION['username'])){
    echo "<script>alert('管理人员提醒你：请先登录!!!');location='../index.php'</script>";
}
session_start();
include("./yukon.php");
require "view/homework.html";
// $_SESSION['message'] = 'test';
if (isset($_COOKIE['message'])) {
    $_SESSION['message'] = $_COOKIE['message'];
    show_msg($_SESSION['message']);
    unset($_COOKIE['message']);
}
// $_SESSION['message'] = 'test';

?>