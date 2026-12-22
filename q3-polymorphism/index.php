<?php
// Name: ISABELLA NAA DEDEI GODSON-AMAMOO
// Student ID: 22488850
// Question 3: Polymorphism

declare(strict_types=1);

require __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n\n", $totalFees);

foreach (['12345', '2241234567', '02412345ab'] as $badPhone) {
    try {
        new MobileMoney(Network::Telecel, $badPhone);
    } catch (InvalidArgumentException $e) {
        echo "Rejected '$badPhone': {$e->getMessage()}\n";
    }
}//
