# Book Management System — PHP 8.2 with Apache
FROM php:8.2-apache

# Install required MySQL database extensions and enable Apache mod_rewrite
RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite

WORKDIR /var/www/html
