# Notes — Pokédex (3 jours)

## Ma façon de travailler et de réfléchir
Docker, PHP et la configuration par variables d'environnement étaient nouveaux pour moi, ce qui m'a demandé plus de temps que prévu. J'ai eu du mal avec la documentation et je n'ai pas toujours détaillé mes choix sur le moment car j'étais un peu perdue ; j'ai essayé de regarder des vidéos et de m'aider un peu de l'IA pour comprendre la logique avant d'agir.

Quand je bloquais, mon réflexe a été de séparer le problème : vérifier si le souci venait de la syntaxe/indentation (YAML, Dockerfile), de la sauvegarde des fichiers, ou du réseau entre les conteneurs. 
## Jour 1 (day-1 — JavaScript, étapes 1 à 3)
- Normalement tout est fait, mais je n'ai pas pris de notes car c'était en cours et j'ai oublié de les ajouter après.
- Avec du recul, j'aurais dû écrire un petit commentaire sur les points clés (état de l'interface) au fur et à mesure plutôt que de compter sur ma mémoire.

## Jour 2 (day-2 — PHP, étapes 4 à 7)
- Découverte de PDO et de la connexion à la base.
- Ce qui m'a demandé de la réflexion : comprendre la différence entre les réglages locaux (MAMP/XAMPP) et une configuration portable, sans mélanger les secrets dans le dépôt.

## Jour 3 (day-3 — Docker, étapes 8 et 9)
- Étape 8 (MariaDB en conteneur) : j'ai compris l'intérêt d'un volume nommé pour garder les données même si on supprime le conteneur, et du montage d'initialisation (./database) pour importer pokedex.sql au premier démarrage. J'ai eu des erreurs de copier-coller / indentation YAML au début, ce qui m'a aidée à lire plus attentivement les messages d'erreur de Compose.

- Étape 9 (PHP + Apache en conteneur) : j'ai compris pourquoi Dockerfile part de php:8.3-apache, installe pdo_mysql et copie config.docker.php en config.php (via .dockerignore pour éviter config.php). Pour la connexion, j'ai retenu l'idée de la colocation : 127.0.0.1 renvoie au conteneur lui-même, alors que db désigne le service MariaDB sur le réseau Compose.

- Étape 10 (bonus Docker Hub) : non réalisée par manque de temps (pas de publication d'image ni de image: dans compose.yaml). Si je devais la faire, je réfléchirais d'abord à la plateforme (linux/amd64 pour les serveurs) et à ce qui est vraiment nécessaire dans l'image avant de pousser.

## Ce que j'ajouterais pour la relecture
- **Ce qui reste à vérifier** : je n'ai pas eu le temps de tout retester après mes derniers ajustements, donc certains points peuvent encore être incomplets.
- **Ce que je ferais autrement** : prendre des notes courtes au fil de l'eau sur chaque branche (`day-1`, `day-2`, `day-3`) et vérifier mes commits/push avant la fin de séance.
- **Sécurité / fiabilité** : garder config.php hors du dépôt (mots de passe/réglages locaux) et ne pas mettre de nom d'image Docker Hub non publiée dans compose.yaml pour éviter de casser le démarrage.

## Merci 
Merci beaucoup pour votre relecture et le temps passé sur mon dépôt — vos explications sur Docker et PHP m'ont vraiment aidée à mieux comprendre la logique d'ensemble, même si j'ai eu du mal par moments (c'était ma première fois avec ces outils). C'était une semaine très riche .