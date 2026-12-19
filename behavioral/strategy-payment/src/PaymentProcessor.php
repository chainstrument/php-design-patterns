<?php 

namespace App;


use App\PaymentStrategy\PaymentStrategyInterface;

// 5. Le contexte qui utilise la stratégie de paiement
class PaymentProcessor {
    private $paymentStrategy;

    // Le constructeur prend un objet de stratégie de paiement
    public function __construct(PaymentStrategyInterface $paymentStrategy) {
        $this->paymentStrategy = $paymentStrategy;
    }

    // Permet de changer la stratégie de paiement à tout moment
    public function setPaymentStrategy(PaymentStrategyInterface $paymentStrategy) {
        $this->paymentStrategy = $paymentStrategy;
    }

    // Effectue le paiement en utilisant la stratégie choisie
    public function executePayment(float $amount) {
        $this->paymentStrategy->pay($amount);
    }
}
