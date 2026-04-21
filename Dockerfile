FROM php:7.4-apache

RUN apt-get update \
	&& apt-get install -y --no-install-recommends \
		libonig-dev \
		libpq-dev \
		libzip-dev \
		unzip \
		zip \
	&& docker-php-ext-install \
		mbstring \
		pdo_pgsql \
		pgsql \
		zip \
	&& a2enmod rewrite headers \
	&& rm -rf /var/lib/apt/lists/*

RUN printf "%s\n" \
	"short_open_tag=On" \
	"upload_max_filesize=40M" \
	"post_max_size=40M" \
	"max_execution_time=200" \
	"max_input_time=200" \
	"max_input_vars=6000" \
	> /usr/local/etc/php/conf.d/sipre.ini

RUN sed -ri "s/AllowOverride None/AllowOverride All/g" /etc/apache2/apache2.conf

WORKDIR /var/www/html

RUN mkdir -p \
	application/cache \
	application/logs \
	img/uploads \
	public/uploads \
	public/files

EXPOSE 80
