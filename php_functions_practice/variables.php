<!DOCTYPE html>
<html>
<head>
    <title>Обработка переменных</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .example { background: #f5f5f5; padding: 15px; margin: 10px 0; }
        .result { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Обработка переменных в PHP</h1>
    
    <div class="example">
        <h2>1. Проверка и определение типа переменных</h2>
        <?php
        $stringVar = "Hello World";
        $intVar = 42;
        $floatVar = 3.14;
        $arrayVar = [1, 2, 3];
        $nullVar = null;
        
        echo "<p>Тип '\$stringVar': " . gettype($stringVar) . "</p>";
        echo "<p>Тип '\$intVar': " . gettype($intVar) . "</p>";
        echo "<p>Тип '\$floatVar': " . gettype($floatVar) . "</p>";
        echo "<p>is_array(\$arrayVar): " . (is_array($arrayVar) ? 'true' : 'false') . "</p>";
        echo "<p>is_null(\$nullVar): " . (is_null($nullVar) ? 'true' : 'false') . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>2. Проверка существования и пустоты</h2>
        <?php
        $definedVar = "I exist";
        
        echo "<p>isset(\$definedVar): " . (isset($definedVar) ? 'true' : 'false') . "</p>";
        echo "<p>isset(\$undefinedVar): " . (isset($undefinedVar) ? 'true' : 'false') . "</p>";
        echo "<p>empty(''): " . (empty('') ? 'true' : 'false') . "</p>";
        echo "<p>empty(0): " . (empty(0) ? 'true' : 'false') . "</p>";
        echo "<p>empty('text'): " . (empty('text') ? 'true' : 'false') . "</p>";
        ?>
    </div>
    
    <div class="example">
        <h2>3. Преобразование типов</h2>
        <?php
        $number = "123.45";
        
        echo "<p>Исходное: '$number' (тип: " . gettype($number) . ")</p>";
        echo "<p>intval(\$number): " . intval($number) . "</p>";
        echo "<p>floatval(\$number): " . floatval($number) . "</p>";
        echo "<p>strval(123): '" . strval(123) . "'</p>";
        
        // settype изменяет исходную переменную
        $changeMe = "456";
        settype($changeMe, "integer");
        echo "<p>После settype(\$changeMe, 'integer'): $changeMe (тип: " . gettype($changeMe) . ")</p>";
        ?>
    </div>
</body>
</html>