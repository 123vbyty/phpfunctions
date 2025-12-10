<!DOCTYPE html>
<html>
<head>
    <title>Дата и время</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .example { border-left: 4px solid #4CAF50; padding: 15px; margin: 15px 0; background: #f9f9f9; }
        code { background: #eee; padding: 2px 5px; }
    </style>
</head>
<body>
    <h1>Работа с датой и временем</h1>
    
    <div class="example">
        <h2>1. Текущая дата и время</h2>
        <?php
        echo "<p><code>date('Y-m-d H:i:s')</code>: " . date('Y-m-d H:i:s') . "</p>";
        echo "<p><code>date('d.m.Y')</code>: " . date('d.m.Y') . "</p>";
        echo "<p><code>date('H:i')</code>: " . date('H:i') . " (текущее время)</p>";
        echo "<p><code>time()</code>: " . time() . " (таймштамп)</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>2. Создание произвольной даты</h2>
        <?php
        // Создание таймштампа для конкретной даты
        $customTimestamp = mktime(15, 30, 0, 12, 31, 2023);
        echo "<p><code>mktime(15,30,0,12,31,2023)</code>: " . date('Y-m-d H:i:s', $customTimestamp) . "</p>";
        
        // Использование strtotime
        echo "<p><code>strtotime('2023-12-31 23:59:59')</code>: " . date('Y-m-d H:i:s', strtotime('2023-12-31 23:59:59')) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>3. Форматирование дат</h2>
        <?php
        $now = time();
        
        $formats = [
            'Полная дата и время' => 'd.m.Y H:i:s',
            'Только дата' => 'd F Y',
            'День недели' => 'l',
            'Месяц текстом' => 'F',
            'Год' => 'Y',
            'Время в 12-часовом формате' => 'h:i:s A',
        ];
        
        foreach ($formats as $description => $format) {
            echo "<p><strong>$description</strong> (<code>$format</code>): " . date($format, $now) . "</p>";
        }
        ?>
    </div>
    
    <div class="example">
        <h2>4. Манипуляции с датами (strtotime)</h2>
        <?php
        echo "<p>Сегодня: " . date('d.m.Y') . "</p>";
        echo "<p>Завтра: " . date('d.m.Y', strtotime('+1 day')) . "</p>";
        echo "<p>Через неделю: " . date('d.m.Y', strtotime('+1 week')) . "</p>";
        echo "<p>Через месяц: " . date('d.m.Y', strtotime('+1 month')) . "</p>";
        echo "<p>Следующий понедельник: " . date('d.m.Y', strtotime('next Monday')) . "</p>";
        echo "<p>Первое число следующего месяца: " . date('d.m.Y', strtotime('first day of next month')) . "</p>";
        echo "<p>Последний день месяца: " . date('d.m.Y', strtotime('last day of this month')) . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>5. Разница между датами</h2>
        <?php
        $date1 = date_create('2023-01-01');
        $date2 = date_create('2023-12-31');
        $interval = date_diff($date1, $date2);
        
        echo "<p>С 01.01.2023 по 31.12.2023:</p>";
        echo "<ul>";
        echo "<li>Дней всего: " . $interval->days . "</li>";
        echo "<li>Месяцев: " . $interval->m . "</li>";
        echo "<li>Дней: " . $interval->d . "</li>";
        echo "<li>Всего месяцев: " . ($interval->y * 12 + $interval->m) . "</li>";
        echo "</ul>";
        
        // Простой расчет разницы в днях
        $start = strtotime('2023-10-01');
        $end = strtotime('2023-10-26');
        $daysDiff = ($end - $start) / (60 * 60 * 24);
        echo "<p>С 01.10.2023 по 26.10.2023: $daysDiff дней</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>6. Объектно-ориентированный подход (DateTime)</h2>
        <?php
        $datetime = new DateTime('2023-10-26 14:30:00');
        echo "<p>Создан объект DateTime: " . $datetime->format('Y-m-d H:i:s') . "</p>";
        
        $datetime->modify('+2 days');
        echo "<p>После modify('+2 days'): " . $datetime->format('Y-m-d H:i:s') . "</p>";
        
        $datetime->setDate(2024, 1, 15);
        echo "<p>После setDate(2024, 1, 15): " . $datetime->format('Y-m-d H:i:s') . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>Практическая задача: Калькулятор возраста</h2>
        <?php
        function calculateAge($birthDate) {
            $birth = date_create($birthDate);
            $today = date_create();
            $age = date_diff($birth, $today);
            return $age->y;
        }
        
        function daysUntilBirthday($birthDate) {
            $birth = date_create($birthDate);
            $today = date_create();
            
            // Устанавливаем год рождения на текущий год
            $currentYearBirthday = date_create($today->format('Y') . '-' . $birth->format('m-d'));
            
            // Если день рождения уже прошел в этом году, берем следующий год
            if ($currentYearBirthday < $today) {
                $currentYearBirthday->modify('+1 year');
            }
            
            $interval = date_diff($today, $currentYearBirthday);
            return $interval->days;
        }
        
        $birthDate = '1990-05-15';
        echo "<p>Дата рождения: $birthDate</p>";
        echo "<p>Возраст: " . calculateAge($birthDate) . " лет</p>";
        echo "<p>До следующего дня рождения: " . daysUntilBirthday($birthDate) . " дней</p>";
        ?>
    </div>
</body>
</html>