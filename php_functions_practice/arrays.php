<!DOCTYPE html>
<html>
<head>
    <title>Работа с массивами</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .example { border: 1px solid #ddd; padding: 15px; margin: 15px 0; }
        pre { background: #f8f8f8; padding: 10px; overflow: auto; }
    </style>
</head>
<body>
    <h1>Функции для работы с массивами</h1>
    
    <div class="example">
        <h2>1. Создание и базовые операции</h2>
        <?php
        // Создание массивов
        $numbers = [1, 2, 3, 4, 5];
        $users = [
            ['id' => 1, 'name' => 'Иван', 'age' => 25],
            ['id' => 2, 'name' => 'Мария', 'age' => 30],
            ['id' => 3, 'name' => 'Петр', 'age' => 28]
        ];
        
        echo "<h3>Индексный массив:</h3>";
        echo "<pre>"; print_r($numbers); echo "</pre>";
        
        echo "<h3>Ассоциативный массив:</h3>";
        echo "<pre>"; print_r($users); echo "</pre>";
        ?>
    </div>
    
    <div class="example">
        <h2>2. Добавление и удаление элементов</h2>
        <?php
        $arr = ['яблоко', 'банан'];
        
        echo "<p>Исходный: "; print_r($arr); echo "</p>";
        
        array_push($arr, 'апельсин');
        echo "<p>После array_push: "; print_r($arr); echo "</p>";
        
        array_pop($arr);
        echo "<p>После array_pop: "; print_r($arr); echo "</p>";
        
        array_unshift($arr, 'персик');
        echo "<p>После array_unshift: "; print_r($arr); echo "</p>";
        
        array_shift($arr);
        echo "<p>После array_shift: "; print_r($arr); echo "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>3. Обход массива</h2>
        <?php
        $products = [
            'phone' => 10000,
            'laptop' => 50000,
            'tablet' => 20000
        ];
        
        echo "<h3>foreach для ассоциативного массива:</h3>";
        echo "<ul>";
        foreach ($products as $name => $price) {
            echo "<li>$name: " . number_format($price, 0, '', ' ') . " руб.</li>";
        }
        echo "</ul>";
        
        echo "<h3>array_map - применение функции к каждому элементу:</h3>";
        $pricesWithTax = array_map(function($price) {
            return $price * 1.2; // +20% налог
        }, $products);
        echo "<pre>"; print_r($pricesWithTax); echo "</pre>";
        ?>
    </div>
    
    <div class="example">
        <h2>4. Поиск в массивах</h2>
        <?php
        $fruits = ['яблоко', 'банан', 'апельсин', 'груша'];
        
        echo "<p>Массив: "; print_r($fruits); echo "</p>";
        echo "<p>in_array('банан'): " . (in_array('банан', $fruits) ? 'найден' : 'не найден') . "</p>";
        echo "<p>array_search('апельсин'): " . array_search('апельсин', $fruits) . "</p>";
        echo "<p>array_key_exists для ассоциативного массива: " . 
             (array_key_exists('laptop', $products) ? 'ключ существует' : 'ключа нет') . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>5. Сортировка массивов</h2>
        <?php
        $unsorted = [5, 2, 8, 1, 9];
        $unsortedCopy = $unsorted;
        
        sort($unsortedCopy);
        echo "<p>Исходный: "; print_r($unsorted); echo "</p>";
        echo "<p>После sort(): "; print_r($unsortedCopy); echo "</p>";
        
        rsort($unsortedCopy);
        echo "<p>После rsort() (обратная): "; print_r($unsortedCopy); echo "</p>";
        
        // Сортировка ассоциативного массива
        ksort($products);
        echo "<p>После ksort() (по ключам): "; print_r($products); echo "</p>";
        
        asort($products);
        echo "<p>После asort() (по значениям): "; print_r($products); echo "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>6. Полезные функции для работы с данными</h2>
        <?php
        echo "<p>count(\$products): " . count($products) . " элементов</p>";
        echo "<p>implode(', ', \$fruits): " . implode(', ', $fruits) . "</p>";
        
        $merged = array_merge($fruits, ['виноград', 'киви']);
        echo "<p>array_merge(): "; print_r($merged); echo "</p>";
        
        $slice = array_slice($fruits, 1, 2);
        echo "<p>array_slice(1, 2): "; print_r($slice); echo "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>Практическая задача: Фильтрация пользователей</h2>
        <?php
        function filterUsersByAge($users, $minAge) {
            return array_filter($users, function($user) use ($minAge) {
                return $user['age'] >= $minAge;
            });
        }
        
        echo "<h3>Исходный массив пользователей:</h3>";
        echo "<pre>"; print_r($users); echo "</pre>";
        
        $filtered = filterUsersByAge($users, 28);
        echo "<h3>Пользователи старше 27 лет:</h3>";
        echo "<pre>"; print_r($filtered); echo "</pre>";
        ?>
    </div>
</body>
</html>