<!DOCTYPE html>
<html>
<head>
    <title>Математические функции</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .example { background: #e8f4f8; padding: 15px; margin: 10px 0; border-radius: 5px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #4CAF50; color: white; }
        .important { background: #fff3cd; padding: 10px; border-left: 4px solid #ffc107; }
    </style>
</head>
<body>
    <h1>Математические функции в PHP</h1>
    
    <div class="example">
        <h2>1. Базовые арифметические операции</h2>
        <?php
        $a = 10.5;
        $b = 3;
        
        echo "<p>a = $a, b = $b</p>";
        echo "<table>";
        echo "<tr><th>Операция</th><th>Функция</th><th>Результат</th></tr>";
        echo "<tr><td>Модуль</td><td>abs(-$a)</td><td>" . abs(-$a) . "</td></tr>";
        echo "<tr><td>Степень</td><td>pow($a, $b)</td><td>" . pow($a, $b) . "</td></tr>";
        echo "<tr><td>Квадратный корень</td><td>sqrt($a)</td><td>" . sqrt($a) . "</td></tr>";
        echo "<tr><td>Остаток от деления</td><td>fmod($a, $b)</td><td>" . fmod($a, $b) . "</td></tr>";
        echo "</table>";
        ?>
    </div>
    
    <div class="important">
        <h2>2. Округление чисел (особое внимание!)</h2>
        <?php
        $numbers = [3.14, 3.5, 3.49, 3.99, -3.5, -3.49];
        
        echo "<table>";
        echo "<tr><th>Число</th><th>round()</th><th>ceil()</th><th>floor()</th><th>intval()</th></tr>";
        
        foreach ($numbers as $num) {
            echo "<tr>";
            echo "<td>$num</td>";
            echo "<td>" . round($num) . "</td>";
            echo "<td>" . ceil($num) . "</td>";
            echo "<td>" . floor($num) . "</td>";
            echo "<td>" . intval($num) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h3>Округление с точностью</h3>";
        $pi = 3.14159265359;
        echo "<p>Число π: $pi</p>";
        echo "<p>round(π, 2): " . round($pi, 2) . "</p>";
        echo "<p>round(π, 4): " . round($pi, 4) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>3. Минимум и максимум</h2>
        <?php
        $values = [15, 3, 42, 7, 25];
        
        echo "<p>Массив: "; print_r($values); echo "</p>";
        echo "<p>min(): " . min($values) . "</p>";
        echo "<p>max(): " . max($values) . "</p>";
        echo "<p>min(10, 20, 5): " . min(10, 20, 5) . "</p>";
        echo "<p>max(10, 20, 5): " . max(10, 20, 5) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>4. Генерация случайных чисел</h2>
        <?php
        echo "<p>rand(): " . rand() . " (случайное число)</p>";
        echo "<p>rand(1, 10): " . rand(1, 10) . " (от 1 до 10)</p>";
        echo "<p>mt_rand(1, 100): " . mt_rand(1, 100) . " (более современный)</p>";
        
        // Генерация случайного пароля
        function generatePassword($length = 8) {
            $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $chars[rand(0, strlen($chars) - 1)];
            }
            return $password;
        }
        
        echo "<p>Случайный пароль: " . generatePassword() . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>5. Математические константы и тригонометрия</h2>
        <?php
        echo "<p>M_PI: " . M_PI . "</p>";
        echo "<p>M_E: " . M_E . " (число e)</p>";
        
        $angle = 45; // градусы
        $radians = deg2rad($angle);
        
        echo "<p>Угол: {$angle}°</p>";
        echo "<p>sin($angle°): " . sin($radians) . "</p>";
        echo "<p>cos($angle°): " . cos($radians) . "</p>";
        echo "<p>tan($angle°): " . tan($radians) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>6. Форматирование чисел</h2>
        <?php
        $largeNumber = 1234567.891234;
        
        echo "<p>Исходное число: $largeNumber</p>";
        echo "<p>number_format(): " . number_format($largeNumber) . "</p>";
        echo "<p>number_format(, 2): " . number_format($largeNumber, 2) . "</p>";
        echo "<p>number_format(, 2, ',', ' '): " . number_format($largeNumber, 2, ',', ' ') . "</p>";
        
        // Для денежных значений
        $price = 1234.5;
        echo "<p>Цена: " . number_format($price, 2, ',', ' ') . " руб.</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>Практическая задача: Калькулятор НДС</h2>
        <?php
        function calculateVAT($amount, $vatRate = 20) {
            $vat = $amount * ($vatRate / 100);
            $total = $amount + $vat;
            
            return [
                'amount' => round($amount, 2),
                'vat_rate' => $vatRate,
                'vat' => round($vat, 2),
                'total' => round($total, 2)
            ];
        }
        
        $result = calculateVAT(1000);
        echo "<h3>Расчет НДС:</h3>";
        echo "<p>Сумма: " . number_format($result['amount'], 2, ',', ' ') . " руб.</p>";
        echo "<p>Ставка НДС: {$result['vat_rate']}%</p>";
        echo "<p>НДС: " . number_format($result['vat'], 2, ',', ' ') . " руб.</p>";
        echo "<p><strong>Итого: " . number_format($result['total'], 2, ',', ' ') . " руб.</strong></p>";
        ?>
    </div>
</body>
</html>