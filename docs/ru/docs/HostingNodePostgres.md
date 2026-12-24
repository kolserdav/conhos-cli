# Хостинг Node.js + PostgreSQL в контейнерах: готовый YAML-конфиг от 640 МБ ОЗУ

Разверните приложение на **Node.js** в связке с базой данных **PostgreSQL** из Git-репозитория с помощью одного декларативного файла конфигурации. Вместо ручной настройки серверов, сетевых связок и сохранения данных вы описываете инфраструктуру как код (Infrastructure as Code), автоматизируете деплой из нужной ветки и подстраиваете ресурсы под реальную нагрузку проекта.

---

## О стеке: Node.js, PostgreSQL и деплой из Git

- **Node.js** — быстрая событийно-ориентированная среда выполнения JavaScript для веб-серверов, REST API, микросервисов и приложений реального времени.
- **PostgreSQL** — надёжная реляционная СУБД с поддержкой транзакций, сложных запросов и JSONB; в конфиге работает с постоянным томом (`volumes`), чтобы данные сохранялись между перезапусками.
- **Прямая интеграция с Git** — платформа забирает код из указанного репозитория и ветки, разворачивает нужную подпапку (`./examples/postgres`) и запускает приложение командой `npm i && npm run start`.

---

## Гибкий бюджет через один параметр и статистику в кабинете

Главная проблема классического хостинга — жёсткие тарифные ступени, где приходится платить «за вырост». В Conhos каждый сервис настраивается отдельно:

- **Тонкая настройка одной строкой** — меняя параметр `size` у `postgres0` или `node0`, вы выделяете CPU, RAM и диск отдельно под базу данных и под приложение.
- **Опора на факты, а не на догадки** — в личном кабинете доступна статистика реального потребления ресурсов. Вы можете поднять `size`, когда запросам к БД или API не хватает запаса, или уменьшить его для тестовых стендов.
- **Внутренняя связка сервисов** — приложение обращается к базе по внутреннему имени сервиса (`node-postgres-postgres0`), без лишнего открытия портов наружу.

| Размер (`size`) | Память (RAM) | vCPU | Диск | Типовой сценарий                                          |
| :-------------- | :----------: | :--: | :--: | :-------------------------------------------------------- |
| `nano`          |    128 Mi    | 0.4  | 2 G  | Лёгкий сервис `node0` для API или микросервиса            |
| `micro`         |    256 Mi    | 0.8  | 3 G  | Небольшой бэкенд или тестовая база с умеренной нагрузкой  |
| `mili`          |    512 Mi    | 1.6  | 5 G  | Рекомендуемый старт для `postgres0` с запасом под индексы |

Полный список доступных размеров и цен смотрите на [главной странице](https://conhos.ru#price).

---

## Готовая конфигурация ([node-postgres.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/node-postgres.conhos.yml))

Сохраните файл в корне проекта, замените пароли и параметры подключения при необходимости, после чего выполните деплой. Также можно протестировать этот конфиг в **онлайн-песочнице**:

<a href="https://conhos.ru/sandbox/node-postgres" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Онлайн-песочница</a>

```yaml
name: node-postgres
services:
  postgres0:
    image: docker.io/postgres
    size: mili
    environment:
      - POSTGRES_USER=user # Укажите имя пользователя БД
      - POSTGRES_PASSWORD=pass # Укажите свой пароль
      - POSTGRES_DB=db_name # Укажите имя базы данных
    ports:
      - port: 5432
        type: proxy
    volumes:
      - postgres:/var/lib/postgresql
    deploy:
      restart: on-failure
  node0:
    image: docker.io/node
    size: nano
    git:
      url: [https://github.com/kolserdav/conhos-cli.git](https://github.com/kolserdav/conhos-cli.git) # Укажите адрес вашего Git-репозитория
      branch: master # Укажите рабочую ветку
      untracked: checkout
    pwd: ./examples/postgres # Путь к папке с приложением внутри репозитория
    ports:
      - port: 3000
        public: true
        type: proxy
    command: npm i && npm run start
    environment:
      - PORT=3000
      - POSTGRES_HOST=node-postgres-postgres0
      - POSTGRES_PORT=5432
      - POSTGRES_USER=user # Должно совпадать с POSTGRES_USER у postgres0
      - POSTGRES_PASSWORD=pass # Должно совпадать с POSTGRES_PASSWORD у postgres0
      - POSTGRES_DB=db_name # Должно совпадать с POSTGRES_DB у postgres0
```

> Если используется приватный Git-репозиторий, предварительно выдайте Conhos права доступа в личном кабинете. Чтобы подключить собственный домен, смотрите [инструкцию](./ConfigFile.md#custom-domain).

---

## Похожие конфигурации

Нужен другой стек или визуальный клиент для базы данных? Посмотрите другие примеры:

- [Node.js](./HostingNode.md) — базовый конфиг приложения на Node.js без отдельной БД.
- [Node.js + MySQL](./HostingNodeMysql.md) — классический бэкенд-стек с непубличным сервисом MySQL и сохранением данных.
- [Node.js + MongoDB](./HostingNodeMongo.md) — документная база данных для гибких JavaScript-приложений.
