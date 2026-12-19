

# 📦 Proxy Pattern en PHP — Proxy de Cache

## 🧠 Qu’est-ce que le Proxy Pattern ?

Le **Proxy Pattern** est un patron de conception qui place un objet intermédiaire (le proxy) entre le client et un service réel.
Ce proxy peut **contrôler l’accès, améliorer les performances, ou ajouter des fonctionnalités** sans modifier le service réel.

---

## 🎯 Objectif de cet exemple

Nous simulons un service qui fournit des informations sur un produit via son ID.
Ce service est **lent** (simulé par un `sleep` d’1 seconde) pour refléter un appel coûteux (base de données, API externe, etc.).

Le **proxy de cache** intercepte les appels, garde en mémoire les résultats, et **retourne immédiatement les données mises en cache** quand elles sont disponibles, évitant ainsi la lenteur.

---

## 📂 Structure du projet

```
├── ProductServiceInterface.php     # Interface commune
├── RealProductService.php          # Service réel (opération lente)
├── ProductServiceCacheProxy.php    # Proxy avec système de cache
└── index.php                      # Script de démonstration
```

---

## 📋 Description des classes

### ✅ `ProductServiceInterface`

Interface commune pour garantir que le service réel et le proxy ont la même signature.

```php
interface ProductServiceInterface {
    public function getProduct(int $productId): string;
}
```

---

### ✅ `RealProductService`

Le service qui simule une opération coûteuse.

```php
class RealProductService implements ProductServiceInterface {
    public function getProduct(int $productId): string {
        // Simule une lenteur (ex: appel API ou base de données)
        sleep(1);
        return "Détails du produit #$productId";
    }
}
```

---

### ✅ `ProductServiceCacheProxy`

Proxy qui gère un cache simple en mémoire.

* Retourne la donnée du cache si elle existe.
* Sinon, appelle le service réel, stocke le résultat, et le retourne.

```php
class ProductServiceCacheProxy implements ProductServiceInterface {
    private RealProductService $realService;
    private array $cache = [];

    public function __construct() {
        $this->realService = new RealProductService();
    }

    public function getProduct(int $productId): string {
        if (isset($this->cache[$productId])) {
            return $this->cache[$productId];
        }

        $result = $this->realService->getProduct($productId);
        $this->cache[$productId] = $result;

        return $result;
    }
}
```

---

## 🚀 Utilisation (`index.php`)

```php
$service = new ProductServiceCacheProxy();

echo $service->getProduct(1) . "\n"; // Chargement réel (lent)
echo $service->getProduct(2) . "\n"; // Chargement réel (lent)
echo $service->getProduct(1) . "\n"; // Chargé depuis cache (rapide)
echo $service->getProduct(2) . "\n"; // Chargé depuis cache (rapide)
```

---

## ✅ Avantages du Proxy de cache

* Réduit les appels coûteux répétitifs.
* Transparence pour le client : la même interface.
* Facile à étendre avec expiration, cache distribué, etc.

---

## 💡 Notes

* Ici le cache est en mémoire uniquement (durée de vie du script).
* En production, utilise des solutions comme Redis ou Memcached.
* Peut être combiné avec d’autres proxies (log, sécurité…).

---
 