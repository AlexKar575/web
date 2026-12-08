<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте файл config.php и определите в нём константы DB_NAME, DB_USER, DB_PASSWORD, DB_HOST, DB_CHARSET
- С помощью require_once подключите config.php 
- Подключитесь к серверу MySQL, выберите базу данных
- Установите кодировку по умолчанию для текущего соединения
- Проверьте, была ли корректным образом отправлена форма
- Если она была отправлена: отфильтруйте полученные данные 
  с помощью функций trim(), htmlspecialchars() и mysqli_real_escape_string(),
  сформируйте SQL-оператор на вставку данных в таблицу msgs и выполните его с помощью функции mysqli_query(). 
  После этого с помощью функции header() выполните перезапрос страницы, 
  чтобы избавиться от информации, переданной через форму
*/

if (file_exists(__DIR__ . '/config.php')) {
	require_once __DIR__ . '/config.php';
} else {
	require_once __DIR__ . '/config-sample.php';
}

$dbError = null;
mysqli_report(MYSQLI_REPORT_OFF);
$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$link) {
	$dbError = 'Ошибка подключения к базе данных: ' . mysqli_connect_error();
} else {
	mysqli_set_charset($link, DB_CHARSET);

	// Обработка отправки формы (добавление записи)
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = trim((string)($_POST['name'] ?? ''));
		$email = trim((string)($_POST['email'] ?? ''));
		$msg = trim((string)($_POST['msg'] ?? ''));

		if ($name !== '' && $email !== '' && $msg !== '') {
			$name = mysqli_real_escape_string($link, htmlspecialchars($name, ENT_QUOTES, 'UTF-8'));
			$email = mysqli_real_escape_string($link, htmlspecialchars($email, ENT_QUOTES, 'UTF-8'));
			$msg = mysqli_real_escape_string($link, htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'));

			$sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
			mysqli_query($link, $sql);
		}

		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}

	/*
	ЗАДАНИЕ 3
	- Проверьте, был ли запрос методом GET на удаление записи
	- Если он был: отфильтруйте полученные данные,
	  сформируйте SQL-оператор на удаление записи и выполните его.
	  После этого выполните перезапрос страницы, чтобы избавиться от информации, переданной методом GET
	*/
	if (isset($_GET['del'])) {
		$delId = abs((int)$_GET['del']);
		if ($delId > 0) {
			$sql = "DELETE FROM msgs WHERE id = $delId";
			mysqli_query($link, $sql);
		}

		header('Location: ' . $_SERVER['PHP_SELF']);
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			max-width: 800px;
			margin: 20px auto;
			padding: 0 15px;
		}
		.msg-card {
			background: #f9f9f9;
			border-left: 4px solid #007bff;
			padding: 12px 16px;
			margin-bottom: 15px;
			border-radius: 4px;
		}
		.msg-header {
			font-size: 14px;
			color: #555;
			margin-bottom: 8px;
		}
		.msg-text {
			font-size: 16px;
			line-height: 1.4;
		}
		.msg-delete {
			display: inline-block;
			margin-top: 8px;
			color: #dc3545;
			text-decoration: none;
			font-size: 13px;
		}
		.msg-delete:hover {
			text-decoration: underline;
		}
		.error {
			background: #f8d7da;
			color: #721c24;
			padding: 10px;
			border-radius: 4px;
		}
	</style>
</head>
<body>

<h1>Гостевая книга</h1>

<?php if ($dbError !== null): ?>
	<p class="error"><?=htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8')?></p>
	<p><em>Убедитесь, что в файле <code>config.php</code> указаны корректные параметры доступа к MySQL на хостинге/сервере, и выполнена инициализация таблицы из <code>schema.sql</code>.</em></p>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="post">
	<p>
		<label>Ваше имя:</label><br>
		<input type="text" name="name" size="40" required>
	</p>
	<p>
		<label>Ваш E-mail:</label><br>
		<input type="email" name="email" size="40" required>
	</p>
	<p>
		<label>Сообщение:</label><br>
		<textarea name="msg" cols="50" rows="5" required></textarea>
	</p>
	<p>
		<input type="submit" value="Добавить!">
	</p>
</form>

<hr>

<?php
/*
ЗАДАНИЕ 2
- Сформируйте SQL-оператор на выборку всех данных из таблицы
  msgs в обратном порядке и выполните его. Результат выборки
  сохраните в переменной.
- Закройте соединение с БД
- С помощью функции mysqli_num_rows() получите количество рядов результата выборки и выведите его на экран
- В цикле функцией mysqli_fetch_assoc() получите очередной ряд результата выборки в виде ассоциативного массива.
  Таким образом, используя этот цикл, выведите на экран все сообщения, а также информацию
  об авторе каждого сообщения. После каждого сообщения сформируйте ссылку для удаления этой
  записи. Информацию об идентификаторе удаляемого сообщения передавайте методом GET. 
  Для каждой ссылки добавьте в обработчик onclick запрос на подверждение удаления записи.
*/
if ($link) {
	$sql = 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC';
	$res = mysqli_query($link, $sql);

	if ($res !== false) {
		$totalMsgs = mysqli_num_rows($res);
		echo "<h3>Всего сообщений: $totalMsgs</h3>\n";

		while ($row = mysqli_fetch_assoc($res)) {
			$id = (int)$row['id'];
			$authorName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
			$authorEmail = htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8');
			$messageText = nl2br(htmlspecialchars($row['msg'], ENT_QUOTES, 'UTF-8'));

			echo "<div class='msg-card'>\n";
			echo "\t<div class='msg-header'><strong>$authorName</strong> (<a href='mailto:$authorEmail'>$authorEmail</a>)</div>\n";
			echo "\t<div class='msg-text'>$messageText</div>\n";
			echo "\t<a class='msg-delete' href='" . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . "?del=$id' onclick=\"return confirm('Вы уверены, что хотите удалить запись?');\">Удалить сообщение</a>\n";
			echo "</div>\n";
		}
		mysqli_free_result($res);
	}

	mysqli_close($link);
}
?>

</body>
</html>

