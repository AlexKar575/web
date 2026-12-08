<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
	$prefix = 'App\\Classes\\';
	$baseDir = __DIR__ . '/src/Classes/';

	$len = strlen($prefix);
	if (strncmp($prefix, $class, $len) !== 0) {
		return;
	}

	$relativeClass = substr($class, $len);
	$file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

	if (file_exists($file)) {
		require $file;
	}
});

use App\Classes\User;
use App\Classes\SuperUser;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Объектно-ориентированное программирование</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Пользователи системы</h1>

	<h2>Пользователи (User)</h2>
	<?php
	$user1 = new User('Александр', 'alex', 'secret123');
	$user2 = new User('Иван', 'ivan_p', 'ivanPass1');
	$user3 = new User('Елена', 'elena_w', 'qweRty987');

	$user1->showInfo();
	$user2->showInfo();
	$user3->showInfo();
	?>

	<h2>Суперпользователь (SuperUser)</h2>
	<?php
	$user = new SuperUser('Администратор', 'admin', 'Root@12345', 'Главный администратор');
	$user->showInfo();
	?>

	<h2>Удаление объектов (деструкторы)</h2>
	<?php
	unset($user1, $user2, $user3, $user);
	?>

	<h2>Диаграмма классов</h2>
	<p>
		<img src="https://plantuml.apps.uni-hamburg.de/png/AqXCpavCJrLGSYmeY8bnpaaiBaujLbAevk9I089a45yXj3Yr22YY00NQUOcvgLOAnIL5cNdf2D6S_FJCF0nXtGAW2UNvHIbm6OIE-FZa_3oWQ6boYGQocJeAA6RfAA2ReOamepWZlzmpBorVGzDAeIm_CmNPz9HKgE78ShN8FWikBKWjGlTUKNvEAZLTgwE0R28XjqFTXt2PhcwD7JWAk6gv0000" alt="Диаграмма классов User и SuperUser">
	</p>
	<p><a href="diagram.puml">Исходный файл диаграммы (diagram.puml)</a></p>
</body>
</html>
