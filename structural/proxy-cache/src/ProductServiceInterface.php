<?php 

namespace App;

interface ProductServiceInterface {
    public function getProduct(int $productId): string;
}
