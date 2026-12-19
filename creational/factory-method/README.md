# Factory Method — création de formes

`ShapeFactory` centralise la création des formes (`Rectangle`, `Circle`).
Le client demande une forme par son nom et ne manipule que `ShapeInterface` : ajouter une forme ne change que la fabrique.

Une forme inconnue lève une `InvalidArgumentException` au lieu d'instancier une classe arbitraire.

```bash
php index.php
```
