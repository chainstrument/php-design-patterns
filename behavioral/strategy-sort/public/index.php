<?php 

ini_set('display_errors', "on");

include_once __DIR__ . '/../vendor/autoload.php';

use App\SortedList;
use App\InsertionSort;
use App\BubbleSort;

$data = [5, 3, 8, 1, 2];

echo "Données avant le tri: ";

print_r($data);

$context = new SortedList(new InsertionSort());

echo "Tri avec Insertion Sort";
print_r($context->sortList($data));

$context->setStrategy(new BubbleSort());

echo "Tri avec Bubble Sort";
print_r($context->sortList($data));

