<?php

session_start();
$_SESSION['cin'] = $_POST['cin'];
$_SESSION['pass'] = $_POST['pass'];

if (isset($_POST['remember'])) {
    setcookie('cin', $_SESSION['cin'], time() + 365 * 24 * 3600, null, null, false, true);
    setcookie('password', $_SESSION['pass'], time() + 365 * 24 * 3600, null, null, false, true);
}

header('Location:index.php');

?>