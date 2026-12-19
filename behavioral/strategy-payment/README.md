# Strategy payment

## Explication du code :

## L'interface PaymentStrategy :

Elle définit la méthode pay(), que toutes les stratégies de paiement doivent implémenter. Cela permet au contexte (PaymentProcessor) d'interagir avec n'importe quelle stratégie sans connaître les détails de l'implémentation.

## Les stratégies concrètes :

##  CreditCardPayment : 
Implemente le paiement par carte bancaire. La logique interne pourrait inclure des appels à une API bancaire ou un service de traitement des cartes.

## PaypalPayment : 
Représente le paiement via PayPal. Il prend un email PayPal comme paramètre.

## CryptoPayment : 
Représente le paiement en crypto-monnaie, en utilisant une adresse de portefeuille.

## Le PaymentProcessor (le contexte) :

C’est la classe qui gère le paiement. Elle accepte une stratégie de paiement lors de l'initialisation et permet de changer de stratégie à tout moment avec setPaymentStrategy().

executePayment() exécute le paiement en délégant la tâche à la stratégie de paiement actuelle.