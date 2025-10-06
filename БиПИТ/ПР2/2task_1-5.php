<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Работа с файлами и строками</title>
</head>
<body>
<h1>Практическая работа — операции с файлами</h1>

<form method="post">
    <h3>Выберите задание:</h3>
    <input type="radio" name="task" value="1" checked> Задание 1 — Загрузка файла и вывод строк<br>
    <input type="radio" name="task" value="2"> Задание 2 — Добавление и удаление строк<br>
    <input type="radio" name="task" value="3"> Задание 3 — Копирование / переименование / удаление<br>
    <input type="radio" name="task" value="4"> Задание 4 — Редактирование строки<br>
    <input type="radio" name="task" value="5"> Задание 5 — Работа со строками<br><br>

    <input type="submit" value="Выполнить">
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $task = $_POST["task"];

    switch ($task) {

        // === ЗАДАНИЕ 1 ===
        case "1":
            echo "<h3>Задание 1 — Загрузка содержимого файла</h3>";
            if (file_exists("file.txt")) {
                $a = file("file.txt");
                $n = 1;
                foreach ($a as $line) {
                    echo $n++ . ". " . htmlspecialchars($line) . "<br>";
                }
            } else {
                echo "Файл file.txt не найден.";
            }
            break;

        // === ЗАДАНИЕ 2 ===
        case "2":
            echo "<h3>Задание 2 — Добавление и удаление строк</h3>";

            if (file_exists("file.txt")) {
                // Добавление текста в начало файла
                $f = fopen("file.txt", "r");
                $text = fread($f, filesize("file.txt"));
                fclose($f);

                $text_towr = "Some Text to write in file\n";
                $f = fopen("file.txt", "w");
                fwrite($f, $text_towr . $text);
                fclose($f);

                echo "Текст добавлен в начало файла.<br>";

                // Удаление строки
                $f_1 = file("file.txt");
                $n_str = 2; // индекс (третья строка, т.к. нумерация с 0)
                if (isset($f_1[$n_str])) {
                    array_splice($f_1, $n_str, 1);
                    $f = fopen("file.txt", "w");
                    foreach ($f_1 as $line) fwrite($f, $line);
                    fclose($f);
                    echo "Удалена строка с индексом $n_str.<br>";
                } else {
                    echo "Строка $n_str не найдена.<br>";
                }

                echo "<pre>" . htmlspecialchars(file_get_contents("file.txt")) . "</pre>";
            } else {
                echo "Файл file.txt не найден.";
            }
            break;

        // === ЗАДАНИЕ 3 ===
        case "3":
            echo "<h3>Задание 3 — Копирование / переименование / удаление</h3>";
            echo "Пример выполнения:<br>";

            // Демонстрация без выполнения
            echo "<pre>
unlink('file.txt');     // удалить файл
rmdir('papka1/');       // удалить пустую папку
copy('otkuda.txt','kuda.txt'); // копировать
rename('chto.txt','vo_chto.txt'); // переименовать
</pre>";

            echo "ыыыыы спать хочу!";
            break;

        // === ЗАДАНИЕ 4 ===
        case "4":
            echo "<h3>Задание 4 — Редактирование строки файла</h3>";
            if (file_exists("file.txt")) {
                $f_2 = file("file.txt");
                $n_str = 2; // индекс изменяемой строки
                if (isset($f_2[$n_str])) {
                    $f_2[$n_str] = "Новое значение\n";
                    $f = fopen("file.txt", "w");
                    foreach ($f_2 as $line) fwrite($f, $line);
                    fclose($f);
                    echo "Строка $n_str изменена.<br>";
                    echo "<pre>" . htmlspecialchars(file_get_contents("file.txt")) . "</pre>";
                } else {
                    echo "Строка $n_str не найдена.<br>";
                }
            } else {
                echo "Файл file.txt не найден.";
            }
            break;

        // === ЗАДАНИЕ 5 ===
        case "5":
            echo "<h3>Задание 5 — Работа со строками</h3>";

            $str_1 = "Первая строка ";
            $str_2 = "Вторая строка";
            $str_3 = "строка";

            echo "Длина первой строки = " . strlen($str_1) . "<br>";
            echo "Длина второй строки = " . strlen($str_2) . "<br>";

            $p = strstr($str_1, $str_3);
            echo "Поиск подстроки: " . ($p ? $p : "не найдена") . "<br>";

            $sr = strcmp($str_1, $str_2);
            echo "Сравнение строк: $sr<br>";
            break;

        default:
            echo "Выберите задание.";
    }
}
?>
</body>
</html>