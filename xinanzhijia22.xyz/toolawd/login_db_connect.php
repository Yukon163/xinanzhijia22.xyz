<?php
// 创建连接
$con = mysqli_connect("localhost", "xinanzhijia22_xy", "hnbwmeGeTDzAppzM", "xinanzhijia22_xy");

// 检查连接
if (mysqli_connect_errno($con)) {
    echo "连接 MySQL 失败: " . mysqli_connect_error();
    exit(); // 遇到错误后，停止脚本执行
}
?>
