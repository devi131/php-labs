<?php

$people = [
    'Zelda' => 1.6,
    'Link' => 1.5,
    'Ganon' => 5.5
];

foreach ($people as $name => $height) {
    print "$name: $height m\n";
}

$movies = [
    'Star Wars: Episode III – Revenge of the Sith' => [
        'duration' => 140,
        'leadingActor' => 'Ewan McGregor'
    ],
    'Ford v Ferrari' => [
        'duration' => 152,
        'leadingActor' => 'Christian Bale'
    ],
    'Iron Man' => [
        'duration' => 126,
        'leadingActor' => 'Robert Downey Jr.'
    ]
];

foreach ($movies as $title => $data) {
    print "Назва фільму: $title, Тривалість фільму: {$data['duration']} \n";
}

$oddNumbers = [1, 3, 5, 7, 9];
$evenNumbers = [2, 4, 6, 8];
$combined = [...$oddNumbers, $evenNumbers];

sort($combined);
print_r($combined);