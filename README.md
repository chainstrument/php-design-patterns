# PHP Design Patterns

[![CI](https://github.com/chainstrument/php-design-patterns/actions/workflows/ci.yml/badge.svg)](https://github.com/chainstrument/php-design-patterns/actions/workflows/ci.yml)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)

Des exemples courts et exécutables des patrons de conception du GoF en PHP moderne.
Chaque exemple part d'un cas concret (paiement, notifications, logs, système de fichiers…), est autonome et se lance en une commande.

> Pour la théorie, les comparaisons et des exercices interactifs, voir **[Patternal](https://patternal-web.vercel.app/)**, la plateforme que j'ai construite autour de ces patterns.

## Sommaire

### Création
| Pattern | Exemple | Cas concret |
|---|---|---|
| Abstract Factory | [`creational/abstract-factory`](creational/abstract-factory) | Rendre une page avec deux moteurs de template |
| Factory Method | [`creational/factory-method`](creational/factory-method) | Créer des formes par leur nom |

### Structure
| Pattern | Exemple | Cas concret |
|---|---|---|
| Bridge | [`structural/bridge-storage`](structural/bridge-storage) | Types de fichiers × stockages (local, FTP, compressé) |
| Bridge | [`structural/bridge-logger`](structural/bridge-logger) | Formats de log × destinations (fichier, SQLite), testé |
| Bridge | [`structural/bridge-game`](structural/bridge-game) | Personnages × périphériques d'entrée |
| Composite | [`structural/composite-filesystem`](structural/composite-filesystem) | Arborescence de dossiers et fichiers |
| Decorator | [`structural/decorator-notifier`](structural/decorator-notifier) | Chiffrement, log et copie empilables, testé |
| Facade | [`structural/facade-notifier`](structural/facade-notifier) | Point d'entrée unique pour email, SMS et push |
| Proxy | [`structural/proxy-cache`](structural/proxy-cache) | Cache devant un service lent |
| Proxy | [`structural/proxy-access-control`](structural/proxy-access-control) | Contrôle d'accès par rôle |

### Comportement
| Pattern | Exemple | Cas concret |
|---|---|---|
| Strategy | [`behavioral/strategy-payment`](behavioral/strategy-payment) | Carte, PayPal, crypto interchangeables |
| Strategy | [`behavioral/strategy-sort`](behavioral/strategy-sort) | Algorithmes de tri interchangeables |

### Combinaison
| Patterns | Exemple | Cas concret |
|---|---|---|
| Facade + Strategy | [`combined/facade-strategy-notifier`](combined/facade-strategy-notifier) | La façade de notification, sans `switch` |

## Lancer un exemple

Prérequis : PHP 8.1+ et Composer.

```bash
cd structural/decorator-notifier
composer install
php public/index.php
vendor/bin/phpunit tests   # si l'exemple a des tests
```

Les deux exemples de `creational/` n'ont pas de dépendance : `php index.php` suffit.

La CI lance chaque exemple et ses tests à chaque push.
