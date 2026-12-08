<?php
declare(strict_types=1);

/**
 * Отрисовывает навигационное меню (вертикальное или горизонтальное)
 *
 * @param array<int, array{link: string, href: string}> $menu Структура меню
 * @param bool $vertical Флаг вертикальной ориентации (true - вертикальное, false - горизонтальное)
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	echo "<ul class=\"$class\">\n";
	foreach ($menu as $item) {
		$link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
		$href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
		echo "\t<li><a href='$href'>$link</a></li>\n";
	}
	echo "</ul>\n";
}

$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Меню (функция getMenu)</title>
	<style>
		body {
			background-color: #fff0f5;
		}
		.menu {
			list-style-type: none;
			margin: 0;	
			padding: 0;
		}

		.horizontal li {
			display: inline-block;
			padding: 5px 15px;
		}
	</style>
</head>
<body>
	<h1>Меню</h1>
	
	<h2>Вертикальное меню:</h2>
	<nav>
	<?php
	// Задание 3: вертикальное меню
	getMenu($leftMenu);
	?> 
	</nav>

	<h2>Горизонтальное меню:</h2>
	<nav>
	<?php
	// Задание 4: горизонтальное меню
	getMenu($leftMenu, false);
	?>
	</nav>
</body>
</html>

