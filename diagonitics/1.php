<?php

$tab = [8000, 5000, 15000, 3000, 12000];

function tabSum($tab)
{
    $sum = 0;
    foreach($tab as $key => $value){
       $sum += $value;
    }
    return $sum;
}

echo tabSum($tab);