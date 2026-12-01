FROM php:8.2-apache

COPY index.html register.php styles.css /var/www/html/

EXPOSE 80