<?php 

namespace App;

class SortedList {
    private $strategy;

    // Le constructeur prend un objet de stratégie
    public function __construct(SortStrategyInterface $strategy) {
        $this->strategy = $strategy;
    }

    // Permet de changer la stratégie à tout moment
    public function setStrategy(SortStrategyInterface $strategy) {
        $this->strategy = $strategy;
    }

    // Exécute la stratégie de tri
    public function sortList(array $data): array {
        return $this->strategy->sort($data);
    }
}
