FROM public.ecr.aws/f2g8j8i0/wordpress:php7.4-apache
COPY . /var/www/html/
RUN chown www-data:www-data -R /var/www/html && chmod -R 777 /var/www/html/wp-content
VOLUME /var/www/html
