<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 2 — Ассоциативный массив</title>
</head>
<body>
    <h1>Задание 2. Операции с ассоциативным массивом</h1>

    <form method="post">
        Введите первый элемент массива: <input type="text" name="z1" required><br>
        Введите второй элемент массива: <input type="text" name="z2" required><br>
        Введите третий элемент массива: <input type="text" name="z3" required><br><br>

        Введите элемент для поиска: <input type="text" name="z4"><br><br>

        <input type="submit" value="Отправить">
        <input type="reset" value="Сброс">
    </form>

    <hr>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Создаём ассоциативный массив
    $mass = array(
        "первый"  => $_POST["z1"],
        "второй"  => $_POST["z2"],
        "третий"  => $_POST["z3"]
    );

    echo "<h3>Исходный массив:</h3>";
    foreach ($mass as $key => $value) {
        echo "Индекс: $key — значение: $value<br>";
    }

    echo "<hr>";

    // Поиск элемента
    $poisk = $_POST["z4"];
    if ($poisk !== "") {
        if (in_array($poisk, $mass)) {
            $key = array_search($poisk, $mass);
            echo "Элемент с указанным значением найден!<br>";
            echo "Ключ найденного элемента: $key<br>";
        } else {
            echo "Элемент '$poisk' не найден в массиве.<br>";
        }
        echo "<hr>";
    }

    // Удаление последнего элемента массива
    array_pop($mass);
    echo "<h3>После удаления последнего элемента:</h3>";
    foreach ($mass as $key => $value) {
        echo "Индекс: $key — значение: $value<br>";
    }

    echo "<hr>";

    // Добавление нового элемента в конец массива
    array_push($mass, "Философия");
    echo "<h3>После добавления нового элемента:</h3>";
    foreach ($mass as $key => $value) {
        echo "Индекс: $key — значение: $value<br>";
    }
}
?>
</body>
</html>
