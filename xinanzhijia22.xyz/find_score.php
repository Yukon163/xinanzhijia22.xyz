<?php
session_start();
require "view/score-content_xs.html";

if($_SESSION['loginflag'] !=="flag"){
    echo "<script>alert('管理人员提醒你：请先登录!!!');location='../index.php'</script>";
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action === 'semester' || $action === 'year') {
    $host = "127.0.0.1/3306";
    $user = "xinanzhijia22_xy";
    $password = "hnbwmeGeTDzAppzM";
    $database = "xinanzhijia22_xy";

    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM score_xiandai_qizhong2023 WHERE username = '$username'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "Score: " . $row['score'] . "<br>";
        }
    } else {
        echo "No results found.";
    }

    $conn->close();
}
?>