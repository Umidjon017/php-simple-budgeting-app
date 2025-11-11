<!DOCTYPE html>
<html>
    <head>
        <title>Transactions</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            table tr th, table tr td {
                padding: 5px;
                border: 1px #eee solid;
            }

            tfoot tr th, tfoot tr td {
                font-size: 20px;
            }

            tfoot tr th {
                text-align: right;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>N</th>
                    <th>Date</th>
                    <th>Check #</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($transactions)): ?>
                <?php $index=0; foreach ($transactions as $transaction): ?>
                    <tr>
                        <td><?= ++$index ?></td>
                        <td><?= $transaction['dates'] ?></td>
                        <td><?= $transaction['checkNumbers'] ?></td>
                        <td><?= $transaction['descriptions'] ?></td>
                        <td>
                            <?php if ($transaction['amounts'] > 0): ?>
                                <span style="color: green">
                                    <?= formatDollarAmount($transaction['amounts']) ?>
                                </span>
                            <?php else: ?>
                                <span style="color: red">
                                    <?= formatDollarAmount($transaction['amounts']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4">Total Income:</th>
                    <td><?= formatDollarAmount($totals['totalIncome']) ?? 0?></td>
                </tr>
                <tr>
                    <th colspan="4">Total Expense:</th>
                    <td><?= formatDollarAmount($totals['totalExpense']) ?? 0 ?></td>
                </tr>
                <tr>
                    <th colspan="4">Net Total:</th>
                    <td><?= formatDollarAmount($totals['netTotal']) ?? 0 ?></td>
                </tr>
            </tfoot>
        </table>
    </body>
</html>