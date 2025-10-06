<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "<h2>Здравствуйте, $name! 🎉</h2>";
    echo "<p>Спасибо за прохождение курсов!</p>";
} else {
    echo "<p>Нет данных для приветствия.</p>";
}
?>

<br>
<a href="index.php">
  <button>Вернуться на главную.</button>
</a>
