# 1. Image de base officielle contenant PHP et le serveur web Apache
FROM php:8.2-apache

# 2. Définir le dossier de travail dans le conteneur
WORKDIR /var/www/html

# 3. Copier tous les fichiers du projet dans le serveur Apache du conteneur
COPY . /var/www/html/

# 4. Donner les droits d'écriture au dossier des données JSON (pour les commandes)
RUN chown -R www-data:www-data /var/www/html

# 5. Indiquer le port d'écoute du serveur web
EXPOSE 80