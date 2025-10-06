<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 1 — Заполнение массива</title>
</head>
<body>
    <h1>Задание 1. Формирование массива по выбранному условию</h1>

    <form method="post">
        <h2>Выберите начало отрезка:</h2>
        <input type="number" name="a" required><br>

        <h2>Выберите конец отрезка:</h2>
        <input type="number" name="b" required><br>

        <h3>Укажите вид действия:</h3>
        <input type="radio" name="task" value="1" checked> Возведение в квадрат<br>
        <input type="radio" name="task" value="2"> Удваивание элементов<br><br>

        <input type="submit" value="Отправить">
        <input type="reset" value="Сброс">
    </form>

    <hr>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $a1 = (int)$_POST["a"];
    $b1 = (int)$_POST["b"];
    $d  = (int)$_POST["task"];

    if ($b1 < $a1) {
        echo 'Ошибка: конечное значение отрезка должно быть больше или равно начальному.<br>';
    } else {
        echo "Спасибо за заполнение данных.<br><br>";

        $mass = [];
        $i = 0;

        for ($x = $a1; $x <= $b1; $x++) {
            if ($d === 1) {
                $mass[$i] = pow($x, 2);
            } else {
                $mass[$i] = 2 * $x;
            }
            echo "Элемент [$i] = $mass[$i]<br>";
            $i++;
        }
    }
}
?>
</body>
</html>
