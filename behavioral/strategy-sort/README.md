# Explication du code :

## SortStrategy : 
    C'est une interface qui définit une méthode sort(), qui sera implémentée par chaque algorithme de tri.

## InsertionSort et BubbleSort : 
    Ce sont des stratégies concrètes, chacune implémente l'algorithme de tri de manière différente.

## SortedList : 
    C'est le "contexte", la classe qui utilise une stratégie pour effectuer le tri. Elle peut changer la stratégie dynamique à tout moment avec setStrategy().

## Utilisation : 
    On crée un objet SortedList en utilisant une stratégie (ici InsertionSort). Ensuite, on change la stratégie pour BubbleSort sans modifier la classe SortedList.

## Résultat :

Données avant le tri : Array ( [0] => 5 [1] => 3 [2] => 8 [3] => 1 [4] => 2 )
Tri avec Insertion Sort : Array ( [0] => 1 [1] => 2 [2] => 3 [3] => 5 [4] => 8 )
Tri avec Bubble Sort : Array ( [0] => 1 [1] => 2 [2] => 3 [3] => 5 [4] => 8 )
