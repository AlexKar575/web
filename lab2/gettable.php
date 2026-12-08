<?php
declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения и возвращает число вызовов функции
 *
 * @param int $cols Количество столбцов (по умолчанию 10)
 * @param int $rows Количество строк (по умолчанию 10)
 * @param string $color Цвет заголовков строк и столбцов (по умолчанию '#ffff00')
 * @return int Общее количество вызовов функции
 */
function getTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
	static $count = 0;
	$count++;

	echo "<table>\n";
	for ($r = 1; $r <= $rows; $r++) {
		echo "\t<tr>\n";
		for ($c = 1; $c <= $cols; $c++) {
			$val = $r * $c;
			if ($r === 1 || $c === 1) {
				echo "\t\t<th style='background-color: " . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . "; font-weight: bold;'>$val</th>\n";
			} else {
				echo "\t\t<td>$val</td>\n";
			}
		}
		echo "\t</tr>\n";
	}
	echo "</table>\n<br>\n";

	return $count;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения (функция getTable)</title>
	<style>
		body {
			background-color: #fff0f5;
		}
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
			text-align: center;
		}
	</style>
</head>
<body> 
	<h1>Таблица умножения</h1>
	<?php
	echo "<h3>Вызов без параметров:</h3>\n";
	getTable();

	echo "<h3>Вызов с одним параметром (cols = 5):</h3>\n";
	getTable(5);

	echo "<h3>Вызов с двумя параметрами (cols = 6, rows = 6):</h3>\n";
	getTable(6, 6);

	echo "<h3>Вызов с тремя параметрами (cols = 4, rows = 4, color = '#90ee90'):</h3>\n";
	$totalCalls = getTable(4, 4, '#90ee90');

	echo "<p><strong>Функция getTable была вызвана: $totalCalls раз(а).</strong></p>\n";
	?> 
</body>
</html>

