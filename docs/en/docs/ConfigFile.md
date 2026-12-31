# Project configuration file

The project configuration file is a mandatory file that is used to configure the services of the project, it must be located in the root of the project and its contents must comply with strict rules, which are described below.

> If your project is in a Git repository, you can customize the configuration file directly from the browser.

> To automatically create a basic configuration file, you can refer to [Project Initialization](./GettingStarted.md#init)

## Example configuration file [![anchor](https://conhos.ru/images/icons/link.svg)](#config-file-ex)

```yml
name: name-of-project # Project name
services:
  node1:
  image: docker.io/node:latest # Node.js runtime
  size: mili # Service size (affects price)
  active: true # [OPTIONAL] Service started [true]
  pwd: examples/postgres # [OPTIONAL] Path to the working folder (files and folders from this path will be uploaded to the cloud)
  working_dir: /home/conhos # [OPTIONAL] Working directory inside the container
  pull_policy: missing # [OPTIONAL] Image pull policy
  configs: # [OPTIONAL] Upload additional files to the container <file name | global config name>:<path inside the container>
    - local:/path
  entrypoint: ['install-extensions.sh'] # [OPTIONAL] Scripts to run when creating the container
  exclude: # [OPTIONAL] Exclude files and folders (path relative to root "pwd")
    - tmp
    - node_modules
  command: npm i && npm run start # Command to start the container
  init_containers: # [OPTIONAL] Services that must start before this service
    - builder
  volumes: # [OPTIONAL] Persistent volumes
    - mysql:/var/lib/mysql
  git: # [OPTIONAL] Download files from Git
    url: https://github.com/user/repository.git
    branch: master
  domains: # [OPTIONAL] Custom domains
    '3000': example.ru
  ports: # [OPTIONAL] List of external ports
    - port: 3000
      type: proxy
  deploy: # [OPTIONAL] Deployment options
    replicas: 2 # [OPTIONAL] Number of replicas (each replica is billed as a separate unit)
    storage: 1.0 # [OPTIONAL] Additional disk space in GB
    restart: always # [OPTIONAL] Restart policy for deploy
    update_config: # [OPTIONAL] Update options
      parallelism: 1 # [OPTIONAL] Number of simultaneously updated replicas
      delay: 3s # [OPTIONAL] Delay after updating a replica before updating the next one
  environment: # [OPTIONAL] Environment variables
    - PORT=3000
```

## Top level configuration file fields [![anchor](https://conhos.ru/images/icons/link.svg)](#top-level-props)

### Project name [![anchor](https://conhos.ru/images/icons/link.svg)](#project-name)

Cloud Project ID

```yml
name: my-awesome-project
```

**You strictly need to ensure that this field is unique between different projects, otherwise one of your projects will overwrite another project in the cloud.**

### Defining a Global Config [![anchor](https://conhos.ru/images/icons/link.svg)](#configs)

Declaring files and their contents directly within the configuration file.
This is used to inject files into a container via the [service configuration](#service-configs) mechanism.

```yml
# Optional
configs:
config.sh: # Name of the config
content: | # Mandatory field containing multi-line content
  #! /bin/sh
  # Multi-line file
```

Usage example:

```yml
configs:
  - config.sh:/config.sh # The file 'config.sh' will be mounted at the root of the file system
```

> If a file with the same name (e.g., `config.sh`) exists in the current working directory (`pwd`), the global config will take precedence.

### Services [![anchor](https://conhos.ru/images/icons/link.svg)](#services)

List of services that are necessary for the operation of the project application

```yml
services:
  # Unique service name
  node0:
    # ...Service configuration fields
```

For more information about services, see [Service configuration fields](./ConfigFile.md#service-level-props)

## Service configuration fields [![anchor](https://conhos.ru/images/icons/link.svg)](#service-level-props)

The top-level field **services** must have a root field with an arbitrary unique name and a nested list of required and optional fields.

### Service Image [![anchor](https://conhos.ru/images/icons/link.svg)](#service-image)

The image of the operating system and the list of installed service dependencies depend on this

```yml
image: docker.io/node:latest
```

Supported image registries: 'docker.io' | 'conhos.ru'

### Custom container [![anchor](https://conhos.ru/images/icons/link.svg)](#service-custom-image)

```yml
image: conhos.ru/my-image:latest
```

> To use this option, you must first build a custom image and push it to our registry using the command `conhos registry build -n my-image`

### Service size [![anchor](https://conhos.ru/images/icons/link.svg)](#service-size)

The allocation of cloud server resources for the operation of a specific service depends on this

> This parameter affects the price. See the price table on the [home page](/#price)

```yml
size: mili
```

Supported size types: _'pico' | 'nano' | 'micro' | 'mili' | 'santi' | 'deci' | 'deca' | 'hecto' | 'kilo'_

### Active service [![anchor](https://conhos.ru/images/icons/link.svg)](#service-active)

If **false** is specified, the service will be removed from the cloud

```yml
# Optional, by default true
active: true
```

### Starting command [![anchor](https://conhos.ru/images/icons/link.svg)](#service-command)

The command executed when the service starts. Should contain installation and build commands before running the program if necessary.

```yml
command: npm i && npm run start
```

### Ports [![anchor](https://conhos.ru/images/icons/link.svg)](#service-ports)

Ports that must be forwarded for public services to the outside; for each port, a separate network address will be used on ports 80 and 443.

> `ports` specifies that the port should be exposed to the Internet via the domain name, otherwise the service can only be accessed via [Internal Links](./ConfigFile.md#internal-links) for other services in the project.

[**More about ports**](./Ports.md)

### Deployment [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy)

Configuring horizontal scaling of the service

```yml
# Optional
deploy:
  replicas: 2
  storage: 1.0
  update_config:
    parallelism: 1
    delay: 3s
```

### Replicas [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy-replicas)

The number of service instances (containers) that will respond via the load balancer.

```yml
deploy:
  # Optional
  replicas: 2
```

### Additional disk space [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy-storage)

Number of gigabytes of additional disk space of the service

> Currently, it is possible to connect a volume that is no more than the disk space according to the service tariff, see [tariff table](/#price)

```yml
deploy:
  # Optional
  storage: 1.5
```

#### Update configuration [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy-update-config)

Service update policy settings.

##### Parallelism [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy-update-config-parallelism)

Sets the number of simultaneously restarted service replicas during update and restart.

```yml
deploy:
  # Optional
  update_config:
    parallelism: 1
```

##### Delay [![anchor](https://conhos.ru/images/icons/link.svg)](#service-deploy-update-config-delay)

Delay time after restarting a replica before starting the next one.

```yml
deploy:
  # Optional
  update_config:
    delay: 3s
```

### Restart service [![anchor](https://conhos.ru/images/icons/link.svg)](#service-restart)

Sets the automatic service restart policy.

#### Possible values:

- `always` [Default] - Restarts on crash and on `deploy` command if there were changes in `pwd` files
- `on-failure` - Restarts only on crash
  > This value is preferable for services that do not need to be restarted when files change, such as those running on `php-fpm`.
- `no` - never restarts (temporary service)
  > This value is preferable for temporary services. Which can be used, for example, together with [init_containers](#init-containers), to build a project in a more powerful service.

```yml
# Optional
deploy:
  restart: always
```

### Environment Variables [![anchor](https://conhos.ru/images/icons/link.svg)](#service-environment)

An array of environment variables that will be available to processes within the service

> It is supported to use your device's environment variables anywhere in the file, for example: `${PORT}`

```yml
environment:
  - PORT=3000
```

### Startup order [![anchor](https://conhos.ru/images/icons/link.svg)](#init-containers)

Array of service names that must be started before this service.

> This directive functions like [`initContainers` in Kubernetes](https://kubernetes.io/docs/concepts/workloads/pods/init-containers/); it specifies that a service should only be started after the service it depends on has finished executing. [See an example of how a `builder` service runs before a Next.js application starts, using the `init_containers` mechanism](https://github.com/kolserdav/conhos-cli/blob/master/examples/0config/nextjs.conhos.yml).

```yml
init_containers:
  - builder
```

### Downloading files from Git [![anchor](https://conhos.ru/images/icons/link.svg)](#git)

This parameter downloads files from the Git repository and monitors changes in the specified branch, updating the service if necessary.

> **If a private repository is specified, you must configure access rights to private repositories for the Conhos application in your personal account**

> Pay attention to the `pwd` parameter if `git` is present, it will download from the repository only the folder specified in `pwd` and make it the root in the container

```yml
git:
  url: https://github.com/user/repository.git # Repository address
  branch: master # Name of the working branch
  # Optional
  untracked: merge # Merger Policy
```

#### Supported merge policies [![anchor](https://conhos.ru/images/icons/link.svg)](#git-untracked)

In case of changes on disk, `git pull` works according to the following rules:

- `merge`: Default. The service tries to automatically merge with the files from the working branch and update the working branch with local changes. If the merge cannot be done automatically, then the changes on the server are pushed to the new branch, and the service continues working with the files from the working branch.
- `push`: changes on the server are immediately pushed to the new branch, and the service continues working with the files from the working branch.
- `checkout`: local changes on the server are discarded, and the service continues working with the files from the working branch.

### Work folder [![anchor](https://conhos.ru/images/icons/link.svg)](#pwd)

This directory will be uploaded to the cloud and will become the working directory of the service

> If the `git` parameter is specified for the service, the given rule (`pwd`) will point to a directory within the Git project

```yml
# Optional
pwd: ./ # Relative path only
```

### Working directory inside the container [![anchor](https://conhos.ru/images/icons/link.svg)](#service-working-dir)

This directory will serve as the working directory inside the container.

> If the `git` or `pwd` parameter is specified for a service but this setting is omitted, the default path `/home/conhos` will be used. Otherwise, this field is passed to the container as `undefined`, in which case the value defined in the `Dockerfile` will be inherited.

```yml
# Optional
working_dir: /home/conhos # Absolute path only
```

### Image Pull Policy [![anchor](https://conhos.ru/images/icons/link.svg)](#service-pull-policy)

Defines the behavior for pulling a container image from a registry when a container restarts.
Two values ​​are supported:

- `missing` (default): The image will be pulled only if it has not been downloaded previously.
- `always`: The image will be pulled every time the container restarts.

```yml
# Optional
pull_policy: missing
```

### Excludes [![anchor](https://conhos.ru/images/icons/link.svg)](#exclude)

List of child files or folders that should not be uploaded to the cloud

```yml
# Optional
exclude:
  - node_modules
  - dist
  - some/nested
```

### Connecting a config [![anchor](https://conhos.ru/images/icons/link.svg)](#service-configs)

Injecting files into a container:

> This method is only suitable for embedding small files, and is used to overwrite the default configuration files inside the container. To load application files, you need to use [pwd](#pwd)

```yml
# Optional
configs:
  # - <relative from pwd path to the file | global config name>:<absolute path to the file inside the container>
  - examples/mysql/config/my.cnf:/etc/mysql/conf.d/custom.cnf
```

> To connect a volume to the host system, use the [service volumes](#service-volumes) mechanism to save files between changes in the container

### Attaching Volumes [![anchor](https://conhos.ru/images/icons/link.svg)](#service-volumes)

To mount directories from a container onto persistent storage—ensuring data persists across container restarts—use the following method:

> This approach is intended for mounting directories. If you need to mount an individual file, you can use the [configuration injection](#service-configs) mechanism instead.

```yml
# Optional
volumes:
  # - <directory name>:<absolute path to the directory inside the container>
  - mysql:/var/lib/mysql
  # - <service name>:<directory name>:<absolute path to the directory inside the container>
  - mysql0:mysql:/var/lib/mysql
```

> The external volume reference `mysql0:mysql:/var/lib/mysql` allows different services within the same project to access the same set of files.

### Entry point [![anchor](https://conhos.ru/images/icons/link.svg)](#entrypoint)

An optional parameter that overrides the default entry point (`ENTRYPOINT`) of a Docker image—similar to the `command` field in Kubernetes or `entrypoint` in Docker Compose.

Use this if you need to execute a custom initialization script (for example, to install additional extensions) before the main process starts, or if you need to replace the image's executable file:

```yaml
# Optional
entrypoint: ['sh', 'install-extensions.sh']
```
