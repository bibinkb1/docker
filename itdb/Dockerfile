FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    sqlite3 \
    unzip \
    wget

# Download and unzip directly inside container
RUN wget https://github.com/sivann/itdb/archive/1.23.zip && \
    unzip 1.23.zip && \
    mv itdb-1.23/* /var/www/html/
    
RUN rm -rf itdb-1.23 1.23.zip

# Create data folder
RUN mkdir -p /var/www/html/data

# Give write permission to necessary folders
RUN chown -R www-data:www-data /var/www/html/data /var/www/html/data/files /var/www/html/translations && \
    chmod -R 775 /var/www/html/data /var/www/html/data/files /var/www/html/translations

EXPOSE 80
