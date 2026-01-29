FROM mcr.microsoft.com/devcontainers/php:8.2
 
# Instalar extensões PHP necessárias para Laravel
RUN apt-get update && export DEBIAN_FRONTEND=noninteractive \
    && apt-get install -y \
        zip unzip git curl libpng-dev libonig-dev libxml2-dev sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd
 
# Instalar Composer globalmente
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
 
# Definir usuário padrão
USER vscode