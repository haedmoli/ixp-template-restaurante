FROM php:8.3-apache

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libxml2-dev \
    libzip-dev \
    libonig-dev \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Configurar extensiones de imagen
RUN docker-php-ext-configure gd --with-jpeg --with-webp

# Instalar extensiones PHP requeridas por Drupal
RUN docker-php-ext-install \
    gd \
    pdo \
    pdo_mysql \
    opcache \
    zip \
    mbstring \
    xml \
    bcmath \
    exif

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Configurar DocumentRoot hacia /var/www/html/web (donde vive Drupal)
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/web|g' \
    /etc/apache2/sites-available/000-default.conf

# Permitir .htaccess
RUN printf '<Directory /var/www/html/web>\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' \
    >> /etc/apache2/apache2.conf

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configurar opcache para Drupal
RUN echo "opcache.enable=1\nopcache.memory_consumption=256\nopcache.interned_strings_buffer=8\nopcache.max_accelerated_files=4000\nopcache.revalidate_freq=60\nopcache.fast_shutdown=1" \
    > /usr/local/etc/php/conf.d/opcache-recommended.ini

WORKDIR /var/www/html
