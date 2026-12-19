# Bridge — format de log × destination

- **Abstraction** : le format (`HTMLLogger`, `XmlLogger`), qui hérite de `Logger`
- **Implémentation** : la destination (`FileWriter`, `DatabaseWriter` en SQLite, `NullWriter`), derrière `LogWriterInterface`

N'importe quel format s'associe à n'importe quelle destination, sans multiplier les classes.

Les writers sont testés avec PHPUnit (SQLite en mémoire pour `DatabaseWriter`).

```bash
composer install
php public/index.php
vendor/bin/phpunit tests
```
