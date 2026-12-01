<?php 

$colors = ['red', 'not_red', 'bright_red', 'dark_red', 'blue_but_red', 'blue', 'blue'];
$randomcolor = array_rand ($colors);
print $colors[$randomcolor] . "\n";    

print("\n");

foreach ($colors as $index => $color) {
    print $index . " " . $color ."\n";
}

print("\n");

$lastcolor = array_pop($colors);
print $lastcolor . "\n";
var_dump($colors);

unset($colors[2]);
var_dump($colors);

$deleted_first = array_shift ($colors);   
var_dump($colors);

$dublicates = array_unique($colors);
var_dump($colors);

print("\n");

$numbers = ["23", "31", "55"];
$number_of_numbers = count($numbers);
$average_of_numbers = array_sum($numbers) / $number_of_numbers;
print $average_of_numbers . "\n";