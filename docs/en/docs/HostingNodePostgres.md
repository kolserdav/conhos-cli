# Node.js + PostgreSQL Container Hosting: Ready-to-use YAML Config (Starting at 640 MB RAM)

Deploy a **Node.js** application paired with a **PostgreSQL** database from a Git repository using a single declarative configuration file. Instead of manually wiring servers, network links, and storage volumes, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Node.js, PostgreSQL, and Git Deployment

- **Node.js** — A fast, event-driven JavaScript runtime for web servers, REST APIs, microservices, and real-time applications.
- **PostgreSQL** — A reliable relational database with strong transaction support, rich indexing, and JSONB; configured with a persistent volume (`volumes`) so data survives restarts.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/postgres`, and runs `npm i && npm run start`.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `postgres0` or `node0` allocates CPU, RAM, and disk independently for the database and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up when queries or API traffic need more headroom, or scale it down for staging environments.
- **Internal service wiring** — The app connects to PostgreSQL via the internal service hostname (`node-postgres-postgres0`) without exposing the database as a public website.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                              |
| :------------ | :----: | :--: | :--: | :------------------------------------------------------------ |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `node0` service for APIs or microservices         |
| `micro`       | 256 Mi | 0.8  | 3 G  | Small backend or staging database with moderate load          |
| `mili`        | 512 Mi | 1.6  | 5 G  | Recommended starting size for `postgres0` with index headroom |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([node-postgres.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/node-postgres.conhos.yml))

Save this file to the root of your project, replace the credentials and connection settings if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/node-postgres" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: node-postgres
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
  node0:
    image: docker.io/node
    size: nano
    git:
      url: [https://github.com/kolserdav/conhos-cli.git](https://github.com/kolserdav/conhos-cli.git) # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/postgres # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: npm i && npm run start
    environment:
      - PORT=3000
      - POSTGRES_HOST=node-postgres-postgres0
      - POSTGRES_PORT=5432
      - POSTGRES_USER=user # Must match POSTGRES_USER on postgres0
      - POSTGRES_PASSWORD=pass # Must match POSTGRES_PASSWORD on postgres0
      - POSTGRES_DB=db_name # Must match POSTGRES_DB on postgres0
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a different stack or database setup? Check out these examples:

- [Node.js](./HostingNode.md) — Standalone Node.js application config without a separate database.
- [Node.js + MySQL](./HostingNodeMysql.md) — Classic backend stack with a non-public MySQL service and persistent storage.
- [Node.js + MongoDB](./HostingNodeMongo.md) — Document database setup for flexible JavaScript applications.
