<?php
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$email = '';
$errorMessage = '';
$isValid = true;

if ($isSubmitted) {
    $email = filter_input(INPUT_POST, 'email');
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $isValid = false;
        $errorMessage = 'Переписуй';
    }
    if ($isValid) {
        print "<h1>Goodjob, твоя електронка:($email)</h1>";
        die(); 
    }
}
?>

<!doctype html>
<html>
<head>
    <title>Форма Email</title>
    <style>.error { color: red; font-weight: bold; margin-bottom: 10px; }</style>
</head>
<body>
    <h2>Введіть ваш Email</h2>
    
    <?php if ($isSubmitted && !$isValid): ?>
        <div class="error"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="POST">
        Email: <input type="text" name="email" value="<?= $email ?>">
        <input type="submit" value="Підтвердити">
    </form>
</body>
</html>