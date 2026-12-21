
FROM alpine:3.12 AS builder

ARG PHP_VERSION=7.2.34

RUN apk add --no-cache \
    build-base \
    autoconf \
    bison \
    re2c \
    libxml2-dev \
    openssl-dev \
    curl-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    wget \
    tar

WORKDIR /usr/src

RUN wget -q https://www.php.net/distributions/php-${PHP_VERSION}.tar.gz && \
    tar -zxvf php-${PHP_VERSION}.tar.gz

WORKDIR /usr/src/php-${PHP_VERSION}

RUN ./configure \
    --prefix=/usr/local/php \
    --with-config-file-path=/usr/local/php/etc \
    --enable-fpm \
    --with-fpm-user=www-data \
    --with-fpm-group=www-data \
    --with-openssl \
    --with-curl \
    --with-zlib \
    --with-png-dir \
    --with-jpeg-dir \
    --with-freetype-dir \
    --enable-mbstring \
    --enable-opcache \
    && make -j$(nproc) \
    && make install

FROM alpine:3.12

RUN apk add --no-cache \
    libxml2 \
    openssl \
    curl \
    libpng \
    libjpeg-turbo \
    freetype \
    oniguruma \
    && addgroup -S www-data \
    && adduser -S -G www-data www-data

COPY --from=builder /usr/local/php /usr/local/php

RUN mkdir -p /var/www/html /usr/local/php/var/log \
    && chown -R www-data:www-data /var/www/html

EXPOSE 9000

CMD ["/usr/local/php/sbin/php-fpm", "-F"]