# Base image
FROM ubuntu:20.04

# Set non-interactive frontend for apt
ENV DEBIAN_FRONTEND=noninteractive

# Update and install Apache, MySQL, PHP and necessary extensions
RUN apt-get update && \
    apt-get install -y apache2 mysql-server php libapache2-mod-php php-mysql \
    php-cli php-curl php-mbstring php-xml php-zip && \
    apt-get clean

# Enable Apache mods and setup
RUN a2enmod rewrite

# Create a sample index.php
RUN echo "<?php phpinfo(); ?>" > /var/www/html/index.php

# Set MySQL root password (for demonstration only; don't hardcode passwords in production!)
ENV MYSQL_ROOT_PASSWORD=root

# Expose ports for Apache and MySQL
EXPOSE 80 3306

# Start script to launch both Apache and MySQL
CMD service mysql start && apachectl -D FOREGROUND
