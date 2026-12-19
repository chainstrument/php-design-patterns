
# Le Bridge va te permettre de séparer le code de l'entité (abstraction) de la source de commandes (implémentation).

🧱 Structure du Bridge
Abstraction : GameCharacter

A des méthodes comme move(), attack(), etc.

Délègue les commandes à un InputDevice

Implémentation : InputDevice (interface)

Fournit des commandes utilisateur : direction, action, etc.

🧱 Code PHP (simplifié, sans moteur graphique)