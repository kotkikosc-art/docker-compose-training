# Docker Compose — MySQL и PostgreSQL

Учебное расширение [docker-compose-training](https://github.com/666sempron999/docker-compose-training).
Для запуска нужны Docker Engine, Docker Compose v2. Из каталога проекта в Kali выполните:

```bash
docker compose config -q
docker compose up -d --build
docker compose ps
curl -fsS http://127.0.0.1:8001/
```

Если доступ к Docker требует прав администратора, добавьте sudo перед docker. Сборка требует интернета.
На первом запуске образы загружаются, а базы создают таблицы. Веб-сервис ждёт, пока обе таблицы будут доступны.

- http://127.0.0.1:8001/ — PHP 8.3 и Apache. В одной таблице MySQL выводятся William, Marc и John. Во второй таблице PostgreSQL выводятся Anna, Pavel и Elena. Обе таблицы заполняются через SELECT в www/index.php с помощью PDO.
- http://127.0.0.1:8000/ — phpMyAdmin для MySQL. Учебная учётная запись student, пароль mysql-demo, база myDb. Сервис БД называется db.
- [Образ kotkiko/lab-postgresql:1.0](https://hub.docker.com/r/kotkiko/lab-postgresql) для Linux AMD64 основан на postgres:16-alpine. Dockerfile добавляет init.sql для создания и заполнения таблицы person при первом запуске с пустым томом. Данные записываются в отдельные именованные тома.
- Локальные порты открыты только внутри машины с Docker. Для учебного запуска заданы демонстрационные пароли. Переопределить их до первого запуска можно через MYSQL_PASSWORD и POSTGRES_PASSWORD в окружении оболочки. Не используйте личные пароли.

Проверьте обе таблицы на странице приложения. Для диагностики выполните `docker compose logs --tail=50 www db postgres`. Не публикуйте журналы с паролями.
Остановка без удаления данных — `docker compose down`.

Для локальной сборки образа PostgreSQL из исходников выполните `docker build -t kotkiko/lab-postgresql:1.0 ./postgres` до запуска Compose.
