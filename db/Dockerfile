FROM mysql:8.0
COPY db/sql /docker-entrypoint-initdb.d
COPY db/conf/my.cnf /etc/my.cnf
EXPOSE 3306