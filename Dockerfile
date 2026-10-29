# Partim d'una imatge oficial que ja porta Apache + PHP
FROM php:8.5-apache

# Instal·la el controlador PDO que permet a PHP connectar-se a MySQL
RUN docker-php-ext-install pdo_mysql

# Copiem el codi dins la imatge mantenint la mateixa estructura que en local,
# així les rutes "/..." de les vistes continuen funcionant
COPY public/ /var/www/html/
COPY src/ /var/www/html/

# Els avatars es desen a public/Images/profiles. Apache s'executa com a usuari www-data,
# per tant aquesta carpeta ha de ser seva, si no, no podrà desar les fotos pujades
RUN mkdir -p /var/www/html/Images/profiles \
 && chown www-data:www-data /var/www/html/Images/profiles