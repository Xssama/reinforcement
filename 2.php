<?php

function formatPrix(int $centimes)
{
    return $centimes / 100;
}

echo formatPrix(8000);