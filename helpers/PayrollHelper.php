<?php

//SSS Formula
function calculateSSS(float $gross): float {
    if ($gross < 5250) return 250;
    if ($gross >= 19750) return 1000;

    // Calculate bracket index
    $base = 5250;
    $step = 500;
    $start_deduction = 275;

    $bracket = floor(($gross - $base) / $step);
    return $start_deduction + ($bracket * 25);
}
