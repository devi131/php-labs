<?php
$currentAge = filter_input(INPUT_POST, 'age');
$nextAge = $currentAge + 1;
?>
<!doctype html><html><body>
    На ваш наступний день народження вам буде: <?= $nextAge ?> років.
</body></html>