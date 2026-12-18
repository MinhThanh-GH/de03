FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && php -r 'exit(extension_loaded("pdo_sqlite") ? 0 : 1);'
ENV DB_DRIVER=sqlite
COPY database/bookstore.sql /var/www/database/bookstore.sql
COPY bookstore/ /var/www/html/
EXPOSE 80
