# PHP Hosting in Docker Containers: Ready-to-use YAML Config (Starting at 128 MB RAM)

Deploy a **PHP** application straight from a Git repository inside an isolated **Docker container** using a single declarative configuration file. Instead of wrestling with host-wide FPM pools, extension conflicts, or manual server tweaks, you define infrastructure as code (IaC), pin the exact runtime image, and match resources to real traffic.

---

## About the Stack: PHP in Containers and Git Deployment

- **PHP 8.2.37-FPM on Debian Trixie** — Runs inside its own Docker container (`docker.io/php:8.2.37-fpm-trixie`), keeping PHP versions, extensions, and system packages isolated from neighboring projects.
- **Fine-grained Environment Control** — Containerized execution lets you set `working_dir` (`/home/conhos`), attach volumes and configs, swap images without rebuilding the host, and keep process boundaries strict.
- **Direct Git & FastCGI Integration** — The platform pulls your code from the target repository and branch, checks out `./examples/php`, and proxies port `9000` (`type: php`, `script_filename: /home/conhos$fastcgi_script_name`, `script_index: index.php`) with SSL support.

---

## Flexible Budgeting via a Single Parameter and Dashboard Analytics

Rigid hosting tiers and shared host environments force you to overpay or compromise on isolation. In Conhos, each container is configured on its own:

- **Fine-tune with a single line** — Adjusting `size` on `php1` allocates CPU, RAM, and disk specifically to that PHP container.
- **Data-driven decisions** — Monitor real resource usage in your personal dashboard. Scale `size` up when FPM workers or scripts need more headroom, or scale it down for staging sites.
- **Monorepo-friendly paths** — `pwd` selects the source subdirectory in Git, while `working_dir` controls the working path inside the container.

| Size (`size`) |  RAM   | vCPU | Disk | Typical Use Case                                         |
| :------------ | :----: | :--: | :--: | :------------------------------------------------------- |
| `pico`        | 64 Mi  | 0.2  | 1 G  | Minimal webhooks, stubs, or lightweight scripts          |
| `nano`        | 128 Mi | 0.4  | 2 G  | Lean `php1` container for APIs, landing pages, and tests |
| `micro`       | 256 Mi | 0.8  | 3 G  | Framework apps or higher FPM worker concurrency          |

For a full list of available sizes and their corresponding prices, please visit the [main page](https://conhos.ru#price).

---

## Ready-to-use configuration ([php.conhos.yml](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/php.conhos.yml))

Save this file to the root of your project, adjust the image, repository, or working directory if needed, and deploy. You can also test this configuration in our **online sandbox**:

<a href="https://conhos.ru/sandbox/php" style="padding: 8px 16px; background: #526cfe; color: white; border-radius: 4px; text-decoration: none;">Online Sandbox</a>

```yaml
name: php
services:
  php1:
    size: nano
    image: docker.io/php:8.2.37-fpm-trixie
    git:
      url: https://github.com/kolserdav/conhos-cli.git # Replace with your Git repository URL
      branch: master # Specify your working branch
      untracked: checkout
    pwd: ./examples/php # Path to the app directory inside the repository
    working_dir: /home/conhos # Working directory inside the Docker container
    ports:
      - port: 9000
        type: php
        public: true
        script_filename: /home/conhos$fastcgi_script_name
        script_index: index.php
    deploy:
      restart: on-failure
```

> If you use a private Git repository, grant Conhos access permissions in your dashboard first. To connect a custom domain, see [here](./ConfigFile.md#custom-domain).

---

## Related Configurations

Need a database or another runtime for your web project? Check out these examples:

- [WordPress + MariaDB](./HostingWordpress.md) — Ready-to-use CMS stack with a relational database and persistent volume.
- [Node.js](./HostingNode.md) — Server-side JavaScript container with Git-based deployment.
- [Python](./HostingPython.md) — Isolated Python container runtime for APIs, bots, and workers.
