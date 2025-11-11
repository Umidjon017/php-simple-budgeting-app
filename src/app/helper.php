<?php

declare(strict_types = 1);

function formatDollarAmount(float $amount): string
{
    $isNegative = $amount < 0;

    return ($isNegative ? '-' : '') . '$' . number_format(abs($amount), 2);
}

function prettyPrint(mixed $data): void
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}

function dd(mixed $data): void
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}