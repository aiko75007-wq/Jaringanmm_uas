FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
COPY . /var/www/html/
RUN mkdir -p /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads \
    && chown -R www-data:www-data /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads \
    && chmod -R 777 /var/www/html/Tugas1/uploads /var/www/html/Tugas11/uploads
