# Abstract Factory — moteurs de template

Une `Page` doit pouvoir s'afficher avec deux moteurs de template (façon Blade ou façon Smarty).
Chaque moteur a besoin d'une **famille d'objets cohérents** : un gabarit de titre, un gabarit de page et un moteur de rendu.

`TemplateFactory` crée cette famille. `Page` ne dépend que de l'interface : changer de moteur, c'est changer de fabrique, sans toucher à `Page`.

| Rôle | Classe |
|---|---|
| Abstract Factory | `TemplateFactory` |
| Fabriques concrètes | `BladeTemplateFactory`, `SmartyTemplateFactory` |
| Produits | `TitleTemplate`, `PageTemplate`, `Render` |
| Client | `Page` |

Les moteurs sont simulés (simple remplacement de variables) pour garder l'exemple sans dépendance.

```bash
php index.php
```
