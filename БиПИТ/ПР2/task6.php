<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 6 — Функция суммы двух чисел</title>
</head>
<body>
    <h1>Задание 6. Функция, возвращающая сумму двух чисел</h1>

    <form method="post">
        <h3>Введите первое число:</h3>
        <input type="number" name="num1" required><br>

        <h3>Введите второе число:</h3>
        <input type="number" name="num2" required><br><br>

        <input type="submit" value="Вычислить сумму">
        <input type="reset" value="Сброс">
    </form>

    <hr>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Получение данных из формы
    $a = (float)$_POST["num1"];
    $b = (float)$_POST["num2"];

    // Функция суммы двух чисел
    function sum($x, $y) {
        return $x + $y;
    }

    // Вызов функции и вывод результата
    $result = sum($a, $b);

    echo "<h3>Результат:</h3>";
    echo "Первое число: $a<br>";
    echo "Второе число: $b<br>";
    echo "Сумма чисел: <b>$result</b>";
}
?>
</body>
</html>
