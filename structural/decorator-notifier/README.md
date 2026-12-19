# Decorator — notifications empilables

`BasicNotifier` envoie un message. Les décorateurs l'enveloppent pour ajouter un comportement, sans le modifier ni créer de sous-classes :

- `EncryptDecorator` chiffre le message
- `LoggerDecorator` journalise l'envoi
- `CCDecorator` envoie une copie à un administrateur

Ils s'empilent dans l'ordre voulu, puisque chacun implémente `NotifierInterface`.

```bash
composer install
php public/index.php
vendor/bin/phpunit tests
```
