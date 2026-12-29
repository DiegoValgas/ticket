FROM ubuntu:26.04

ENV DEBIAN_FRONTEND=noninteractive

# Essential packages setup
RUN apt-get update && apt-get install -y \
    curl \
    git \
    unzip \
    nginx \
    php \
    php-cli \
    php-fpm \
    php-bcmath \
    php-curl \
    php-mbstring \
    php-xml \
    php-zip \
    php-mysql \
    php-pgsql \
    php-sqlite3 \
    php-gd \
    php-imagick \
    php-redis \
    php-intl \
    && rm -rf /var/lib/apt/lists/*

# Node setup
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/* \
    && npm install -g npm@12.2.3 \
    && apt-get clean

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Setup workdir
WORKDIR /var/www/html

# Copy data to workdir
COPY ./app .

# Setup storage path permissions
RUN chown -R www-data:www-data /var/www/html/storage \
    /var/www/html/bootstrap/cache

# Setup PHP server
RUN sed -i 's|^listen = .*|listen = 9000|' /etc/php/*/fpm/pool.d/www.conf && \
    sed -i 's|;listen.allowed_clients = 127.0.0.1|listen.allowed_clients = 127.0.0.1|' /etc/php/*/fpm/pool.d/www.conf

# Configure ports
EXPOSE 80
EXPOSE 8081
EXPOSE 5173

CMD ["sh", "-c", "php-fpm8.5 -F & nginx -g 'daemon off;'"]
