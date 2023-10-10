FROM public.ecr.aws/f2g8j8i0/wordpress:php7.4-apache
COPY --chown=www-data:www-data . /var/www/html/
RUN chmod -R 777 /var/www/html/wp-content
EXPOSE 80