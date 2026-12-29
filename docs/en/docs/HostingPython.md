# Python Container Hosting: Ready-to-use YAML Config (Starting at 128 MB RAM)

Deploy a **Python** application directly from a Git repository using a single declarative configuration file. Instead of manually configuring servers, virtual environments, and reverse proxies, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to your actual workload.

---

## About the Stack: Python and Git Deployment

- **Python** — A versatile language for web services, REST APIs (FastAPI, Flask, Django), bots, background workers, and automation.
- **Isolated Startup Environment** — The start command creates a virtual environment (`.venv`), installs dependencies from `requirements.txt`, and launches `main.py`.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/python`, and exposes port `3000` through the built-in proxy with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `python0` allocates the exact CPU, RAM, and disk your service needs.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up if dependency installs or traffic need more headroom, or scale it down for lightweight scripts.
- **Monorepo-friendly paths** — The `pwd` parameter lets you deploy a specific subdirectory from a larger Git repository.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                      |
| :------------ | :----: | :--: | :--: | :---------------------------------------------------- |
| `pico`        | 64 Mi  | 0.2  | 1 G  | Minimal webhooks or lightweight scripts               |
| `nano`        | 128 Mi | 0.4  | 2 G  | Small APIs, bots, and microservices at launch         |
| `micro`       | 256 Mi | 0.8  | 3 G  | Services with heavier dependencies or growing traffic |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([python.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/python.conhos.yml))

Save this file to the root of your project, update the repository URL and directory if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/python" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: python
services:
  python0:
    image: docker.io/python
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/python # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: python -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt && python main.py
    environment:
      - PORT=3000
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a database or another runtime? Check out these examples:

- [Python + PostgreSQL](./HostingPythonPostgres.md) — Classic stack for FastAPI, Django, and Flask with a persistent database volume.
- [Python + Redis](./HostingPythonRedis.md) — Fast caching, session storage, and task broker for Celery / RQ.
- [Python + RabbitMQ](./HostingPythonRabbitmq.md) — Reliable message queue for asynchronous workers and microservices.
