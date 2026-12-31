#! /bin/sh

if ! php -m | grep -q 'mysqli'; then
    echo 'Installing "mysqli" extension ...'
    docker-php-ext-install mysqli && docker-php-ext-enable mysqli
else
    echo '"mysqli" extension is already installed!';
fi

if ! php -m | grep -q 'pdo_mysql'; then
    echo 'Installing "pdo_mysql" extension ...'
    docker-php-ext-install pdo_mysql && docker-php-ext-enable pdo_mysql
else
    echo '"pdo_mysql" extension is already installed!';
fi

# Run default entrypoint
exec "$@"