# Python + Redis Container Hosting: Ready-to-use YAML Config (Starting at 384 MB RAM)

Deploy a **Python** application paired with **Redis** from a Git repository using a single declarative configuration file. Instead of manually wiring servers, virtual environments, caching layers, and persistence rules, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Python, Redis, and Git Deployment

- **Python** — A versatile language for web services, REST APIs (FastAPI, Django, Flask), bots, workers, and automation; the startup command creates `.venv`, installs dependencies from `requirements.txt`, and runs `main.py`.
- **Redis** — A high-performance in-memory data store for caching, sessions, queues, and task brokers (Celery / RQ); configured with persistence (`appendonly yes` and RDB snapshots) and a persistent volume (`volumes`) so data survives restarts.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/python-redis`, and exposes port `3000` through the built-in proxy with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `redis0` or `python0` allocates CPU, RAM, and disk independently for the cache and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up as Redis memory usage or API traffic grows, or scale it down for staging environments.
- **Internal service wiring** — The app connects to Redis via the internal service hostname (`python-redis-redis0`) without exposing the service as a public website.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                                       |
| :------------ | :----: | :--: | :--: | :--------------------------------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `python0` service for APIs, bots, or microservices         |
| `micro`       | 256 Mi | 0.8  | 3 G  | Recommended starting size for `redis0` for cache, sessions, and queues |
| `mili`        | 512 Mi | 1.6  | 5 G  | Extra headroom for larger in-memory datasets or growing traffic        |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([python-redis.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python-redis.conhos.yml))

Save this file to the root of your project (add `sysctl.conf` if needed), replace the password and connection settings, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/python-redis" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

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
      - REDIS_PASSWORD=pass # Set your own password
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/python-redis # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
      - REDIS_HOST=python-redis-redis0
      - REDIS_PORT=6379
      - REDIS_PASSWORD=pass # Must match REDIS_PASSWORD on redis0
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a relational database or a message broker for your Python service? Check out these examples:

- [Python](./HostingPython.md) — Standalone Python application config without additional services.
- [Python + PostgreSQL](./HostingPythonPostgres.md) — Classic stack for FastAPI, Django, and Flask with a persistent database volume.
- [Python + RabbitMQ](./HostingPythonRabbitmq.md) — Reliable message queue for asynchronous workers and microservices.
