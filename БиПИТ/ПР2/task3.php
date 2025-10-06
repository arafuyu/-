<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 3 — Многомерный массив</title>
</head>
<body>
    <h1>Задание 3. Обработка многомерного массива</h1>

<?php
// Массив сотрудников: Имя, должность, возраст
$arr = array(
    array("Елена", "менеджер", 25),
    array("Михаил", "инженер", 37),
    array("Андрей", "водитель", 40)
);

// Вывод массива в виде таблицы
echo "<h3>Данные о сотрудниках:</h3>";
echo "<table border='1' cellspacing='0' cellpadding='5'>";
echo "<tr><th>Имя</th><th>Должность</th><th>Возраст</th></tr>";

for ($i = 0; $i < 3; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 3; $j++) {
        echo "<td>" . $arr[$i][$j] . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
</body>
</html>
