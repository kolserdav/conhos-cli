# Python + RabbitMQ Container Hosting: Ready-to-use YAML Config (Starting at 640 MB RAM)

Deploy a **Python** application paired with a **RabbitMQ** message broker from a Git repository using a single declarative configuration file. Instead of manually wiring servers, virtual environments, queues, and management UIs, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Python, RabbitMQ, and Git Deployment

- **Python** — A versatile language for web services, REST APIs (FastAPI, Django, Flask), bots, workers, and automation; the startup command creates `.venv`, installs dependencies from `requirements.txt`, and runs `main.py`.
- **RabbitMQ (`3-management`)** — A reliable message broker for asynchronous tasks and microservices; port `5672` stays internal for your app, while the management web UI is exposed on port `15672`.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/python-rabbit`, and exposes port `3000` through the built-in proxy with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `rabbit0` or `python0` allocates CPU, RAM, and disk independently for the message broker and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up as queue depth or worker load grows, or scale it down for staging environments.
- **Internal service wiring** — The app connects to RabbitMQ via the internal service hostname (`python-rabbit-rabbit0:5672`), while the management UI (`15672`) is accessible in the browser.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                                   |
| :------------ | :----: | :--: | :--: | :----------------------------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `python0` service for APIs, bots, or workers           |
| `mili`        | 512 Mi | 1.6  | 5 G  | **Minimum size** for `rabbit0` with management UI (`3-management`) |
| `santi`       |  1 Gi  |  2   | 10 G | Extra headroom for `rabbit0` under active queues and growing load  |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([python-rabbit.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python-rabbit.conhos.yml))

Save this file to the root of your project, replace the credentials and connection settings if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/python-rabbit" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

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
      - RABBITMQ_DEFAULT_USER=user # Set your RabbitMQ username
      - RABBITMQ_DEFAULT_PASS=password # Set your own password
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/python-rabbit # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
      - RABBIT_HOST=python-rabbit-rabbit0
      - RABBIT_PORT=5672
      - RABBIT_USER=user # Must match RABBITMQ_DEFAULT_USER
      - RABBIT_PASSWORD=password # Must match RABBITMQ_DEFAULT_PASS
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a database or a cache for your Python service? Check out these examples:

- [Python](./HostingPython.md) — Standalone Python application config without additional services.
- [Python + PostgreSQL](./HostingPythonPostgres.md) — Classic stack for FastAPI, Django, and Flask with a persistent database volume.
- [Python + Redis](./HostingPythonRedis.md) — Fast caching, session storage, and task broker for Celery / RQ.
