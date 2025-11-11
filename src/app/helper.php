<?php

function formatDollarAmount(float $amount): string
{
    $isNegative = $amount < 0;

    return  ($isNegative ? '-' : '') . '$' . number_format(abs($amount), 2);
}

function formatDate(string $date): string
{
    return date('M j, Y', strtotime($date));
}

function dd(mixed $data): void
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

function prettyPrint(mixed $data): void
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}