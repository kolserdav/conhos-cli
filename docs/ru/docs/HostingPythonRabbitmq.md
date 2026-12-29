# Хостинг Python + RabbitMQ в контейнерах: готовый YAML-конфиг от 640 МБ ОЗУ

Разверните приложение на **Python** в связке с брокером сообщений **RabbitMQ** из Git-репозитория с помощью одного декларативного файла конфигурации. Вместо ручной настройки серверов, виртуальных окружений, очередей и панели управления вы описываете инфраструктуру как код (Infrastructure as Code), автоматизируете деплой из нужной ветки и подстраиваете ресурсы под реальную нагрузку проекта.

---

## О стеке: Python, RabbitMQ и деплой из Git

- **Python** — универсальный язык для веб-сервисов, REST API (FastAPI, Django, Flask), ботов, воркеров и автоматизации; при старте команда поднимает `.venv`, ставит зависимости из `requirements.txt` и запускает `main.py`.
- **RabbitMQ (`3-management`)** — надёжный брокер очередей сообщений для асинхронных задач и микросервисов; порт `5672` доступен внутри проекта для приложения, а веб-панель управления выведена наружу на порту `15672`.
- **Прямая интеграция с Git** — платформа забирает код из указанного репозитория и ветки, разворачивает нужную подпапку (`./examples/python-rabbit`) и выводит порт `3000` через встроенный прокси с поддержкой SSL.

---

## Гибкий бюджет через один параметр и статистику в кабинете

Главная проблема классического хостинга — жёсткие тарифные ступени, где приходится платить «за вырост». В Conhos каждый сервис настраивается отдельно:

- **Тонкая настройка одной строкой** — меняя параметр `size` у `rabbit0` или `python0`, вы выделяете CPU, RAM и диск отдельно под брокер сообщений и под приложение.
- **Опора на факты, а не на догадки** — в личном кабинете доступна статистика реального потребления ресурсов. Вы можете поднять `size`, когда растут очереди или нагрузка на воркеры, или уменьшить его для тестовых стендов.
- **Внутренняя связка сервисов** — приложение обращается к брокеру по внутреннему имени сервиса (`python-rabbit-rabbit0:5672`), а панель управления (`15672`) доступна через браузер.

| Размер (`size`) | Память (RAM) | vCPU | Диск | Типовой сценарий                                                           |
| :-------------- | :----------: | :--: | :--: | :------------------------------------------------------------------------- |
| `nano`          |    128 Mi    | 0.4  | 2 G  | Лёгкий сервис `python0` для API, ботов или воркера                         |
| `mili`          |    512 Mi    | 1.6  | 5 G  | **Минимальный размер** для `rabbit0` с панелью управления (`3-management`) |
| `santi`         |     1 Gi     |  2   | 10 G | Запас для `rabbit0` под активные очереди и рост нагрузки                   |

Полный список доступных размеров и цен смотрите на [главной странице](https://conhos.ru#price).

---

## Готовая конфигурация ([python-rabbit.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python-rabbit.conhos.yml))

Сохраните файл в корне проекта, замените пароли и параметры подключения при необходимости, после чего выполните деплой. Также можно протестировать этот конфиг в **онлайн-песочнице**:

<a href="https://conhos.ru/sandbox/python-rabbit" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Онлайн-песочница</a>

```yaml
name: python-rabbit
services:
  rabbit0:
    image: docker.io/rabbitmq:3-management
    size: mili
    ports:
      - port: 5672
        type: proxy
      - port: 15672
        public: true
        type: proxy
    volumes:
      - rabbitmq:/var/lib/rabbitmq
    deploy:
      restart: on-failure
    environment:
      - RABBITMQ_DEFAULT_USER=user # Укажите имя пользователя RabbitMQ
      - RABBITMQ_DEFAULT_PASS=password # Укажите свой пароль
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Укажите адрес вашего Git-репозитория
      branch: master # Укажите рабочую ветку
      untracked: checkout
    pwd: ./examples/python-rabbit # Путь к папке с приложением внутри репозитория
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
      - RABBIT_HOST=python-rabbit-rabbit0
      - RABBIT_PORT=5672
      - RABBIT_USER=user # Должно совпадать с RABBITMQ_DEFAULT_USER
      - RABBIT_PASSWORD=password # Должно совпадать с RABBITMQ_DEFAULT_PASS
```

> Если используется приватный Git-репозиторий, предварительно выдайте Conhos права доступа в личном кабинете. Чтобы подключить собственный домен, смотрите [инструкцию](./ConfigFile.md#custom-domain).

---

## Похожие конфигурации

Нужна база данных или кэш для вашего Python-сервиса? Посмотрите другие примеры:

- [Python](./HostingPython.md) — базовый конфиг приложения на Python без дополнительных сервисов.
- [Python + PostgreSQL](./HostingPythonPostgres.md) — классическая связка для FastAPI, Django и Flask с постоянным томом для БД.
- [Python + Redis](./HostingPythonRedis.md) — быстрый кэш, хранение сессий и брокер для фоновых задач (Celery / RQ).
