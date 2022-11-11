FROM public.ecr.aws/f2g8j8i0/wordpress:php7.4-apache
COPY . /var/www/html/
WORKDIR /var/www/html
RUN chown www-data:www-data  -R * && find . -type d -exec chmod 755 {} \; && find . -type f -exec chmod 644 {} \;  
