<?php
// session_start();
function show_msg($message='') {
    if ($message == ''){
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
    } else {
        echo "<script>showToast('$message');</script>";
        unset($_SESSION['message']);
    }
}
?>