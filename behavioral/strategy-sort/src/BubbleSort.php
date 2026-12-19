<?php 

namespace App;

use App\SortStrategyInterface;

class BubbleSort implements SortStrategyInterface {
    public function sort(array $data): array {
        $length = count($data);
        for ($i = 0; $i < $length - 1; $i++) {
            for ($j = 0; $j < $length - $i - 1; $j++) {
                if ($data[$j] > $data[$j + 1]) {
                    // Échange des éléments
                    $temp = $data[$j];
                    $data[$j] = $data[$j + 1];
                    $data[$j + 1] = $temp;
                }
            }
        }
        return $data;
    }
}