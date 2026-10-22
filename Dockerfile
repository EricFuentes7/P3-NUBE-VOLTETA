# Partim d'una imatge oficial que ja porta Apache + PHP
FROM php:8.5-apache

# Instal·la el controlador PDO que permet a PHP connectar-se a MySQL
RUN docker-php-ext-install pdo_mysql

# Copiem el codi dins la imatge mantenint la mateixa estructura que en local,
# així les rutes "/public/..." de les vistes continuen funcionant
COPY public/ /var/www/html/public/
COPY src/ /var/www/html/src/

# Seguretat: no es pot accedir a /src des del navegador (hi ha SQL i configuració).
# A més, si algú entra a l'arrel "/", el redirigim a /public/
RUN printf '<Directory /var/www/html/src>\n    Require all denied\n</Directory>\nRedirectMatch ^/$ /public/\n' \
    > /etc/apache2/conf-available/volteta.conf \
 && a2enconf volteta

# Els avatars es desen a public/Images/profiles. Apache s'executa com a usuari www-data,
# per tant aquesta carpeta ha de ser seva, si no, no podrà desar les fotos pujades
RUN mkdir -p /var/www/html/public/Images/profiles \
 && chown www-data:www-data /var/www/html/public/Images/profiles