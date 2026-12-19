# facade-strategy-php-notifier
 
La façade va fournir une interface simple et unifiée pour envoyer une notification.

Le pattern Strategy va permettre de changer dynamiquement la méthode d’envoi (email, sms, push) sans utiliser de switch ou de conditions dans la façade.

Cela rend le code plus ouvert à l’extension, car on peut ajouter de nouvelles stratégies facilement.


# Ce que ça apporte :

Plus besoin de switch dans la façade.

Facilité d’ajouter une nouvelle stratégie sans toucher à la façade.

La façade reste une interface simple pour l’utilisateur.

Possibilité de changer la stratégie à la volée.