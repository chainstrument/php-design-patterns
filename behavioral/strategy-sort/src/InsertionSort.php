<?php 

namespace App;

use App\SortStrategyInterface;

class InsertionSort implements SortStrategyInterface {
    public function sort(array $data): array {
        $length = count($data);
        for ($i = 1; $i < $length; $i++) {
            $key = $data[$i];
            $j = $i - 1;
            while ($j >= 0 && $data[$j] > $key) {
                $data[$j + 1] = $data[$j];
                $j--;
            }
            $data[$j + 1] = $key;
        }
        return $data;
    }
}