<?php
function which_is_larger(int|float $n1, int|float $n2)
{
    if ($n1 > $n2) {
        return $n1;
    }
    if ($n2 > $n1) {
        return $n2;
    }
    return NULL;

}

function H(string $character = 'H', string $spacer = ' '): void
{
    $c = $character;
    $s = $spacer;
    
    print "$c$c$c$s$s$s$s$s$c$c$c\n";
    print "$c$c$c$s$s$s$s$s$c$c$c\n"; 
    print "$c$c$c$c$c$c$c$c$c$c$c\n";
    print "$c$c$c$c$c$c$c$c$c$c$c\n";
    print "$c$c$c$s$s$s$s$s$c$c$c\n"; 
    print "$c$c$c$s$s$s$s$s$c$c$c\n\n";
}