<?php
if (isset($_GET['name']) && isset($_GET['course']) && isset($_GET['rating'])) {
    $name = $_GET['name'];
    $course = $_GET['course'];
    $rating = $_GET['rating'];

    echo "<h3>Ваши данные:</h3>";
    echo "Имя: $name <br>";
    echo "Курс: $course <br>";
    echo "Оценка: $rating <br>";

    echo "<p><a href='hello.php?name=" . urlencode($name) . "'>Перейти к приветствию</a></p>";
} else {
    echo "<h2>Анкета по завершении курсов</h2>";
    echo "<ul>";
    echo "<li><a href='anketa1.php?name=Никита&course=PHP&rating=5'>Я — Никита, мой курс PHP, а оценка 5)</a></li>";
    echo "<li><a href='anketa1.php?name=Олег&course=Психология&rating=4'>Я — Олежа, курс психологический, оценка 4</a></li>";
    echo "<li><a href='anketa1.php?name=Ваня&course=Python&rating=5++'>Я — Ваня, курс Python, оценка... ну, ГПТ справится</a></li>";
    echo "</ul>";
}
?>
