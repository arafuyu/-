<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $course = htmlspecialchars($_POST['course']);
    $rating = htmlspecialchars($_POST['rating']);
    $recommend = isset($_POST['recommend']) ? "Да" : "Нет";
    $hidden = htmlspecialchars($_POST['hidden_data']);

    echo "<h2>Здравствуйте, $name! 🎉</h2>";
    echo "<p>Вы прошли курс: <b>$course</b></p>";
    echo "<p>Ваша оценка: <b>$rating</b></p>";
    echo "<p>Рекомендуете друзьям: <b>$recommend</b></p>";
    echo "<p>(Служебное поле: $hidden)</p>";
} else {
    echo "<p>Нет данных. Вернитесь к анкете.</p>";
}
?>

<br>
<a href="index.php">
  <button>Вернуться к анкете</button>
</a>
