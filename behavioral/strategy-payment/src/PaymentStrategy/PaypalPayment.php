<?php 

namespace App\PaymentStrategy;

use App\PaymentStrategy\PaymentStrategyInterface;

class PaypalPayment implements PaymentStrategyInterface {
    private $paypalEmail;

    public function __construct($paypalEmail) {
        $this->paypalEmail = $paypalEmail;
    }

    public function pay(float $amount) {
        echo "Paiement de $amount EUR effectué via PayPal (Email: $this->paypalEmail).\n";
        // Logique de paiement via PayPal ici...
    }
}
