<?php

if (!isset($_COOKIE['login'])) {
    exit('Not Access');
}

define('_ACCESS', 1);

require __DIR__ . '/system/app.php';

if (isset($_POST['ok'])) {
    setcookie('login', null, 0);
    session_destroy();

    header('Location: index.php');
    exit;
}


$title = 'Đăng xuất';
require __DIR__ . '/system/head.php';

echo '<div class="menu">Đăng xuất</div>';
echo '<div class="content">
    <form method="post">
    Xác nhận thoát!<br />
    <input type="submit" name="ok" value="OK" />
    </form>
    </div>';

require __DIR__ . '/system/foot.php';
