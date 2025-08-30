<?php
include 'classes/Numbers.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tapsşırıqlar</title>
</head>
<body>
<center style="margin: 10%">
<form action="" method="POST">
    <label for="number">Ədədi daxil edin :
        <input type="number" name="number">
        <input type="submit">
    </label>
</form>
<hr>
<br>

<?php

if (isset($_POST['number'])){
    $number = $_POST['number'];


    $num = new Numbers($number);

    echo '<pre>' . "Arada boşluq  ->  " . $num->ikireqem_arasi_bosluq($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 2 ] : ' . "Rəqəmlərin sayı  ->  " . $num->reqemlerin_sayini_hesabla($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 3 ] : ' . "Ədədin tərsi  ->  " . $num->eded_tersini_tap($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 4 ] : ' . "Rəqəmlərin cəmi  ->  " . $num->reqemlerin_cemi($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 5 ] : ' . $num->polindrom($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 6 ] : ' . "Max  ->  " . $num->max_number($number) . '</pre>' . '<br>';
    echo '<pre> [ Tapşırıq 7 ] : ' . "Min  ->  " . $num->min_number($number) . '</pre>' . '<br>';
    echo '<pre>' . $num->artan_sira_ile_cap($number) . '</pre>' . '<br>';
    echo '<pre>' . $num->cut_tek($number) . '</pre>' . '<br>';
    echo '<pre>' . $num->ededler_kvadratla_cap($number) . '</pre>' . '<br>';
}

?>
</center>
</body>
</html>