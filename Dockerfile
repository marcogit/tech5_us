FROM wordpress:php8.2-apache

# Enable Apache mod_rewrite & headers for WordPress permalinks and staging headers
RUN a2enmod rewrite headers

# Copy project WordPress codebase (filtered via .dockerignore)
COPY --chown=www-data:www-data . /var/www/html/

# Copy Railway dynamic-port entrypoint
COPY docker/railway-entrypoint.sh /usr/local/bin/railway-entrypoint.sh
RUN chmod +x /usr/local/bin/railway-entrypoint.sh

# Ensure uploads directory exists and is writable
RUN mkdir -p /var/www/html/wp-content/uploads \
    && chown -R www-data:www-data /var/www/html/wp-content/uploads

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/railway-entrypoint.sh"]
