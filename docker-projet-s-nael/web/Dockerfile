FROM php:8.2-apache


WORKDIR /var/www/html


# Copier les sources
COPY . /var/www/html


# Installer PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql


EXPOSE 80