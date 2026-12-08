<?php
declare(strict_types=1);

// Регистрация автозагрузчика классов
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
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Объектно-ориентированное программирование</title>
</head>
<body>
	<h1>Пользователи системы</h1>

	<h2>Обычные пользователи (User):</h2>
	<?php
	$user1 = new User('Александр', 'alex', 'secret123');
	$user2 = new User('Иван', 'ivan_p', 'ivanPass1');
	$user3 = new User('Елена', 'elena_w', 'qweRty987');

	$user1->showInfo();
	$user2->showInfo();
	$user3->showInfo();
	?>

	<h2>Суперпользователь (SuperUser):</h2>
	<?php
	$superUser = new SuperUser('Администратор', 'admin', 'Root@12345', 'Главный администратор');
	$superUser->showInfo();
	?>

	<h2>Удаление объектов (деструкторы):</h2>
</body>
</html>

