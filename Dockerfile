FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev && docker-php-ext-install intl && rm -rf /var/lib/apt/lists/* \
 && a2enmod rewrite \
 && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html/public>\n  AllowOverride All\n  Require all granted\n</Directory>\n# Railway terminates HTTPS in front of the container\nSetEnvIf X-Forwarded-Proto https HTTPS=on\nServerName localhost\n' > /etc/apache2/conf-available/app.conf \
 && a2enconf app
COPY . /var/www/html
COPY docker-start.sh /usr/local/bin/docker-start
CMD ["sh", "/usr/local/bin/docker-start"]
