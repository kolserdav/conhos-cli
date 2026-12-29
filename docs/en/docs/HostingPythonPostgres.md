# Python + PostgreSQL Container Hosting: Ready-to-use YAML Config (Starting at 640 MB RAM)

Deploy a **Python** application paired with a **PostgreSQL** database from a Git repository using a single declarative configuration file. Instead of manually wiring servers, virtual environments, network links, and storage volumes, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Python, PostgreSQL, and Git Deployment

- **Python** — A versatile language for web services, REST APIs (FastAPI, Django, Flask), bots, workers, and automation; the startup command creates `.venv`, installs dependencies from `requirements.txt`, and runs `main.py`.
- **PostgreSQL** — A reliable relational database with strong transaction support, rich indexing, and JSONB; configured with a persistent volume (`volumes`) so data survives restarts.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/python-postgres`, and exposes port `3000` through the built-in proxy with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `postgres0` or `python0` allocates CPU, RAM, and disk independently for the database and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up when queries, dependency installs, or API traffic need more headroom, or scale it down for staging environments.
- **Internal service wiring** — The app connects to PostgreSQL via the internal service hostname (`python-postgre-postgres0`) without exposing the database as a public website.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                               |
| :------------ | :----: | :--: | :--: | :------------------------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `python0` service for APIs, bots, or microservices |
| `micro`       | 256 Mi | 0.8  | 3 G  | Small backend or staging database with moderate load           |
| `mili`        | 512 Mi | 1.6  | 5 G  | Recommended starting size for `postgres0` with index headroom  |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([python-postgres.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python-postgres.conhos.yml))

Save this file to the root of your project, replace the credentials and connection settings if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/python-postgres" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: python-postgre
services:
  postgres0:
    image: docker.io/postgres
    size: mili
    environment:
      - POSTGRES_USER=user # Set your database username
      - POSTGRES_PASSWORD=pass # Set your own password
      - POSTGRES_DB=db_name # Specify your database name
    ports:
      - port: 5432
        type: proxy
    volumes:
      - postgres:/var/lib/postgresql
    deploy:
      restart: on-failure
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/python-postgres # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
      - POSTGRES_HOST=python-postgre-postgres0
      - POSTGRES_PORT=5432
      - POSTGRES_USER=user # Must match POSTGRES_USER on postgres0
      - POSTGRES_PASSWORD=pass # Must match POSTGRES_PASSWORD on postgres0
      - POSTGRES_DB=db_name # Must match POSTGRES_DB on postgres0
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need another stack, cache, or message broker for your Python service? Check out these examples:

- [Python](./HostingPython.md) — Standalone Python application config without a separate database.
- [Python + Redis](./HostingPythonRedis.md) — Fast caching, session storage, and task broker for Celery / RQ.
- [Python + RabbitMQ](./HostingPythonRabbitmq.md) — Reliable message queue for asynchronous workers and microservices.
