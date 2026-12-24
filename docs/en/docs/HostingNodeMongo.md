# Node.js + MongoDB Container Hosting: Ready-to-use YAML Config (Starting at 640 MB RAM)

Deploy a **Node.js** application paired with a **MongoDB** document database from a Git repository using a single declarative configuration file. Instead of manually wiring servers, network links, and storage volumes, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Node.js, MongoDB, and Git Deployment

- **Node.js** — A fast, event-driven JavaScript runtime for web servers, REST APIs, microservices, and real-time applications.
- **MongoDB** — A popular NoSQL database storing data as flexible JSON-like documents; configured with a persistent volume (`volumes`) so data survives restarts.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets `./examples/mongo`, and runs `npm i && npm run start`.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `mongo0` or `node0` allocates CPU, RAM, and disk independently for the database and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up when queries or API traffic need more headroom, or scale it down for staging environments.
- **Internal service wiring** — The app connects to MongoDB via the internal service hostname (`node-mongo-mongo0`) without exposing the database as a public website.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                           |
| :------------ | :----: | :--: | :--: | :--------------------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `node0` service for APIs or microservices      |
| `micro`       | 256 Mi | 0.8  | 3 G  | Small backend or staging database with moderate load       |
| `mili`        | 512 Mi | 1.6  | 5 G  | Recommended starting size for `mongo0` with index headroom |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([node-mongo.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/node-mongo.conhos.yml))

Save this file to the root of your project, replace the credentials and connection settings if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/node-mongo" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: node-mongo
services:
  mongo0:
    image: docker.io/mongo
    size: mili
    environment:
      - MONGO_INITDB_ROOT_USERNAME=user # Set your database username
      - MONGO_INITDB_ROOT_PASSWORD=pass # Set your own password
    ports:
      - port: 27017
        type: proxy
    volumes:
      - mongo:/data/db
    deploy:
      restart: on-failure
  node0:
    image: docker.io/node
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/mongo # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: npm i && npm run start
    environment:
      - PORT=3000
      - MONGO_CONNECT_URL=mongodb://user:pass@node-mongo-mongo0:27017/admin?authSource=admin # Replace user and pass with values from mongo0
      - MONGO_DATABASE=db_name # Specify your database name
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a different stack or a relational database? Check out these examples:

- [Node.js](./HostingNode.md) — Standalone Node.js application config without a separate database.
- [Node.js + PostgreSQL](./HostingNodePostgres.md) — Ready-to-use config with a persistent PostgreSQL database.
- [Node.js + MySQL](./HostingNodeMysql.md) — Classic backend stack with a non-public MySQL service and persistent storage.
