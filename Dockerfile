FROM wordpress:php8.2-apache

# Enable Apache mod_rewrite & headers and ensure only mpm_prefork is loaded (fixes Railway overlayfs AH00534)
RUN a2dismod mpm_event mpm_worker || true \
    && a2enmod mpm_prefork rewrite headers

# Copy project WordPress codebase (filtered via .dockerignore)
COPY --chown=www-data:www-data . /var/www/html/

# Copy Railway dynamic-port entrypoint
COPY docker/railway-entrypoint.sh /usr/local/bin/railway-entrypoint.sh
RUN chmod +x /usr/local/bin/railway-entrypoint.sh

# Preserve repository uploads outside the mounted Railway volume so entrypoint can sync them
RUN mkdir -p /var/www/html/wp-content/uploads /usr/src/tech5-uploads \
    && cp -a /var/www/html/wp-content/uploads/. /usr/src/tech5-uploads/ || true \
    && chown -R www-data:www-data /var/www/html/wp-content/uploads

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/railway-entrypoint.sh"]
