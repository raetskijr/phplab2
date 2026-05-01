<?php

$daysUntilStudy = 288;
$notice = 'Все возвращаются к учебе!';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 2</title>
    <style>
        body { font-family: Verdana, Arial, sans-serif; margin: 32px; line-height: 1.55; color: #222; }
        .box { border: 1px solid #777; padding: 16px; max-width: 720px; background: #fafafa; }
    </style>
</head>
<body>
    <h1>Лабораторная работа 2. Первая программа на PHP</h1>
    <p><strong>Выполнил:</strong> Raetchi Danila, группа I2402</p>

    <div class="box">
        <?php
        echo 'Привет, мир!';
        echo '<br>';
        echo 'Вывод через echo';
        echo '<br>';
        print 'Вывод через print';
        echo '<br><br>';
        echo 'Days: ' . $daysUntilStudy . '<br>';
        echo "Message: {$notice}<br>";
        ?>
    </div>
</body>
</html>
