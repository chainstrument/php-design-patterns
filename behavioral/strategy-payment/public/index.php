<?php 

ini_set('display_errors', true);

include __DIR__ . '/../vendor/autoload.php'; 

use App\PaymentStrategy\CreditCardPayment;
use App\PaymentStrategy\PaypalPayment;
use App\PaymentStrategy\CryptoPayment;
use App\PaymentProcessor;

echo "### Exemple 1 : Paiement avec carte bancaire ###\n";
$creditCardPayment = new CreditCardPayment('1234-5678-9876-5432', '12/25');
$paymentProcessor = new PaymentProcessor($creditCardPayment);
$paymentProcessor->executePayment(100.00); // Paiement de 100 EUR

echo "\n### Exemple 2 : Paiement avec PayPal ###\n";
$paypalPayment = new PaypalPayment('user@example.com');
$paymentProcessor->setPaymentStrategy($paypalPayment);
$paymentProcessor->executePayment(50.00); // Paiement de 50 EUR

echo "\n### Exemple 3 : Paiement avec crypto-monnaie ###\n";
$cryptoPayment = new CryptoPayment('0xA4B5C6D7E8F9A0B1C2D3E4F5A6B7C8D9E0F1A2B3');
$paymentProcessor->setPaymentStrategy($cryptoPayment);
$paymentProcessor->executePayment(200.00); // Paiement de 200 EUR