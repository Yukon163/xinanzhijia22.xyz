<?php
session_start();
header('Content-Type: application/json');


if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => '未登录']);
    exit;
}

$username = $_SESSION['username'];

if (!preg_match('/^\w+$/', $username)) {
    echo json_encode(['error' => '非法用户名']);
    exit;
}

$results = [];
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator('../file/', FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if ($file->isFile() && strpos($file->getFilename(), $username) === 0) {
        $path = str_replace('\\', '/', $file->getPathname());
        $parts = explode('/', $path);

        $shortPath = implode('/', array_slice($parts, 2));

        $results[] = $shortPath;
    }
}


echo json_encode(['result' => implode("\n", $results)]);
exit;
