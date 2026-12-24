# Node.js + MySQL Container Hosting: Ready-to-use YAML Config (Starting at 640 MB RAM)

Deploy a **Node.js** application paired with a **MySQL** database from a Git repository using a single declarative configuration file. Instead of manually wiring servers, network links, and storage volumes, you treat your infrastructure as code (IaC), automate deployments from your target branch, and match resources to actual traffic.

---

## About the Stack: Node.js, MySQL, and Git Deployment

- **Node.js** — A fast, event-driven JavaScript runtime for web servers, REST APIs, microservices, and real-time applications.
- **MySQL** — A widely used relational database management system; configured with a persistent volume (`volumes`) so data survives restarts.
- **Direct Git Integration** — The platform pulls your code from the specified repository and branch, targets the specified subdirectory (`pwd`), and runs `npm i && npm run start`.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — Adjusting `size` on `mysql0` or `node0` allocates CPU, RAM, and disk independently for the database and the application.
- **Data-driven decisions** — Track real resource consumption in your personal dashboard. Scale `size` up when queries or API traffic need more headroom, or scale it down for staging environments.
- **Internal service wiring** — The app connects to MySQL via the internal service hostname (`node-mysql-mysql0`) without exposing the database as a public website.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                           |
| :------------ | :----: | :--: | :--: | :--------------------------------------------------------- |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lightweight `node0` service for APIs or microservices      |
| `micro`       | 256 Mi | 0.8  | 3 G  | Small backend or staging database with moderate load       |
| `mili`        | 512 Mi | 1.6  | 5 G  | Recommended starting size for `mysql0` with index headroom |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([node-mysql.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/node-mysql.conhos.yml))

Save this file to the root of your project, replace the credentials and connection settings if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/node-mysql" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: node-mysql
services:
  mysql0:
    size: mili
    image: docker.io/mysql
    ports:
      - port: 3306
        type: proxy
    volumes:
      - mysql:/var/lib/mysql
    deploy:
      restart: on-failure
    environment:
      - MYSQL_ROOT_PASSWORD=pass # Set your root password
      - MYSQL_USER=user # Set your database username
      - MYSQL_PASSWORD=pass # Set your own password
      - MYSQL_DATABASE=db_name # Specify your database name
  node0:
    image: docker.io/node
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/mysql # Specify the path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: npm i && npm run start
    environment:
      - PORT=3000
      - MYSQL_HOST=node-mysql-mysql0
      - MYSQL_PORT=3306
      - MYSQL_USER=user # Must match MYSQL_USER on mysql0
      - MYSQL_PASSWORD=pass # Must match MYSQL_PASSWORD on mysql0
      - MYSQL_DATABASE=db_name # Must match MYSQL_DATABASE on mysql0
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a different stack or database setup? Check out these examples:

- [Node.js](./HostingNode.md) — Standalone Node.js application config without a separate database.
- [Node.js + PostgreSQL](./HostingNodePostgres.md) — Ready-to-use config with a persistent PostgreSQL database.
- [Node.js + MongoDB](./HostingNodeMongo.md) — Document database setup for flexible JavaScript applications.
