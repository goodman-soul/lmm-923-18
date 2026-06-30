FROM php:8.2-fpm-alpine

# 安装必要的扩展
RUN apk add --no-cache \
    sqlite \
    sqlite-dev \
    && docker-php-ext-install pdo pdo_sqlite

# 设置工作目录
WORKDIR /var/www/html

# 复制应用文件
COPY . /var/www/html/

# 创建数据目录并设置权限
RUN mkdir -p /var/www/html/data && \
    chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    chmod -R 777 /var/www/html/data

# 暴露端口
EXPOSE 9000

CMD ["php-fpm"]
