# PHP Blog — Smarty + MySQL

Простой блог на чистом PHP с шаблонизатором Smarty и MySQL.

## Запуск

```bash
docker-compose up -d --build
```

После запуска выполните сидинг базы данных:

```bash
docker-compose exec php php bin/seed.php
