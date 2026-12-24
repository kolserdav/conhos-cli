# Node.js Hosting in Containers: Ready-to-use YAML Config (Starting at 128 MB RAM)

Deploy a **Node.js** application directly from a Git repository using a single declarative YAML file. Instead of manually configuring servers, reverse proxies, or process managers, you describe your infrastructure as code (IaC), automate deployments on branch updates, and match resources to your actual traffic.

---

## About the Stack: Node.js and Git-based Deployment

- **Node.js** — A fast, event-driven JavaScript runtime ideal for web servers, REST APIs, microservices, and real-time applications.
- **Direct Git Integration** — The platform pulls your source code from the specified repository and branch, runs the install and start commands (`npm i && npm run start`), and keeps the service synced without manual file uploads.
- **Built-in Reverse Proxy** — Your application port (`3000`) is automatically exposed over HTTP/HTTPS through the platform’s web server with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

A major drawback of traditional hosting is rigid pricing tiers, which often force you to pay for capacity you don’t yet need. With Conhos, each service can be configured independently:

- **Fine-tune with a single line** — By adjusting the `size` parameter for `node0`, you allocate the exact CPU, RAM, and disk resources your app needs.
- **Data-driven decisions** — Monitor real-time resource consumption in your personal dashboard. Scale `size` up when your API or frontend needs more headroom, or scale it down for lightweight bots and staging apps.
- **Targeted monorepo support** — The `pwd` parameter lets you deploy only a specific subdirectory (such as `./hello-world`) from a larger Git repository.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                              |
| :------------ | :----: | :--: | :--: | :------------------------------------------------------------ |
| `pico`        | 64 Mi  | 0.2  | 1 G  | Ultra-lightweight APIs, webhooks, or test apps                |
| `nano`        | 128 Mi | 0.4  | 2 G  | Small Node.js servers and microservices                       |
| `micro`       | 256 Mi | 0.8  | 3 G  | Production apps with moderate traffic or heavier dependencies |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru/en-US/#price).

---

## Ready-to-use configuration ([node.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/node.conhos.yml))

Save this file to the root of your project, update the repository URL and directory if needed, and deploy it. Alternatively, you can test this configuration in our **online sandbox** by clicking the button below:

<a href="https://conhos.ru/en-US/sandbox/node" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: node
services:
  node0:
    image: docker.io/node
    size: nano
    git:
      url: https://github.com/kolserdav/conhos-test-git.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./hello-world # Path to the app directory inside the repository
    ports:
      - port: 3000
        public: true
        type: proxy
    command: npm i && npm run start
    environment:
      - PORT=3000
```

> If you want to use a private Git repository, grant access permissions to Conhos in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a database or a more advanced setup for your Node.js app? Check out these examples:

- [Node.js + PostgreSQL](./HostingNodePostgres.md) — Ready-to-use config with a persistent PostgreSQL database.
- [Node.js + MySQL](./HostingNodeMysql.md) — Classic backend stack with a non-public MySQL service and volumes.
- [Node.js + MongoDB](./HostingNodeMongodb.md) — Document database setup for scalable JavaScript apps.
