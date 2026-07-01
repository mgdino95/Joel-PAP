FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive

# Install Apache2, PHP 8.2 (Debian bookworm ships 8.2), and required extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
        apache2 \
        libapache2-mod-php \
        php \
        php-mysql \
        php-pdo \
        php-cli \
        ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Ensure only mpm_prefork is active (libapache2-mod-php requires it)
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true \
    && a2enmod mpm_prefork php8.2 rewrite

# Enable mod_rewrite and set AllowOverride All for the document root
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Copy application source
COPY . /var/www/html/

# Remove default Apache index page and fix permissions
RUN rm -f /var/www/html/index.html \
    && chown -R www-data:www-data /var/www/html

# Install entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

CMD ["/usr/local/bin/docker-entrypoint.sh"]