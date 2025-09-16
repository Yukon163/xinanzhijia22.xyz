<?php
session_start();
include("./yukon.php");
if($_SESSION['loginflag'] !=="flag"){
    $_SESSION['message'] = '管理人员提醒你：请先登录!!!';
    echo "location='../index.php'</script>";
}
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'Guest';

require "./view/helllllllll.html";
show_msg('Welcome To Our Big Family!!!');

?>

<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <title>主页</title>-->
<!--    <link href="../css/home.css" rel='stylesheet'>-->
<!--    <script src="../js/home.js"></script>-->
<!--    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>-->
    <!--toast-->
<!--    <link rel="stylesheet" type="text/css" href="/css/toast.css">-->
<!--    <script src="/js/toast.js"></script>-->
<!--</head>-->
<!--<body>-->
<!--<header class="header" id="page-header">-->
<!--    <nav class="navbar">-->
<!--        <a href="#" onclick="JumpToHomePage()">Home</a>-->
<!--        <a href="../self-setting.php">Setting</a>-->
<!--        <a href="#" onclick="building()">About</a>-->
<!--        <a href="#" onclick="building()">Contact</a>-->
<!--        <a href="../Fishing.php">Fishing</a>-->
<!--        <a href="../CyberMuYu.php">CyberMuYu</a>-->
<!--    </nav>-->
    <!-- <div class="user-info">-->
    <!--    <p id="welcomeMessage" >欢迎用户：<span id="username"></span></p>-->
    <!--</div>-->
<!--    <form action="" class="search-bar">-->
<!--        <input type="text" placeholder="" id="searchInput" disabled class="text_search">-->
<!--        <button onclick="searchinput()"><i class="bx bx-search"></i></button>-->
<!--    </form>-->

<!--</header>-->
<!--<div class="typing-animation">-->
<!--    <span class="text text-auto-update" id="randomText"></span>-->
<!--</div>-->
<!--<div class="background"></div>-->

<!--<div class="down-animation">-->
<!--    <div class="down-icon" onclick="slideToNextPage()"><i class='bx bxs-chevron-down'></i></div>-->
<!--</div>-->
<!--<div class="overlay"></div>-->



<!--<div class="background1" id="background1">-->
<!--    <div class="a">-->
<!--        <div class="b">-->
<!--            <a href="#"><i class='bx bxl-xing'></i>22信息安全</a>-->
<!--            <h2>欢迎你的使用！</h2>-->
<!--            <span>I'm a front-end developer enthusiast,</br>I'm learning new knowledge every day to share with you,<br/>I hope in the days to come<br/>Keep going!!</span>-->
<!--        </div>-->
<!--        <div class="c">-->
<!--            <div class="d" style="--i:1;--w:1.5"></div>-->
<!--            <div class="d" style="--i:2;--w:1.6"></div>-->
<!--            <div class="d" style="--i:3;--w:1.4"></div>-->
<!--            <div class="d" style="--i:4;--w:1.7"></div>-->
<!--            <div class="e" style="--i:1"></div>-->
<!--        </div>-->
        <!-- 设置菜单栏 -->
<!--        <div class="f">-->
<!--            <div class="fuct">Function</div>-->
<!--            <div class="items">-->
<!--                <a class="item1" href="../upload.php">作业提交</a>-->
<!--                <a class="item2" href="../find_score.php">成绩查询</a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->


<!--</div>-->
<!--<div class="bottom">-->
<!--    <div class="liuyan">-->
<!--        <div class="liuyan_title">-->
<!--            <span>留言板</span>-->
<!--        </div>-->
<!--        <div class="liuyan_text">-->
<!--                <p style="text-indent: 2em">如发现任何问题，或是想要投稿主页的动态文字等，请向我们留言</p>-->
<!--        </div>-->
<!--        <div class="text-input">-->
<!--            <input type="text" placeholder="向我们留言..." class="input-area">-->
<!--        </div>-->
<!--    </div>-->

<!--    <div class="ahulinks_creaters">-->
<!--        <div class="frdlinks">-->
<!--            <div class="text_link">-->
<!--                <span class="link_title">友情链接</span>-->
<!--                <a href="https://xinanzhijia.xyz/" target="_blank">20级信安之家</a>-->
                <!--                <a href="https://passport2.chaoxing.com/">学习通</a>-->
                <!--                <a href="https://one.ahu.edu.cn/">智慧安大</a>-->
                <!--                <a href="https://jwxt3.ahu.edu.cn/">安大教务</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="ahulinks">-->
<!--            <div class="text_link">-->
<!--                <span class="link_title">常用链接</span>-->
<!--                <a href="https://sso.unipus.cn/" target="_blank">U校园</a>-->
<!--                <a href="https://passport2.chaoxing.com/" target="_blank">学习通</a>-->
<!--                <a href="https://one.ahu.edu.cn/" target="_blank">智慧安大</a>-->
<!--                <a href="https://jw.ahu.edu.cn/" target="_blank">安大教务</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="creaters">-->
<!--            <div class="text_name">-->
<!--                <span class="link_title">开发人员</span>-->
<!--                <div class="name_direction">-->
                    
<!--                    <div class="direction">-->
<!--                        <view class="direction">前端：</view>-->
<!--                        <view class="direction">前端：</view>-->
<!--                        <view class="direction">运维：</view>-->
                        <!--<view class="direction">(文案)</view>-->
<!--                    </div>-->
                    
<!--                    <div class="name">-->
<!--                        <view class="name">王钰</view>-->
<!--                        <view class="name">李拾金</view>-->
<!--                        <view class="name">毛家伟</view>-->
                        <!--<view class="name">招募中</view>-->
<!--                    </div>-->
                    

<!--                </div>-->
<!--                <div class="welcome">-->
<!--                    <view>欢迎你的加入！</view>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!--<script>-->
<!--</script>-->
<!--</body>-->
<!--</html>-->