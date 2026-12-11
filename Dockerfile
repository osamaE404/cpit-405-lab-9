FROM php:8.4-cli
WORKDIR /var/www/html
CMD ["php", "-S", "0.0.0.0:8000", "-t", "/var/www/html"]
