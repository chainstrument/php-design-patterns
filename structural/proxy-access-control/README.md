 

# 📄 Proxy Pattern en PHP – Contrôle d'accès à un service

## 🧠 Qu'est-ce que le Proxy Pattern ?

Le **Proxy Pattern** est un patron de conception structurel qui permet de **remplacer un objet par un autre objet intermédiaire (le "proxy")**.

Le proxy :

* **Agit comme une interface** vers l’objet réel.
* **Contrôle, filtre ou améliore** les appels à cet objet.
* Peut servir à des **rôles variés** : sécurité, cache, journalisation, lazy loading, etc.

---

## 🧾 Contexte de l’exemple

Dans cet exemple, nous avons un système de consultation de documents.
Tous les documents sont accessibles via un **service principal** (`RealDocumentService`).

Cependant, on veut **restreindre l'accès** à ces documents :

* Seuls les utilisateurs avec le rôle `admin` peuvent les consulter.
* Les autres (ex. `guest`, `user`, etc.) reçoivent un message d'accès refusé.

C’est exactement le rôle du **proxy** ici.

---

## 📦 Structure du code

```
├── DocumentServiceInterface.php   # Interface commune
├── RealDocumentService.php       # Le service "réel"
├── DocumentServiceProxy.php      # Le proxy qui filtre l'accès
└── index.php                     # Exemple d'utilisation
```

---

## 🔍 Détail des classes

### ✅ `DocumentServiceInterface`

Interface commune implémentée par le proxy et le service réel, ce qui permet d'utiliser l’un ou l’autre de manière interchangeable.

```php
interface DocumentServiceInterface {
    public function viewDocument(string $userRole, int $docId): string;
}
```

---

### ✅ `RealDocumentService`

Ce service contient la **logique métier réelle**, comme accéder à une base de données ou un fichier.

```php
class RealDocumentService implements DocumentServiceInterface {
    public function viewDocument(string $userRole, int $docId): string {
        return "Contenu du document #$docId";
    }
}
```

---

### ✅ `DocumentServiceProxy`

Le **proxy** qui agit comme un garde :

* Il vérifie si l’utilisateur a les permissions.
* S’il est autorisé (`admin`), il transmet la requête au service réel.
* Sinon, il bloque l’accès.

```php
class DocumentServiceProxy implements DocumentServiceInterface {
    private RealDocumentService $realService;

    public function __construct() {
        $this->realService = new RealDocumentService();
    }

    public function viewDocument(string $userRole, int $docId): string {
        if ($userRole !== 'admin') {
            return "⛔ Accès refusé au document #$docId pour le rôle '$userRole'";
        }

        return $this->realService->viewDocument($userRole, $docId);
    }
}
```

---

## 🚀 Exemple d'utilisation (`index.php`)

```php
$service = new DocumentServiceProxy();

echo $service->viewDocument('guest', 42);
// Output : ⛔ Accès refusé au document #42 pour le rôle 'guest'

echo $service->viewDocument('admin', 42);
// Output : Contenu du document #42
```

---

## ✅ Avantages du Proxy Pattern

* **Sécurité** : Contrôle les droits d’accès.
* **Modularité** : Ne modifie pas le code du service réel.
* **Réutilisable** : On peut facilement ajouter d'autres types de proxy (logger, cache...).

---

## 📌 Cas d'utilisation typiques du Proxy

| Type de proxy           | Utilité                                              |
| ----------------------- | ---------------------------------------------------- |
| Proxy de sécurité       | Contrôle d’accès basé sur les rôles                  |
| Proxy de cache          | Mémorise les réponses coûteuses                      |
| Proxy distant           | Gère la communication avec un service distant        |
| Proxy de journalisation | Loggue les actions utilisateur ou système            |
| Proxy Lazy (paresseux)  | Ne charge un objet que quand on en a vraiment besoin |

---

## 🧪 Pour aller plus loin

Tu peux modifier le proxy pour :

* Logguer les accès refusés dans un fichier.
* Ajouter un système de cache pour certains documents.
* Simuler un accès distant avec un délai artificiel.

---
 