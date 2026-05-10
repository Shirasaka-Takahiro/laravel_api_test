FROM nginx:1.25.0

#confファイルのコピー
COPY web/conf/www.laravel-api.com.conf /etc/nginx/conf.d

#ドキュメントルート作成
RUN mkdir -p /var/www/vhosts/www.laravel-api.com/public_html

EXPOSE 80