# Хостинг Python + Redis в контейнерах: готовый YAML-конфиг от 384 МБ ОЗУ

Разверните приложение на **Python** в связке с **Redis** из Git-репозитория с помощью одного декларативного файла конфигурации. Вместо ручной настройки серверов, виртуальных окружений, кэша и политики сохранения данных вы описываете инфраструктуру как код (Infrastructure as Code), автоматизируете деплой из нужной ветки и подстраиваете ресурсы под реальную нагрузку проекта.

---

## О стеке: Python, Redis и деплой из Git

- **Python** — универсальный язык для веб-сервисов, REST API (FastAPI, Django, Flask), ботов, воркеров и автоматизации; при старте команда поднимает `.venv`, ставит зависимости из `requirements.txt` и запускает `main.py`.
- **Redis** — высокопроизводительное хранилище данных в оперативной памяти для кэширования, сессий, очередей и брокеров фоновых задач (Celery / RQ); в конфиге включена персистентность (`appendonly yes` и RDB-снимки) с постоянным томом (`volumes`), чтобы данные сохранялись между перезапусками.
- **Прямая интеграция с Git** — платформа забирает код из указанного репозитория и ветки, разворачивает нужную подпапку (`./examples/python-redis`) и выводит порт `3000` через встроенный прокси с поддержкой SSL.

---

## Гибкий бюджет через один параметр и статистику в кабинете

Главная проблема классического хостинга — жёсткие тарифные ступени, где приходится платить «за вырост». В Conhos каждый сервис настраивается отдельно:

- **Тонкая настройка одной строкой** — меняя параметр `size` у `redis0` или `python0`, вы выделяете CPU, RAM и диск отдельно под кэш и под приложение.
- **Опора на факты, а не на догадки** — в личном кабинете доступна статистика реального потребления ресурсов. Вы можете поднять `size`, когда объём ключей в Redis или нагрузка на API растут, или уменьшить его для тестовых стендов.
- **Внутренняя связка сервисов** — приложение обращается к Redis по внутреннему имени сервиса (`python-redis-redis0`), без лишнего открытия портов наружу.

| Размер (`size`) | Память (RAM) | vCPU | Диск | Типовой сценарий                                           |
| :-------------- | :----------: | :--: | :--: | :--------------------------------------------------------- |
| `nano`          |    128 Mi    | 0.4  | 2 G  | Лёгкий сервис `python0` для API, ботов или микросервиса    |
| `micro`         |    256 Mi    | 0.8  | 3 G  | Рекомендуемый старт для `redis0` под кэш, сессии и очереди |
| `mili`          |    512 Mi    | 1.6  | 5 G  | Запас под большой объём ключей в памяти или рост трафика   |

Полный список доступных размеров и цен смотрите на [главной странице](https://conhos.ru#price).

---

## Готовая конфигурация ([python-redis.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python-redis.conhos.yml))

Сохраните файл в корне проекта (при необходимости добавьте файл `sysctl.conf`), замените пароль и параметры подключения, после чего выполните деплой. Также можно протестировать этот конфиг в **онлайн-песочнице**:

<a href="https://conhos.ru/sandbox/python-redis" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Онлайн-песочница</a>

```yaml
name: python-redis
services:
  redis0:
    image: docker.io/redis
    size: micro
    ports:
      - port: 6379
        type: proxy
    command: |
      redis-server \
        --appendonly yes \
        --databases 2 \
        --save 900 1 \
        --save 300 10 \
        --save 60 10000 \
        --requirepass \$REDIS_PASSWORD \
        --maxclients 100
    volumes:
      - redis:/data
    configs:
      - sysctl.conf:/etc/sysctl.d/custom.conf
    deploy:
      restart: on-failure
    environment:
      - REDIS_PASSWORD=pass # Укажите свой пароль
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Укажите адрес вашего Git-репозитория
      branch: master # Укажите рабочую ветку
      untracked: checkout
    pwd: ./examples/python-redis # Путь к папке с приложением внутри репозитория
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
      - REDIS_HOST=python-redis-redis0
      - REDIS_PORT=6379
      - REDIS_PASSWORD=pass # Должно совпадать с REDIS_PASSWORD у redis0
```

> Если используется приватный Git-репозиторий, предварительно выдайте Conhos права доступа в личном кабинете. Чтобы подключить собственный домен, смотрите [инструкцию](./ConfigFile.md#custom-domain).

---

## Похожие конфигурации

Нужна реляционная база данных или брокер очередей для вашего Python-сервиса? Посмотрите другие примеры:

- [Python](./HostingPython.md) — базовый конфиг приложения на Python без дополнительных сервисов.
- [Python + PostgreSQL](./HostingPythonPostgres.md) — классическая связка для FastAPI, Django и Flask с постоянным томом для БД.
- [Python + RabbitMQ](./HostingPythonRabbitmq.md) — надёжная очередь сообщений для асинхронных воркеров и микросервисов.
