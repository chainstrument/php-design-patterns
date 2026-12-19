<?php 

namespace App;

use App\ProductServiceInterface;

class RealProductService implements ProductServiceInterface {
    public function getProduct(int $productId): string {
        // Simuler une opération lente (ex: base de données ou API distante)
        echo "Chargement du produit $productId depuis la source réelle...\n";
        sleep(1); // pause d'une seconde pour simuler un appel lent

        return "Détails du produit #$productId";
    }
}
