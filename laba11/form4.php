<?php
$eco = filter_input(INPUT_POST, 'eco');
$recommendation = ($eco === 'yes') ? "Рекомендуємо купити електромобіль." : "Рекомендуємо купити бензинове авто.";
?>
<!doctype html><html><body><?= $recommendation ?></body></html>