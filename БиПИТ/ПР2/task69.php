<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 6 (Часть 2) — Замена слова в файле</title>
</head>
<body>
    <h1>Задание 6 (Часть 2). Замена слова в тексте файла</h1>

    <form method="post">
        <h3>Введите слово, которое нужно заменить:</h3>
        <input type="text" name="old" required><br><br>

        <h3>Введите новое слово:</h3>
        <input type="text" name="new" required><br><br>

        <input type="submit" value="Выполнить замену">
    </form>

    <hr>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $oldWord = $_POST["old"];
    $newWord = $_POST["new"];

    if (file_exists("file.txt")) {

        // Считываем содержимое файла
        $text = file_get_contents("file.txt");

        // Выполняем замену
        $newText = str_replace($oldWord, $newWord, $text);

        // Записываем результат обратно в файл
        file_put_contents("file.txt", $newText);

        echo "<h3>Результат:</h3>";
        echo "Слово <b>$oldWord</b> заменено на <b>$newWord</b>.<br><br>";
        echo "<h4>Новое содержимое файла:</h4>";
        echo "<pre>" . htmlspecialchars($newText) . "</pre>";

    } else {
        echo "Файл file.txt не найден.";
    }
}
?>
</body>
</html>
