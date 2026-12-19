<?php 

namespace App;

interface SortStrategyInterface {
    public function sort(array $data): array;
}