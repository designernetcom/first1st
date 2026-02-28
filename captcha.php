<?php
if (!isset($_SESSION['captcha'])) {

    $num1 = rand(1, 9);
    $num2 = rand(1, 9);

    $_SESSION['num1'] = $num1;
    $_SESSION['num2'] = $num2;
    $_SESSION['captcha'] = $num1 + $num2;
}
?>
