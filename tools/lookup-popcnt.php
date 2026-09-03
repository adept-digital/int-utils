<?php

if (PHP_SAPI !== 'cli') {
    exit(1);
}

function popcnt(int $a): int
{
    $r = 0;

    while ($a) {
        $a &= $a - 1;
        $r++;
    }

    return $r;
}

for ($i = 0; $i < 256; $i++) {
    echo popcnt($i) . ', ';

    if (($i & 15) === 15) {
        echo "\n";
    }
}