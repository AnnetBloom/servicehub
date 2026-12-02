

docker compose -f docker/docker-compose.yml ps

***
# подключиться к базе

docker compose -f docker/docker-compose.yml exec postgres psql -U servicehub -d servicehub

or
cd docker

docker compose  exec postgres psql -U servicehub -d servicehub


внутри psql:

\l - список баз данных

postgres    — стандартная база
servicehub  — наша база
template0   — системный шаблон
template1   — системный шаблон

\q - выход из psql


docker compose -f docker/docker-compose.yml config - посмотреть конфиг compose файла

docker compose -f docker/docker-compose.yml build php - построить только сервис php

PostgreSQL доступен на localhost:5432 с  компьютера.

 docker compose exec php bash - в контейнер php

 если ошибка на права:
 docker compose exec php chown -R www-data:www-data storage bootstrap/cache

 Пользователи:

 pavel@gmail.com
 test12345


 docker compose exec redis redis-cli  - Redis

 SCAN 0 MATCH *queues* COUNT 100 - покажет ключи Redis, связанные с очередями.
 SCAN 0
 LLEN laravel-database-queues:default - посмотрим содержимое laravel-database-queues:default

 LRANGE laravel-database-queues:default 0 -1   - посмотреть сам job 

 Queue::connection('redis')->size('default')  - «Сколько сейчас jobs лежит в очереди default?» 

 ****

 php artisan optimize:clear
 php artisan view:cache

***
У меня отдельный Vue 3 + Vite в каталоге frontend/, а Laravel - API-бэкенд

запустила
npm create vite@latest frontend -- --template vue

Теперь:
 Laravel API — http://localhost:8000
Vue — http://localhost:5173 - в отдельной папке frontend

В дальнейшем:
cd /servicehub/frontend
npm run dev

cd frontend
tree src -L 3  - покажет структуру файлов


***

403 — нет разрешения выполнить действие.
422 — данные не прошли валидацию.

Для тестов:

- Создай тестовую базу

docker compose exec postgres psql -U servicehub -d servicehub -c "CREATE DATABASE servicehub_test;"

Измени phpunit.xml

<env name="DB_CONNECTION" value="pgsql"/>
<env name="DB_HOST" value="postgres"/>
<env name="DB_PORT" value="5432"/>
<env name="DB_DATABASE" value="servicehub_test"/>
<env name="DB_USERNAME" value="servicehub"/>
<env name="DB_PASSWORD" value="secret"/>

RefreshDatabase будет выполнять миграции и очищать таблицы. Мы не хотим, чтобы тесты затронули рабочие данные.

- .env → APP_ENV=local — обычная разработка.
- phpunit.xml → APP_ENV=testing — запуск тестов.
- .env.testing → настройки отдельной тестовой базы servicehub_test.
При запуске тестов Laravel использует окружение testing, а не local.