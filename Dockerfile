FROM php:8.3-apache

RUN docker-php-ext-install mysqli \
    && php -r 'foreach (["mysqli", "fileinfo", "mbstring"] as $ext) { if (!extension_loaded($ext)) exit(1); }' \
    && printf 'date.timezone=Asia/Jakarta\nupload_max_filesize=2M\npost_max_size=8M\n' > "$PHP_INI_DIR/conf.d/sipedo.ini"

WORKDIR /var/www/html
COPY index.php ./
COPY app/ app/
COPY config/ config/
COPY core/ core/
COPY routes/ routes/
COPY public/ public/
RUN mkdir -p public/assets/uploads/avatars public/assets/uploads/programs public/assets/uploads/proofs \
    && chown -R www-data:www-data public/assets/uploads
