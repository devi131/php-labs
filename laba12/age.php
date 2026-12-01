<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST'); 
$age = ''; 
$errorMessage = ''; 
$isValid = true; 

if ($isSubmitted) {
    $age = filter_input(INPUT_POST, 'age');
    
    if (empty($age)) {
        $isValid = false;
        $errorMessage = 'пусте нізя';
    } elseif (!is_numeric($age)) {
        $isValid = false;
        $errorMessage = 'тільки числа';
    }
    
    if ($isValid) {
        $nextAge = $age + 1;
        print "<h1>Тобі буде: $nextAge</h1>";
        die();
    }
}
?>

<!doctype html>
<html>
<head>
    <title>Форма віку</title>
    <style>.error { color: red; font-weight: bold; margin-bottom: 10px; }</style>
</head>
<body>
    <h2>Введіть ваш вік</h2>
    
    <?php if ($isSubmitted && !$isValid): ?>
        <div class="error"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="POST">
        Вік: <input type="text" name="age" value="<?= $age ?>">
        <input type="submit" value="Відправити">
    </form>
</body>
</html>