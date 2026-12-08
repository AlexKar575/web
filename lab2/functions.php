<?php
declare(strict_types=1);

/**
 * Применяет функцию обратного вызова ко всем элементам массива
 *
 * @template T
 * @template R
 * @param array<T> $arr Исходный массив
 * @param callable(T): R $callback Функция обратного вызова
 * @return array<R> Новый массив с преобразованными элементами
 */
function map(array $arr, callable $callback): array
{
	$result = [];
	foreach ($arr as $item) {
		$result[] = $callback($item);
	}
	return $result;
}

/**
 * Анонимная функция для обмена значений двух переменных по ссылке
 *
 * @param mixed $a Первая переменная
 * @param mixed $b Вторая переменная
 * @return void
 */
$swap = function (mixed &$a, mixed &$b): void {
	$temp = $a;
	$a = $b;
	$b = $temp;
};
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с функциями ($swap и map)</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Работа с функциями</h1>

	<h2>1. Анонимная функция $swap()</h2>
	<?php
	$a = 5;
	$b = 8;
	echo "<p>До вызова \$swap: a = $a, b = $b</p>\n";
	$swap($a, $b);
	echo "<p>После вызова \$swap: a = $a, b = $b</p>\n";
	echo '<p>Проверка: 5 === $b (' . var_export(5 === $b, true) . '), 8 === $a (' . var_export(8 === $a, true) . ')</p>';
	?>

	<h2>2. Функция map() со стрелочной функцией возведения в квадрат</h2>
	<?php
	$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
	$squared = map($numbers, fn(int $n): int => $n ** 2);

	echo '<p>Исходный массив: ' . implode(', ', $numbers) . '</p>';
	echo '<p>Результат map (возведение в квадрат): ' . implode(', ', $squared) . '</p>';
	?>
</body>
</html>

