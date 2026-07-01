# Usa a imagem oficial do PHP com Apache
FROM php:8.2-apache

# Habilita mod_rewrite do Apache
RUN a2enmod rewrite

# Instala dependências do sistema e extensões do SQLite
RUN apt-get update && apt-get install -y \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Cria diretório para o banco SQLite e ajusta permissões
RUN mkdir -p /var/www/database \
    && chown -R www-data:www-data /var/www/database \
    && chmod 755 /var/www/database

# Copia o código da aplicação
COPY src/ /var/www/html/

# Ajusta permissões do diretório HTML
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Define o diretório de trabalho
WORKDIR /var/www/html

# Expõe a porta 80
EXPOSE 80
