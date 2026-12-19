# Composite 

Avantages du pattern Composite

Uniformité : Le client utilise les objets de manière uniforme, sans se soucier s’il s’agit d’un objet simple ou composé.

Flexibilité : On peut facilement ajouter de nouveaux types de composants sans modifier le code existant.

Facilité à manipuler des structures complexes : Parfait pour représenter des arbres (DOM, système de fichiers, menus, etc.).

❗ Inconvénients

Peut rendre le design plus complexe si la distinction entre feuille et composite est trop floue.

Les opérations spécifiques aux feuilles ou composites peuvent nécessiter des vérifications ou violer le principe de substitution de Liskov si mal implémentées.

🧠 En résumé :
Concept	Exemple système de fichiers
Component	FileSystemItem
Leaf	File
Composite	Directory
Client	Le code qui appelle display()