<?php 

namespace App;

use App\ProductServiceInterface;

class ProductServiceCacheProxy implements ProductServiceInterface {
    private RealProductService $realService;
    private array $cache = [];

    public function __construct() {
        $this->realService = new RealProductService();
    }

    public function getProduct(int $productId): string {
        if (isset($this->cache[$productId])) {
            echo "✔ Produit $productId chargé depuis le cache\n";
            return $this->cache[$productId];
        }

        $result = $this->realService->getProduct($productId);
        $this->cache[$productId] = $result;

        return $result;
    }
}
