# WordPress on PHP 8.4-FPM Alpine and MariaDB: Ready-to-use YAML Config (Starting at 384 MB RAM)

Deploy a high-performance **WordPress** instance using containers with **PHP 8.4-FPM Alpine** and **MariaDB**—all via a single declarative configuration file. Instead of manually configuring servers or memorizing complex parameters, you treat your infrastructure as code (IaC), manage resources with precision, and align costs with your project’s actual workload.

---

## About the Stack: WordPress, PHP 8.4-FPM Alpine, and MariaDB

- **WordPress** — A popular open-source CMS for blogs, corporate websites, and online stores.
- **PHP 8.4-FPM Alpine** — A lightweight runtime environment that excludes unnecessary web server overhead within the container. Static assets (such as `.css` and `.js` files, fonts, `.webp`, and `.avif` images) are served directly via the platform’s web server, reducing the load on PHP.
- **MariaDB** — A relational database management system (RDBMS) that is protocol- and query-compatible with MySQL, making it an excellent choice for containerized deployments.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — By adjusting the `size` parameter for `php1` or `mariadb0`, you can allocate specific CPU, RAM, and disk resources tailored to the role of each service.
- **Data-driven decisions** — Access detailed performance statistics for your services directly through your personal dashboard. You can observe actual resource consumption under load and make informed decisions: increase the `size` if you’re running low on headroom, or decrease it if the container is sitting idle.
- **Security and data integrity** — Persistent volumes ensure that your site files and database remain intact through restarts, while the database itself is not exposed to the public internet.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                             |
| :------------ | :----: | :--: | :--: | :------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `php-fpm` (initial stage)        |
| `micro`       | 256 Mi | 0.8  | 3 G  | Small `mariadb` database                     |
| `mili`        | 512 Mi | 1.6  | 5 G  | Extra capacity for plugins or traffic growth |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

## Ready-to-use configuration ([wordpress.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/wordpress.conhos.yml))

Save this file to the root of your project, update the values marked with comments, and deploy it. Alternatively, you can test this configuration in our **online sandbox** by clicking the button below:

<a href="https://conhos.ru/sandbox/wordpress" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: wordpress
services:
  php1:
    size: nano
    image: docker.io/wordpress:php8.4-fpm-alpine
    ports:
      - port: 9000
        type: php
        public: true
        script_filename: /var/www/html$fastcgi_script_name
        script_index: index.php
        static:
          - location: /.*\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot|map|webp|avif)$
            path: /volumes/wordpress
    deploy:
      restart: on-failure
    volumes:
      - wordpress:/var/www/html
    environment:
      - WORDPRESS_DB_HOST=wordpress-mariadb0
      - WORDPRESS_DB_USER=root # Replace with your database user if necessary
      - WORDPRESS_DB_PASSWORD=pass # Set your own password
      - WORDPRESS_DB_NAME=db_name # Specify your database name
  mariadb0:
    size: micro
    image: docker.io/mariadb
    ports:
      - port: 3306
        type: proxy
    deploy:
      restart: on-failure
    volumes:
      - mariadb:/var/lib/mysql
    environment:
      - MARIADB_ROOT_PASSWORD=pass # Specify your root password
      - MARIADB_USER=user # Specify the database username
      - MARIADB_PASSWORD=pass # Specify your password
      - MARIADB_DATABASE=db_name # Specify the database name
```

> Before deploying to production, ensure that the connection credentials (`WORDPRESS_DB_USER` / `WORDPRESS_DB_PASSWORD`) match the user settings in `mariadb0`. If you need to connect your own domain, see [here](./ConfigFile.md#custom-domain).

---
