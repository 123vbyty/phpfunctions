<!DOCTYPE html>
<html>
<head>
    <title>Практика функций PHP</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px;
            background: #f5f5f5;
        }
        h1 { 
            color: #333; 
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        .menu-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .menu-item h2 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .menu-item p {
            color: #666;
            line-height: 1.6;
        }
        .counter {
            background: #3498db;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h1>🎯 Практика функций PHP</h1>
    
    <p>Добро пожаловать в практическое руководство по функциям PHP!<br>
    Выберите раздел для изучения:</p>
    
    <div class="menu">
        <a href="variables.php" class="menu-item">
            <div class="counter">1</div>
            <h2>Обработка переменных</h2>
            <p>Функции для работы с типами переменных, проверки и преобразования: gettype(), isset(), empty(), intval() и другие.</p>
        </a>
        
        <a href="strings.php" class="menu-item">
            <div class="counter">2</div>
            <h2>Работа со строками</h2>
            <p>Функции для манипуляции строками: strlen(), substr(), str_replace(), explode(), htmlspecialchars() и другие.</p>
        </a>
        
        <a href="arrays.php" class="menu-item">
            <div class="counter">3</div>
            <h2>Массивы</h2>
            <p>Функции для работы с массивами: array_push(), array_pop(), array_map(), sort(), array_filter() и другие.</p>
        </a>
        
        <a href="datetime.php" class="menu-item">
            <div class="counter">4</div>
            <h2>Дата и время</h2>
            <p>Функции для работы с датами: date(), time(), strtotime(), mktime(), date_diff() и другие.</p>
        </a>
        
        <a href="math.php" class="menu-item">
            <div class="counter">5</div>
            <h2>Математические функции</h2>
            <p>Математические операции: round(), ceil(), floor(), rand(), number_format() и другие.</p>
        </a>
    </div>
    
    <div style="margin-top: 40px; padding: 20px; background: white; border-radius: 8px;">
        <h3>📋 Инструкция по использованию:</h3>
        <ol>
            <li>Создайте папку <code>php_functions_practice</code> в <code>C:\xampp\htdocs\</code></li>
            <li>Скопируйте все файлы в эту папку</li>
            <li>Запустите XAMPP и запустите Apache</li>
            <li>Откройте в браузере: <a href="http://localhost/php_functions_practice/">http://localhost/php_functions_practice/</a></li>
            <li>Нажимайте на разделы и изучайте примеры</li>
            <li>Изменяйте код в файлах для экспериментов</li>
        </ol>
        
        <h3>🔄 Как обновить страницу после изменений:</h3