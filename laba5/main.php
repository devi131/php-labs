<?php
print '123';
require_once __DIR__ . '/file2.php';
print '789' . "\n";
print "\n";

require_once __DIR__ . '/func5.php';
print "4 and 5: ";
var_dump(which_is_larger(4, 5));

print "21 and 19: ";
var_dump(which_is_larger(21, 19));

print "3 and 3: ";
var_dump(which_is_larger(3, 3));

print "2.5 and 1.5: ";
var_dump(which_is_larger(2.5, 1.5));

print "\n";

H();
H(character: '#');
H(spacer: '.');