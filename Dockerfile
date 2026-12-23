# Step 9: faire déménager mon application PHP dans un conteneur Docker pour que tout le Pokédex démarre en une seule commande 

# Level: ★ easy. Instructions: step 9 page, section given in each TODO.
# part de l'image officielle PHP 8.3 avec Apache déjà installé. 
FROM php:8.3-apache
# ajoute l'extension PDO pour parler à MariaDB. 
RUN docker-php-ext-install pdo_mysql
# copie le code dans le dossier servi par Apache (sans config.php, exclu par .dockerignore).
COPY . /var/www/html/
# place le fichier de config qui lit les variables d'environnement (DB_HOST, DB_PASSWORD, etc.)
COPY config.docker.php /var/www/html/config.php

# TODO ★ « La recette » : start FROM the official PHP image that already contains Apache (php:8.3-apache).

# TODO ★ « La recette » : install the PDO extension for MySQL and MariaDB (docker-php-ext-install pdo_mysql).

# TODO ★ « La recette » : COPY the files of the project into the folder served by Apache (/var/www/html/).

# TODO ★ « Les réglages » : COPY config.docker.php as config.php in that folder.
