# Стек мониторинга Nginx — тестовое задание

## Структура репозитория

```
.
├── ansible
│   ├── group_vars
│   │   └── all.yml
│   ├── inventory
│   │   └── hosts.yml
│   ├── roles
│   │   ├── common
│   │   │   └── tasks
│   │   │       └── main.yml
│   │   ├── compose
│   │   │   └── tasks
│   │   │       └── main.yml
│   │   ├── copy_files
│   │   │   ├── tasks
│   │   │   │   └── main.yml
│   │   │   ├── templates
│   │   │   │   ├── env.j2
│   │   │   │   ├── fluentd_conf.j2
│   │   │   │   ├── init_sql.j2
│   │   │   │   └── mysql_exporter_cnf.j2
│   │   │   └── vars
│   │   │       └── main.yml
│   │   ├── directories
│   │   │   └── tasks
│   │   │       └── main.yml
│   │   └── docker
│   │       └── tasks
│   │           └── main.yml
│   └── site.yml
├── config
│   ├── grafana
│   │   ├── dashboards
│   │   │   ├── cadvisorexporter.json
│   │   │   ├── infrastructure.json
│   │   │   ├── logs.json
│   │   │   ├── mysql.json
│   │   │   └── nodeexporterfull.json
│   │   └── provisioning
│   │       ├── dashboards
│   │       │   └── dashboards.yaml
│   │       └── datasources
│   │           └── datasources.yaml
│   ├── nginx
│   │   ├── conf.d
│   │   │   ├── first.tst.conf
│   │   │   ├── grafana.tst.conf
│   │   │   ├── prometheus.tst.conf
│   │   │   └── second.tst.conf
│   │   ├── GeoLite2-Country.mmdb
│   │   └── nginx.conf
│   ├── php
│   │   └── php-fpm.conf
│   └── prometheus
│       └── prometheus.yml
├── docker
│   ├── fluentd
│   │   └── Dockerfile
│   ├── nginx
│   │   └── Dockerfile
│   └── php
│       └── Dockerfile
├── docker-compose.yml
├── README.md
└── www
    └── html
        ├── first.tst
        │   └── index.php
        └── second.tst
            └── index.php
```
## Архитектура

- **Nginx** (172.20.0.10) — reverse proxy, GeoIP2, JSON access log, FastCGI к PHP-FPM
- **PHP-FPM** (172.20.0.13) — PHP 7.2, собран из исходников на Alpine
- **MySQL** (172.20.0.20) — логи + метрики
- **Prometheus** (172.20.0.30) — сбор метрик
- **Grafana** (172.20.0.31) — визуализация
- **Node Exporter** (172.20.0.40)
- **cAdvisor** (172.20.0.41)
- **Nginx Exporter** (172.20.0.42)
- **MySQL Exporter** (172.20.0.43)
- **Fluentd** (172.20.0.50) — сбор логов Nginx и передача в MySQL

## Развёртывание

1. Указать IP VM в `ansible/inventory/hosts.yml`, указать учетные данные для сервисов в `ansible/group_vars/all.yml`
2. Для доступа к хосту развертывания  нужно либо сгенерировать ssh-ключ, либо использовать пароль.
   генерация и копирование ключа:
   ```
      ssh-keygen -t ed25519 -b 4096
      ssh-copy-id -i ~/.ssh/id_ed25519.pub <username>@<host> 
   ```
   Далее нужно добавить путь до ключа в `ansible/inventory/hosts.yml`
3. Запуск развертывания:
   ```
     ansible-playbook -i inventory ansible/site.yml
   ```
## Проверка

http://first.tst — имя хоста + время выполнения

http://second.tst — имя хоста + время выполнения

http://grafana.tst — Grafana (admin/admin)

http://prometheus.tst — Prometheus