# Facade — point d'entrée unique pour les notifications

`NotificationFacade` expose une seule méthode, `sendNotification($channel, $recipient, $message)`, et cache les trois services (`EmailNotifier`, `SmsNotifier`, `PushNotifier`) et leurs API différentes.

Limite volontaire : la façade choisit le canal avec une condition. La version [`combined/facade-strategy-notifier`](../../combined/facade-strategy-notifier) remplace cette condition par le pattern Strategy.

```bash
composer install && php public/index.php
```
