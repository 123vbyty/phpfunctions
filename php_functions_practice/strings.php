<!DOCTYPE html>
<html>
<head>
    <title>Работа со строками</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .example { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
        pre { background: #f0f0f0; padding: 10px; }
    </style>
</head>
<body>
    <h1>Функции для работы со строками</h1>
    
    <?php
    $text = "   Привет, мир PHP!   ";
    $lorem = "Lorem ipsum dolor sit amet, consectetur adipiscing elit.";
    ?>
    
    <div class="example">
        <h2>Оригинальная строка:</h2>
        <pre><?php echo htmlspecialchars($text); ?></pre>
    </div>
    
    <div class="example">
        <h2>1. Длина строки</h2>
        <p>strlen(): <?php echo strlen($text); ?> байт</p>
        <p>mb_strlen(): <?php echo mb_strlen($text); ?> символов</p>
    </div>
    
    <div class="example">
        <h2>2. Обрезка пробелов</h2>
        <p>trim(): "<?php echo trim($text); ?>"</p>
        <p>ltrim(): "<?php echo ltrim($text); ?>" (слева)</p>
        <p>rtrim(): "<?php echo rtrim($text); ?>" (справа)</p>
    </div>
    
    <div class="example">
        <h2>3. Регистр символов</h2>
        <p>strtoupper(): <?php echo strtoupper($text); ?></p>
        <p>strtolower(): <?php echo strtolower($text); ?></p>
        <p>mb_strtoupper(): <?php echo mb_strtoupper($text); ?></p>
        <p>ucfirst(): <?php echo ucfirst(trim($text)); ?></p>
    </div>
    
    <div class="example">
        <h2>4. Поиск и замена</h2>
        <?php
        echo "<p>strpos('мир'): " . strpos($text, 'мир') . " (позиция)</p>";
        echo "<p>str_replace('мир', 'друг'): " . str_replace('мир', 'друг', $text) . "</p>";
        echo "<p>substr(0, 10): '" . substr(trim($text), 0, 10) . "...'</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>5. Разделение и соединение</h2>
        <?php
        $words = explode(' ', trim($text));
        echo "<p>explode(' '): ";
        print_r($words);
        echo "</p>";
        
        echo "<p>implode('-', \$words): " . implode('-', $words) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>6. Безопасность (важно для веб-приложений!)</h2>
        <?php
        $dangerous = "<script>alert('XSS Attack!');</script>";
        echo "<p>Опасный ввод: " . htmlspecialchars($dangerous) . "</p>";
        echo "<p>После htmlspecialchars(): " . htmlspecialchars($dangerous) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>Практическая задача: Форматирование ФИО</h2>
        <?php
        function formatFullName($fullName) {
            $nameParts = explode(' ', trim($fullName));
            foreach ($nameParts as &$part) {
                $part = mb_convert_case($part, MB_CASE_TITLE, "UTF-8");
            }
            return implode(' ', $nameParts);
        }
        
        $input = "иванов иван иванович";
        echo "<p>Исходное: $input</p>";
        echo "<p>После форматирования: " . formatFullName($input) . "</p>";
        ?>
    </div>
</body>
</html>