<?php 

namespace App\PaymentStrategy;

use App\PaymentStrategy\PaymentStrategyInterface;


class CreditCardPayment implements PaymentStrategyInterface {
    private $cardNumber;
    private $expiryDate;
    
    public function __construct($cardNumber, $expiryDate) {
        $this->cardNumber = $cardNumber;
        $this->expiryDate = $expiryDate;
    }

    public function pay(float $amount) {
        echo "Paiement de $amount EUR effectué via carte bancaire.\n";
        // Logique de paiement par carte bancaire ici...
    }
}