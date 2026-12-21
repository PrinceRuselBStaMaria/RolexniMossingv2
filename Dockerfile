FROM php:8.2-apache

# SimpleXML/DOM/mbstring are built into the official php image; the app only
# needs mysqli on top of it.
RUN docker-php-ext-install mysqli

COPY . /var/www/html
