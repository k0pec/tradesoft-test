FROM alpine:3.18 AS builder

ARG NGINX_VERSION=1.24.0
ARG GEOIP2_MODULE_VERSION=3.4

RUN apk add --no-cache \
    build-base \
    pcre2-dev \
    zlib-dev \
    openssl-dev \
    libmaxminddb-dev \
    wget \
    git \
    tar

WORKDIR /usr/src

RUN wget -q http://nginx.org/download/nginx-${NGINX_VERSION}.tar.gz && \
    tar -zxvf nginx-${NGINX_VERSION}.tar.gz

# Клонируем модуль GeoIP2
RUN git clone --depth 1 --branch ${GEOIP2_MODULE_VERSION} \
    https://github.com/leev/ngx_http_geoip2_module.git

WORKDIR /usr/src/nginx-${NGINX_VERSION}

RUN ./configure \
    --prefix=/etc/nginx \
    --sbin-path=/usr/sbin/nginx \
    --modules-path=/usr/lib/nginx/modules \
    --conf-path=/etc/nginx/nginx.conf \
    --error-log-path=/var/log/nginx/error.log \
    --http-log-path=/var/log/nginx/access.log \
    --pid-path=/var/run/nginx.pid \
    --lock-path=/var/run/nginx.lock \
    --http-client-body-temp-path=/var/cache/nginx/client_temp \
    --http-proxy-temp-path=/var/cache/nginx/proxy_temp \
    --http-fastcgi-temp-path=/var/cache/nginx/fastcgi_temp \
    --http-uwsgi-temp-path=/var/cache/nginx/uwsgi_temp \
    --http-scgi-temp-path=/var/cache/nginx/scgi_temp \
    --with-http_ssl_module \
    --with-http_stub_status_module \
    --with-http_realip_module \
    --with-http_gzip_static_module \
    --with-threads \
    --add-dynamic-module=/usr/src/ngx_http_geoip2_module \
    && make -j$(nproc) \
    && make install

FROM alpine:3.18

RUN apk add --no-cache \
    pcre2 \
    zlib \
    openssl \
    libmaxminddb \
    && addgroup -S nginx \
    && adduser -S -D -H -h /var/cache/nginx -s /sbin/nologin -G nginx -g nginx nginx \
    && mkdir -p /var/log/nginx /var/cache/nginx /etc/nginx/conf.d /usr/lib/nginx/modules

COPY --from=builder /usr/sbin/nginx /usr/sbin/nginx
COPY --from=builder /etc/nginx /etc/nginx
COPY --from=builder /usr/lib/nginx/modules/ngx_http_geoip2_module.so /usr/lib/nginx/modules/

EXPOSE 80 8080

CMD ["nginx", "-g", "daemon off;"]