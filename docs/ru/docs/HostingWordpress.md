# WordPress на PHP 8.4-FPM Alpine и MariaDB: готовый YAML-конфиг от 384 МБ ОЗУ

Разверните быстрый **WordPress** в контейнерах со связкой **PHP 8.4-FPM Alpine** и **MariaDB** через один декларативный файл конфигурации. Вместо ручной настройки сервера и запоминания параметров вы храните инфраструктуру как код (Infrastructure as Code), управляете ресурсами точечно и подстраиваете расходы под реальную нагрузку проекта.

---

## О стеке: WordPress, PHP 8.4-FPM Alpine и MariaDB

- **WordPress** — популярная CMS с открытым исходным кодом для блогов, корпоративных сайтов и интернет-магазинов
- **PHP 8.4-FPM Alpine** — лёгкая среда выполнения без лишнего веб-сервера внутри контейнера; статика (`.css`, `.js`, шрифты, `.webp`, `.avif`) отдаётся напрямую через веб-сервер платформы, снижая нагрузку на PHP
- **MariaDB** — реляционная СУБД, совместимая с MySQL на уровне протокола и запросов, хорошо подходящая для контейнерного развёртывания

---

## Гибкий бюджет через один параметр и статистику в кабинете

Главная проблема классического хостинга — жёсткие тарифные ступени, где приходится платить «за вырост». В Conhos каждый сервис настраивается отдельно:

- **Тонкая настройка одной строкой** — меняя параметр `size` у `php1` или `mariadb0`, вы задаёте выделенные CPU, RAM и диск именно под роль сервиса
- **Опора на факты, а не на догадки** — в личном кабинете доступна статистика работы сервисов. Вы видите реальное потребление ресурсов под нагрузкой и можете осознанно поднять `size` при нехватке запаса или опустить его, если контейнер простаивает
- **Безопасность и сохранность данных** — постоянные тома (`volumes`) сохраняют файлы сайта и базу при перезапусках, а база не выставляется наружу как публичный сайт

| Размер (`size`) | Память (RAM) | vCPU | Диск | Типовой сценарий                     |
| :-------------- | :----------: | :--: | :--: | :----------------------------------- |
| `nano`          |    128 Mi    | 0.4  | 2 G  | Лёгкий `php-fpm` на старте           |
| `micro`         |    256 Mi    | 0.8  | 3 G  | Небольшая база `mariadb0`            |
| `mili`          |    512 Mi    | 1.6  | 5 G  | Запас для плагинов или роста трафика |

---

Все возможные варианты размеров и цены по ним смотрите на [главной странице](https://conhos.ru#price)

## Готовая конфигурация ([wordpress.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/wordpress.conhos.yml))

Сохраните файл в корне проекта, замените значения с комментариями и выполните деплой или попробуйте запустить данный конфиг в **онлайн песочнице** по кнопке ниже

<a href="https://conhos.ru/sandbox/wordpress" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Онлайн песочница</a>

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
      - WORDPRESS_DB_USER=root # Замените на пользователя БД при необходимости
      - WORDPRESS_DB_PASSWORD=pass # Укажите свой пароль
      - WORDPRESS_DB_NAME=db_name # Укажите имя базы данных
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
      - MARIADB_ROOT_PASSWORD=pass # Укажите свой root-пароль
      - MARIADB_USER=user # Укажите имя пользователя БД
      - MARIADB_PASSWORD=pass # Укажите свой пароль
      - MARIADB_DATABASE=db_name # Укажите имя базы данных
```

> Перед запуском в продакшене сверьте учётные данные подключения `WORDPRESS_DB_USER` / `WORDPRESS_DB_PASSWORD` и параметры пользователя в `mariadb0`, чтобы они совпадали. Если нужно подключить свой домен, смотрите [здесь](./ConfigFile.md#custom-domain).

---
