<?php
session_start();
require "view/CyberMuYu.html";


if($_SESSION['loginflag'] !=="flag"){
    echo "<script>alert('管理人员提醒你：请先登录!!!');location='../index.php'</script>";
}