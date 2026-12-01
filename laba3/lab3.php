<?php 

$name = 'devi';
print($name . ' is learning php' . "\n");


$fruit = 'apple';
print("$fruit juice is made of {$fruit}s.\n");
$fruit = 'orange';
print("$fruit juice is made of {$fruit}s.\n");

print <<< TEXT
PHP is fun \n
\u{0036}
\u{0037}
\u{1F412}
\n
TEXT;

$appleJuice = "apple juice is made from apples.\n";
print($appleJuice);
print(str_replace('apple', 'grape', $appleJuice));