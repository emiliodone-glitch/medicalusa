# Benecorp Health — WordPress + tema benecorp-health, listo para Railway.
# Base de datos SQLite (no necesita servicio MySQL aparte).
FROM wordpress:6.7-php8.2-apache

# WP-CLI para instalar y configurar WordPress automáticamente al arrancar
RUN curl -fsSL -o /usr/local/bin/wp https://github.com/wp-cli/wp-cli/releases/download/v2.11.0/wp-cli-2.11.0.phar \
 && chmod +x /usr/local/bin/wp

# Plugin SQLite + drop-in db.php
COPY deploy/sqlite-database-integration /usr/src/wordpress/wp-content/plugins/sqlite-database-integration
RUN sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#/var/www/html/wp-content/plugins/sqlite-database-integration#" \
        -e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
        /usr/src/wordpress/wp-content/plugins/sqlite-database-integration/db.copy \
        > /usr/src/wordpress/wp-content/db.php

# Tema
COPY benecorp-health /usr/src/wordpress/wp-content/themes/benecorp-health

# Que Google no indexe la versión de prueba
RUN a2enmod headers && echo 'Header always set X-Robots-Tag "noindex, nofollow"' > /etc/apache2/conf-enabled/noindex.conf

# Activa la creación de wp-config.php por la imagen oficial
ENV WORDPRESS_DB_NAME=wordpress

COPY deploy/apache2-benecorp /usr/local/bin/apache2-benecorp
COPY deploy/seed.php /usr/local/share/benecorp-seed.php
RUN chmod +x /usr/local/bin/apache2-benecorp

CMD ["apache2-benecorp"]
