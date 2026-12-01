<?php 

do {
    $capital = readline ("Enter word: ");
} while ( $capital != ucfirst( $capital ) );

while(true) {
    $word = readline ("Enter second word: ");
    if (is_numeric($word)) {
        break;
}
}

for ( $i = 22; $i >= 0; $i = $i -1) {
    if ($i % 3 !=0) {
        continue;
    }
    print "$i\n";
    }