<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторные работы по Web-программированию | Карутин Александр</title>
    <style>
        :root {
            --primary: #1976d2;
            --primary-dark: #115293;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --badge-bg: #e0f2fe;
            --badge-text: #0369a1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            padding: 30px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        h1 {
            font-size: 26px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .student-info {
            color: var(--text-muted);
            font-size: 15px;
        }

        .student-info span {
            color: var(--text);
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .card-title {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
        }

        .badge {
            background: var(--badge-bg);
            color: var(--badge-text);
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 12px;
        }

        .links-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .links-list li a {
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 6px;
            background: #f1f5f9;
            transition: background 0.15s, color 0.15s;
        }

        .links-list li a:hover {
            background: var(--primary);
            color: #ffffff;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Лабораторные работы по Web-программированию</h1>
            <p class="student-info">
                Студент: <span>Карутин Александр Владимирович</span> | Группа: <span>41МО</span> | GitHub: <span><a href="https://github.com/AlexKar575/web" target="_blank">AlexKar575/web</a></span>
            </p>
        </header>

        <main class="grid">
            <!-- Лабораторная 1 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №1</h2>
                    <span class="badge">PHP Basics</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab1/phpinfo.php">phpinfo.php &mdash; Настройки PHP</a></li>
                    <li><a href="lab1/vars.php">vars.php &mdash; Переменные и вывод</a></li>
                    <li><a href="lab1/if.php">if.php &mdash; Конструкции if-elseif-else</a></li>
                    <li><a href="lab1/switch.php">switch.php &mdash; Конструкция switch</a></li>
                    <li><a href="lab1/match.php">match.php &mdash; Конструкция match (PHP 8)</a></li>
                    <li><a href="lab1/array.php">array.php &mdash; Массивы</a></li>
                    <li><a href="lab1/constant.php">constant.php &mdash; Константы</a></li>
                </ul>
            </section>

            <!-- Лабораторная 2 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №2</h2>
                    <span class="badge">Циклы и функции</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab2/for.php">for.php &mdash; Цикл for</a></li>
                    <li><a href="lab2/while.php">while.php &mdash; Цикл while</a></li>
                    <li><a href="lab2/table.php">table.php &mdash; Таблица умножения</a></li>
                    <li><a href="lab2/menu.php">menu.php &mdash; Навигационное меню</a></li>
                    <li><a href="lab2/gettable.php">gettable.php &mdash; Функция getTable()</a></li>
                    <li><a href="lab2/getmenu.php">getmenu.php &mdash; Функция getMenu()</a></li>
                    <li><a href="lab2/functions.php">functions.php &mdash; $swap() и map()</a></li>
                </ul>
            </section>

            <!-- Лабораторная 3 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №3</h2>
                    <span class="badge">Встроенные функции</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab3/strings.php">strings.php &mdash; Обработка строк</a></li>
                    <li><a href="lab3/date.php">date.php &mdash; Функции даты и времени</a></li>
                    <li><a href="lab3/constants.php">constants.php &mdash; Константы PHP</a></li>
                    <li><a href="lab3/functions.php">functions.php &mdash; Модули и функции</a></li>
                    <li><a href="lab3/site/index.php">site/index.php &mdash; Макет сайта (модули)</a></li>
                </ul>
            </section>

            <!-- Лабораторная 4 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №4</h2>
                    <span class="badge">Обработка форм</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab4/site/index.php">site/index.php &mdash; Сайт с GET-маршрутизацией</a></li>
                    <li><a href="lab4/site/index.php?id=table">site/table.php &mdash; Таблица с POST-формой</a></li>
                    <li><a href="lab4/site/index.php?id=calc">site/calc.php &mdash; Калькулятор на сайте</a></li>
                    <li><a href="lab4/calculator.php">calculator.php &mdash; Отдельный калькулятор</a></li>
                </ul>
            </section>

            <!-- Лабораторная 5 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №5</h2>
                    <span class="badge">Файлы и загрузка</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab5/file.php">file.php &mdash; Гостевая книга (файлы)</a></li>
                    <li><a href="lab5/upload.php">upload.php &mdash; Загрузка файлов на сервер</a></li>
                    <li><a href="lab5/upload/index.php">upload/index.php &mdash; Галерея изображений</a></li>
                    <li><a href="lab5/site/index.php?id=contact">site/contact.php &mdash; Отправка почты mail()</a></li>
                </ul>
            </section>

            <!-- Лабораторная 6 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №6</h2>
                    <span class="badge">Cookie и сессии</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab6/cookie.php">cookie.php &mdash; Счётчик посещений (Cookie)</a></li>
                    <li><a href="lab6/session/page1.php">session/page1.php &mdash; Страница 1 (Сессии)</a></li>
                    <li><a href="lab6/session/page2.php">session/page2.php &mdash; Страница 2 (Сессии)</a></li>
                    <li><a href="lab6/session/page3.php">session/page3.php &mdash; Страница 3 (Сессии)</a></li>
                </ul>
            </section>

            <!-- Лабораторная 7 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №7</h2>
                    <span class="badge">ООП в PHP</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab7/users.php">users.php &mdash; Демонстрация классов User и SuperUser</a></li>
                    <li><a href="lab7/src/Classes/User.php">User.php &mdash; Исходный код базового класса</a></li>
                    <li><a href="lab7/src/Classes/SuperUser.php">SuperUser.php &mdash; Исходный код суперпользователя</a></li>
                    <li><a href="lab7/README.md">README.md &mdash; Документация и диаграмма классов PlantUML</a></li>
                </ul>
            </section>

            <!-- Лабораторная 8 -->
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Лабораторная работа №8</h2>
                    <span class="badge">MySQL и БД</span>
                </div>
                <ul class="links-list">
                    <li><a href="lab8/gbook.php">gbook.php &mdash; Гостевая книга на MySQL</a></li>
                    <li><a href="lab8/config-sample.php">config-sample.php &mdash; Пример конфигурации БД</a></li>
                    <li><a href="lab8/schema.sql">schema.sql &mdash; Схема таблицы msgs</a></li>
                </ul>
            </section>
        </main>

        <footer>
            <p>&copy; <?=date('Y')?> Карутин Александр. Все лабораторные работы выполнены в соответствии с учебной программой.</p>
        </footer>
    </div>
</body>
</html>
