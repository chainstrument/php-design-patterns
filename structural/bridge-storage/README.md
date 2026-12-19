# Bridge — types de fichiers × stockages

Deux dimensions qui évoluent indépendamment :

- **Abstraction** : le type de fichier (`DocumentFile`, `ImageFile`, `XmlFile`, `XlsFile`), qui hérite de `File`
- **Implémentation** : le stockage (`LocalStorage`, `FTPStorage`), derrière `StorageAPIInterface`

Un `File` reçoit son stockage par composition. Sans le Bridge, il faudrait une classe par combinaison (`LocalImageFile`, `FtpImageFile`…).

`CompressedStorage` enveloppe n'importe quel stockage pour ajouter la compression (`public/use-compressed.php`).

```bash
composer install && php public/index.php
```
