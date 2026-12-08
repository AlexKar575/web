<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции PHP</title>
</head>
<body>
	<h1>Загруженные модули и их функции</h1>
	<pre>
<?php
$extensions = get_loaded_extensions();
$totalFuncs = 0;

foreach ($extensions as $ext) {
	echo "<h2>" . htmlspecialchars($ext, ENT_QUOTES, 'UTF-8') . "</h2>\n";
	$funcs = get_extension_funcs($ext);
	if ($funcs !== false) {
		print_r($funcs);
		$totalFuncs += count($funcs);
	} else {
		echo "Функции отсутствуют\n";
	}
}

echo "\nВсего $totalFuncs функций.\n";
?>
	</pre>
</body>
</html>

