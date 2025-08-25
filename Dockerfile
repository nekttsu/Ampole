FROM php:8.2-apache

# Instala extensões necessárias do PHP
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Habilita mod_rewrite do Apache (opcional, mas útil para rotas bonitas)
RUN a2enmod rewrite
