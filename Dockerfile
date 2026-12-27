# Use the official PHP + Apache image
FROM php:8.2-apache

# Set working directory
WORKDIR /var/www/html

# Copy all project files to the container
COPY . .

# Enable Apache modules: rewrite (clean URLs, HTTPS redirect) and headers
# (security headers in .htaccess are ignored without it)
RUN a2enmod rewrite headers

# Don't reveal the Apache or PHP version in response headers, and turn off TRACE
RUN sed -i 's/^ServerTokens .*/ServerTokens Prod/; s/^ServerSignature .*/ServerSignature Off/; s/^TraceEnable .*/TraceEnable Off/' /etc/apache2/conf-available/security.conf \
    && printf 'expose_php = Off\n' > /usr/local/etc/php/conf.d/hide-version.ini

# Configure Apache to listen on the port Render provides
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Set permissions for the web directory
RUN chown -R www-data:www-data /var/www/html

# The port is provided by Render at runtime
EXPOSE ${PORT}

# Start Apache in the foreground
CMD ["apache2-foreground"]
