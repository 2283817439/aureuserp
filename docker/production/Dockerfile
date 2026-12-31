FROM ubuntu:24.04

ARG APP_REF=master
ARG PHP_VERSION=8.4
ARG NODE_VERSION=22
ARG REPO_URL=https://github.com/aureuserp/aureuserp.git

ARG ADMIN_NAME=Administrator
ARG ADMIN_EMAIL=admin@example.com
ARG ADMIN_PASSWORD=password

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=UTC

# Use China mirrors: archive.ubuntu.com is unreachable/slow from CN networks.
RUN sed -i 's|http://archive.ubuntu.com/ubuntu/|http://mirrors.tuna.tsinghua.edu.cn/ubuntu/|g; s|http://security.ubuntu.com/ubuntu/|http://mirrors.tuna.tsinghua.edu.cn/ubuntu/|g' \
        /etc/apt/sources.list.d/ubuntu.sources \
    && printf 'Acquire::Retries "3";\nAcquire::http::Timeout "120";\nAcquire::https::Timeout "120";\n' \
        > /etc/apt/apt.conf.d/80-retries

RUN apt-get update && apt-get install -y \
        apt-transport-https \
        ca-certificates \
        curl \
        git \
        gnupg \
        software-properties-common \
        unzip \
        xz-utils \
    && printf '%s' 'xsFNBGYo0vEBEAC0Semxy5I2b8exRUxJfTKkHR4f5uyS0dTd9vYgMI5T3gsa7ypHHtE+GiZC+T9m/F9h66+XJMxhuNsKRs7T2In5NSeso9H/ytlSTayUaBtCFfRp6y6b6ozuRBfqYJGxhjAnIzvNF/Wpp2BvfQm3OrQ7uJJrt5IvzLDC4jPxl/Xs3sTT+HbkbkKKprZ3xmy2enuwBaNWR/CUtAz3hbkzL1kGbhX9m3QidFJagVVdDw3aNEwo8ushdjWfF+BajNvpDFYJKBGQbCeagB753Baa5yIN62x+THLnLiKTMDS1e7U0ZDiV9671noTbtN5TeZeyfsEmeZ8X60x11JIP3yYHYZT70/DyTYX3WC9yQFyIgVOfRlGklMKIk3TLMmtq8w5Hz1vovwzV7PzaQnmY+uNP2ZbAP4fJ3iFAj0L+u0i1nOFgTy0Lq058O/FjRrQxuceDDCF+9ThspXMw3Puvz8giuBDCdEda84uC7XWMdqgz/maLfFQjAmyPIxi1EMxMlHYyZajpR1cdCfrAIQlnQjHSWmyeCFgXPPfRA71aCcJ7oSrDjogW6AhdHRkQRKf1FF9BFzycgSQotfR+7CKfPQh1kghufM9W/spARzA709nGZjXJzgEJLQd3CDB6dIIxT/0YI36h3Qgfmiiw4twO24MMEqEEPIELz2WJKeWGkdQdcekpxQARAQABzR9MYXVuY2hwYWQgUFBBIGZvciBPbmTFmWVqIFN1csO9wsGOBBMBCgA4FiEEuNx+U5RmVu+85MHdcdrqq0rUyrYFAmYo0vECGwMFCwkIBwIGFQoJCAsCBBYCAwECHgECF4AACgkQcdrqq0rUyrYOPQ/+IArA4s1J3op/w7cXek0ieFHWHFDrxPYS+78/LF/JLoYZw0nIU5Ovr+LzehFMIQU6esgPXwbeCVgwLwat57augAkAYWT0UzH5dE6RKAGrC2vsHWVfPhQn6UndfzwXc0mTLGQni25aQaZ6k60Dbm/vblejrTQrtAUWoMO3Z1crNDGJ3Z9DCxtr2o9gRYUI6HwLHJtobTIeI5xsr5x+GvXiIAVCPa3ZEuRL6jMQfqfSC43mpuiS1kGgsnQLs2DbN7EFCfiJoNX1QzZu25zg+IS9PXbCJnheZWnH0rwUSb/NhZPcSefGlNlhr824OfT30v79hQnw59XbsfV270O9jPbD4kttN+OiszbU66zsuiOhBO46XCckQPqDkBMw56GPFuVrQgGb1thXvn67URJgPyJhwauBWKPNAJ9Ojuo+yVq/hdR1VNWThXQbZgaGSWrbjt6FdYtQb9VX88uu5gFDmr180HogHNUDUcqNLLdnjfFs4DyJlusQ5I/a7cQ7nlkNgxAmHszwO/mGLBuGljDUYkwZDW9nqP1Q5Q2jMtrhgXvR2SOtufvecUbB7+eoRSaOnu7CNMATG6LocFEMzhKUde1uZTfWSqnYEcdqoFJMi46yqaNxhiNLsQ5OBMbgSp2zCbQxRBdITMVvBR5YjCetUIGEs6T1yQ5wh5Xpoi34ShHnv38=' | base64 -d > /usr/share/keyrings/ondrej-php.gpg \
    && echo "deb [signed-by=/usr/share/keyrings/ondrej-php.gpg] https://ppa.launchpadcontent.net/ondrej/php/ubuntu noble main" > /etc/apt/sources.list.d/ondrej-php.list \
    && apt-get update && apt-get install -y \
        imagemagick \
        libmagickwand-dev \
        mysql-server \
        nginx \
        supervisor \
    && rm -rf /var/lib/apt/lists/*

RUN apt-get update && apt-get install -y \
        php${PHP_VERSION}-bcmath \
        php${PHP_VERSION}-cli \
        php${PHP_VERSION}-curl \
        php${PHP_VERSION}-dev \
        php${PHP_VERSION}-exif \
        php${PHP_VERSION}-fpm \
        php${PHP_VERSION}-gd \
        php${PHP_VERSION}-gmp \
        php${PHP_VERSION}-intl \
        php${PHP_VERSION}-mbstring \
        php${PHP_VERSION}-mysql \
        php${PHP_VERSION}-soap \
        php${PHP_VERSION}-xml \
        php${PHP_VERSION}-zip \
        php-pear \
    && rm -rf /var/lib/apt/lists/*

RUN (pecl channel-update pecl.php.net || pecl channel-update pecl.php.net || true) \
    && mkdir -p /tmp/imagick-build && cd /tmp/imagick-build \
    && (pecl download imagick || pecl download imagick || pecl download imagick) \
    && tar xzf imagick-*.tgz \
    && cd imagick-*/ \
    && phpize${PHP_VERSION} \
    && ./configure --with-php-config=/usr/bin/php-config${PHP_VERSION} \
    && make -j"$(nproc)" \
    && make install \
    && echo "extension=imagick.so" > /etc/php/${PHP_VERSION}/mods-available/imagick.ini \
    && phpenmod -v ${PHP_VERSION} imagick \
    && rm -rf /tmp/imagick-build

# Node.js from npmmirror (deb.nodesource.com is slow from CN networks).
RUN NODE_FILE=$(curl -fsSL --retry 3 https://npmmirror.com/mirrors/node/latest-v${NODE_VERSION}.x/SHASUMS256.txt \
        | grep -o "node-v[0-9.]*-linux-x64.tar.xz" | head -1) \
    && curl -fsSL --retry 3 "https://npmmirror.com/mirrors/node/latest-v${NODE_VERSION}.x/${NODE_FILE}" -o /tmp/node.tar.xz \
    && tar -xJf /tmp/node.tar.xz -C /usr/local --strip-components=1 \
    && rm /tmp/node.tar.xz \
    && node -v && npm -v

RUN apt-get purge -y php${PHP_VERSION}-dev php-pear \
    && apt-get autoremove -y \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/aureuserp

# Cache-bust for the code layer only: pass the current commit when building,
# e.g. --build-arg APP_COMMIT=$(git rev-parse --short HEAD). Changing this
# value re-runs clone/composer/npm below while apt/php/node layers above
# stay cached. Without it, Docker reuses the first clone forever and new
# commits never enter the image.
ARG APP_COMMIT=unknown
RUN --mount=type=cache,target=/root/.composer/cache echo "Building ${REPO_URL} @ ${APP_REF} (${APP_COMMIT})" \
    && git clone --depth 1 --branch ${APP_REF} ${REPO_URL} . \
    && composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/ \
    && composer install \
        --no-dev \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-scripts \
    && rm -rf .git

RUN cp .env.example .env \
    && sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env \
    && sed -i 's/^APP_LOCALE=.*/APP_LOCALE=zh_CN/' .env \
    && sed -i 's/^APP_FALLBACK_LOCALE=.*/APP_FALLBACK_LOCALE=en/' .env \
    && sed -i 's|^APP_TIMEZONE=.*|APP_TIMEZONE=Asia/Shanghai|' .env \
    && sed -i 's/^APP_CURRENCY=.*/APP_CURRENCY=CNY/' .env \
    && sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/' .env \
    && sed -i 's/^CACHE_STORE=.*/CACHE_STORE=file/' .env \
    && sed -i 's/^# *DB_HOST=.*/DB_HOST=127.0.0.1/' .env \
    && sed -i 's/^# *DB_PORT=.*/DB_PORT=3306/' .env \
    && sed -i 's/^# *DB_DATABASE=.*/DB_DATABASE=aureus/' .env \
    && sed -i 's/^# *DB_USERNAME=.*/DB_USERNAME=aureus/' .env \
    && sed -i 's/^# *DB_PASSWORD=.*/DB_PASSWORD=aureus/' .env \
    && sed -i 's|^APP_URL=.*|APP_URL=http://localhost|' .env

RUN --mount=type=cache,target=/root/.npm npm config set registry https://registry.npmmirror.com \
    && npm config set replace-registry-host always \
    && npm ci --no-audit --no-fund \
    && npm run build \
    && rm -rf node_modules \
    && php artisan package:discover --ansi \
    && php artisan filament:assets \
    && php artisan vendor:publish --tag=laravel-assets --force --ansi

COPY mysql-init.sql /docker-entrypoint-initdb.d/init.sql
COPY build-install.sh /tmp/build-install.sh
RUN chmod +x /tmp/build-install.sh \
    && ADMIN_NAME="${ADMIN_NAME}" \
       ADMIN_EMAIL="${ADMIN_EMAIL}" \
       ADMIN_PASSWORD="${ADMIN_PASSWORD}" \
       bash /tmp/build-install.sh \
    && rm /tmp/build-install.sh

RUN sed -i 's/^APP_ENV=.*/APP_ENV=production/' .env

COPY php.ini /etc/php/${PHP_VERSION}/fpm/conf.d/99-aureus.ini
COPY php.ini /etc/php/${PHP_VERSION}/cli/conf.d/99-aureus.ini
COPY php-fpm.conf /etc/php/${PHP_VERSION}/fpm/pool.d/www.conf

RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/conf.d/default.conf
COPY nginx.conf /etc/nginx/conf.d/aureus.conf

COPY supervisord.conf /etc/supervisor/conf.d/aureus.conf

RUN mkdir -p /run/php /var/log/supervisor /var/log/aureus

RUN chown -R www-data:www-data /var/www/aureuserp /var/log/aureus \
    && chmod -R 775 storage bootstrap/cache \
    && find storage bootstrap/cache -type d -exec chmod g+s {} +

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

RUN apt-get purge -y git \
    && apt-get autoremove -y \
    && rm -rf /usr/local/lib/node_modules /usr/local/bin/node /usr/local/bin/npm \
        /usr/local/bin/npx /usr/local/bin/corepack \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*


EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 \
    CMD curl -fsS http://127.0.0.1/health || exit 1

ENTRYPOINT ["bash", "/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
