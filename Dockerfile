FROM php:8.3-apache

# PHP extension for MySQL (Railway)
RUN docker-php-ext-install -j"$(nproc)" pdo pdo_mysql

# Apache: enable .htaccess and listen on Render's $PORT
RUN a2enmod rewrite headers \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
    && sed -ri 's!Listen 80!Listen ${PORT}!g' /etc/apache2/ports.conf \
    && sed -ri 's!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!g' /etc/apache2/sites-available/000-default.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Render terminates HTTPS at its proxy
RUN echo 'SetEnvIf X-Forwarded-Proto "https" HTTPS=on' > /etc/apache2/conf-available/forwarded-https.conf \
    && a2enconf forwarded-https

ENV PORT=10000

WORKDIR /var/www/html
COPY . /var/www/html/

# Startup script: builds app/config.php from environment variables
RUN mv /var/www/html/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh \
    && sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

EXPOSE 10000
CMD ["docker-entrypoint.sh"]
