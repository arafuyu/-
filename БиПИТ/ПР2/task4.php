<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 4 — Вычисление C(n, m)</title>
</head>
<body>
    <h1>Задание 4. Вычисление C(n, m) = n! / (m! * (n - m)!)</h1>

<?php
// Исходные данные
$n = 5;
$m = 3;

// Функция для вычисления факториала
function factorial($x) {
    $f = 1;
    for ($i = 1; $i <= $x; $i++) {
        $f *= $i;
    }
    return $f;
}

// Вычисление сочетаний
$C = factorial($n) / (factorial($m) * factorial($n - $m));

// Вывод результата
echo "n = $n<br>";
echo "m = $m<br>";
echo "C(n, m) = n! / (m! * (n - m)!) = $C";
?>
</body>
</html>
