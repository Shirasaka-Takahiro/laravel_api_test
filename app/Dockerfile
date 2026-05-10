FROM php:8.4.16-fpm

#php.ini用confファイルコピー
COPY ./app/conf/disable_display_error.ini /usr/local/etc/php/conf.d/

#php-fpm用confファイルコピー
COPY ./app/conf/zz-docker.conf /usr/local/etc/php-fpm.d/

RUN groupmod -g 1000 www-data
RUN usermod -u 1000 www-data

#tinker用に追加
ARG HOME_DIR='/var/www'
RUN mkdir -p $HOME_DIR
RUN chown -R 1000:1000 $HOME_DIR

#ドキュメントルート作成
RUN apt-get update -y && \
    apt-get install -y wget vim less git zip unzip libpng-dev libjpeg-dev && \
    docker-php-ext-configure gd --with-jpeg && \
    docker-php-ext-install pdo_mysql -j$(nproc) gd && \
    mkdir -p /var/www/vhosts/www.laravel-api.com/public_html    

# composerのインストール
RUN cd /usr/bin && curl -s http://getcomposer.org/installer | php && ln -s /usr/bin/composer.phar /usr/bin/composer

COPY ./app/src /var/www/vhosts/www.laravel-api.com/public_html

# ユーザー切り替え
USER www-data

#作業ディレクトリ設定
WORKDIR /var/www/vhosts/www.laravel-api.com/public_html

#ポート開放
EXPOSE 9000