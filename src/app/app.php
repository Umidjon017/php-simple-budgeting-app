<?php

declare (strict_types = 1);

function getTransactionFiles(string $dirPath): array
{
    $files = [];

    foreach (scandir($dirPath) as $file) {
        if (is_file($dirPath . DIRECTORY_SEPARATOR . $file)) {
            $files[] = $dirPath . $file;
        }
    }

    return $files;
}

function getTransactions(string $fileName, ?callable $transactionHandler = null): array
{
    if (! file_exists($fileName)) {
        trigger_error("File: $fileName does not exist", E_USER_ERROR);
    }

    $file = fopen($fileName, 'r');
    fgetcsv($file);

    $transactions = [];

    while (($transaction = fgetcsv($file)) !== false) {
        if ($transactionHandler !== null) {
            $transaction = $transactionHandler($transaction);
        }
        $transactions[] = $transaction;
    }

    return $transactions;
}

function extractTransactions(array $transactionRow): array
{
    [$dates, $checkNumbers, $descriptions, $amounts] = $transactionRow;

    $amounts = (float) str_replace(['$', ','], '', $amounts);

    return [
        'dates' => $dates,
        'checkNumbers' => $checkNumbers,
        'descriptions' => $descriptions,
        'amounts' => $amounts,
    ];
}

function calculateTotals(array $transactions): array
{
    $totals = ['netTotal' => 0, 'totalIncome' => 0, 'totalExpense' => 0];

    foreach ($transactions as $transaction) {
        $totals['netTotal'] += $transaction['amounts'];

        if ($transaction['amounts'] >= 0) {
            $totals['totalIncome'] += $transaction['amounts'];
        } else {
            $totals['totalExpense'] += $transaction['amounts'];
        }
    }

    return $totals;
}