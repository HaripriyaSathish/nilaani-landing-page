# Nilaani Engineers: one Render web service = React website + PHP API/admin (Apache).
# On Render the database is Neon (DATABASE_URL); images are served from Neon too.

# ---------- 1. Build the React website ----------
FROM node:20-alpine AS web
WORKDIR /app
COPY frontend/package.json frontend/package-lock.json* ./
RUN npm install --no-audit --no-fund
COPY frontend/ ./
RUN npm run build

# ---------- 2. PHP 8.2 + Apache ----------
FROM php:8.2-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_pgsql \
 && rm -rf /var/lib/apt/lists/* \
 && a2enmod rewrite headers expires deflate setenvif \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf "upload_max_filesize=8M\npost_max_size=40M\nmax_file_uploads=30\nexpose_php=Off\ndate.timezone=Asia/Kolkata\n" > "$PHP_INI_DIR/conf.d/nepl.ini" \
 # allow the project's .htaccess files
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 # Render routes traffic to $PORT (default 10000)
 && sed -ri 's!Listen 80!Listen ${PORT}!' /etc/apache2/ports.conf \
 && sed -ri 's!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!' /etc/apache2/sites-available/000-default.conf \
 # Render terminates HTTPS in front of Apache: tell PHP the request was secure
 && printf 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on\nServerName localhost\n' > /etc/apache2/conf-enabled/render.conf

ENV PORT=10000
WORKDIR /var/www/html

# Website build (index.html, assets, robots.txt, sitemap.xml, .htaccess)
COPY --from=web /app/dist/ ./
# PHP backend (images are NOT copied: they live in Neon)
COPY backend/index.php ./index.php
COPY backend/api ./api
COPY backend/admin ./admin
COPY backend/includes ./includes
COPY backend/media/.htaccess ./media/.htaccess

RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000
