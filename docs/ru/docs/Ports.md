# Порты

Порты служат для того чтобы настроить в хостинге веб сервер который будет выводить нужный порт вашего сервиса в интернет.

## Конфигурация [![якорь](https://conhos.ru/images/icons/link.svg)](#config)

Порты являются параметром уровня [Сервиса](./ConfigFile.md#services):

```yml
ports:
  - port: 3000
    # Опционально
    type: proxy # proxy | php [proxy]
    # Опционально
    public: true # По умолчанию false
    # Обязательно когда type: php
    # Если меняете уже после создания, сервер может не подхватить изменение, нужно его дернуть
    # например изменив location на один перезапуск.
    script_filename: /var/www/html/index.php
    # Опционально, только для type: php
    # Имя индексного файла для запросов, заканчивающихся на "/".
    # Передаётся в директиву fastcgi_index. Должно быть именем файла, не путём.
    # По умолчанию "index.php".
    script_index: index.php
    # Опционально
    domain: example.ru # Свой домен
    # Опционально
    location: /path-url # По умолчанию "/"
    # Опционально
    proxy_path: / # По умолчанию ""
    # Опционально
    timeout: 60s
    # Опционально
    buffer_size: 64k
    # Опционально
    client_max_body_size: 1m
    # Опционально
    request_buffering: off # По умолчанию on
    # Опционально
    buffering: off # По умолчанию on
    # Опционально
    http_version: '1.0' # По умолчанию 1.1
    # Опционально
    headers:
      'Header-Name': 'Header-Value'
    # Опционально
    static:
      - location: /location
        path: /project # Может указывать на 'pwd' (/project) или на один из 'volumes' (volumes)
        # Опционально
        index: index.html
```

## script_index [![якорь](https://conhos.ru/images/icons/link.svg)](#script-index)

Опциональное свойство порта с `type: php`. Задаёт имя индексного файла, которое подставляется в директиву `fastcgi_index` nginx. Используется только для запросов, URI которых заканчивается на `/` (например, `/` или `/wp-admin/`), чтобы дополнить `$fastcgi_script_name` до имени файла.

```yml
ports:
  - port: 9000
    type: php
    public: true
    script_filename: /var/www/html/index.php
    script_index: index.php
```

Если в вашем приложении корневой запрос `/` должен обрабатываться не `index.php`, а другим файлом, укажите его в `script_index`. Для WordPress и большинства PHP-приложений значение по умолчанию `index.php` подходит.

## Использование своего домена [![якорь](https://conhos.ru/images/icons/link.svg)](#custom-domain)

Для установки своего домена просто добавьте такое поле в конфигурацию сервиса:

```yml
ports:
  - port: 3000
    public: true
    type: proxy
    # Опционально
    domain: example.ru
```

> Чтобы собственный домен заработал, обязательно убедитесь, что в хостинговой зоне этого домена добавлены **две `A` записи** с IP нашего веб сервера (`176.119.21.81`), которые ссылаются на сам домен **а также на домен с префиксом `www`** например `www.example.ru`.

## Устройство веб сервера [![якорь](https://conhos.ru/images/icons/link.svg)](#web-server)

Далее приведены примеры для каждого типа порта, какого вида конфигурацию `Nginx` создают эти параметры:

---

- **proxy**:

```nginx
server  {
    # Статические расположения
    ${STATIC} # Подробнее ниже на странице

    client_max_body_size ${client_max_body_size};
    client_body_buffer_size ${buffer_size};

    location ${location} {
        # Заголовки по умолчанию
        proxy_set_header    X-Real-IP  $remote_addr;
        proxy_set_header    X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header    Host $host;
        proxy_set_header    X-Forwarded-Proto $scheme;

        # Таймауты
        proxy_connect_timeout   ${timeout};
        proxy_send_timeout      ${timeout};
        proxy_read_timeout      ${timeout};
        proxy_request_buffering ${timeout};

        # Буфферизация
        proxy_buffering ${buffering};
        proxy_http_version ${http_version};

        # Пользовательские заголовки
        ${HEADERS} # Подробнее ниже на странице

        # Перенаправление на порт контейнера
        proxy_pass          https://${HOST}:${port}${proxy_path};
    }

}
```

---

- **php**

```nginx
server  {
    # Статические расположения кроме /
    ${STATIC} # Подробнее ниже на странице

    location / {
       try_files $uri $uri/ =404;
    }

    location / {
        # Заголовки по умолчанию
        add_header    X-Real-IP  $remote_addr;
        add_header    X-Forwarded-For $proxy_add_x_forwarded_for;
        add_header    Host $host;
        add_header    X-Forwarded-Proto $scheme;

        # Настройки FCGI
        include /etc/nginx/fastcgi_params;
        fastcgi_index "${script_index}";
        fastcgi_param SCRIPT_FILENAME "${script_filename}";
        fastcgi_pass ${HOST}:${port};

        # Пользовательские заголовки
        ${HEADERS} # Подробнее ниже на странице
    }
}
```

### Составные параметры

Параметры которые не являются примитивными типами

---

- **HEADERS** [![якорь](https://conhos.ru/images/icons/link.svg)](#web-headers)

Если передан объект заголовков, то на сервере добавляются такие конфигурации, в зависимости от типа порта.

```nginx
proxy_set_header Header-Name "Header-Value"; # proxy
add_header Header-Name "Header-Value"; # php
```

---

- **STATIC** [![якорь](https://conhos.ru/images/icons/link.svg)](#web-static)

  Если передан объект статических путей, то на сервере буду созданы такие локации статичных файлов

```nginx
location /location {
    alias /path;
    index index.html;
}
```
