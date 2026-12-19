<?php 

namespace App\PaymentStrategy;

interface PaymentStrategyInterface {
    public function pay(float $amount);
}