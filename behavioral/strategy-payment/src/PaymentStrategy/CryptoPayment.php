<?php 

namespace App\PaymentStrategy;

use App\PaymentStrategy\PaymentStrategyInterface;

class CryptoPayment implements PaymentStrategyInterface {
    private $walletAddress;

    public function __construct($walletAddress) {
        $this->walletAddress = $walletAddress;
    }

    public function pay(float $amount) {
        echo "Paiement de $amount EUR effectué en crypto-monnaie à l'adresse: $this->walletAddress.\n";
        // Logique de paiement en crypto-monnaie ici...
    }
}
