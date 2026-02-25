### Работа с проектом:
1. Клонирование репозитория:
<pre class="language-bash"><code>git@github.com:Forneus348/Raketa-test-task.git</code></pre>
2. Создание бд:
    ```CREATE DATABASE library_db;```
3. Запуск миграций и загрузка библиотек:
  перейдите в корневой папке, запустите команды:
   - <pre class="language-bash"><code>composer install</code></pre>
   - <pre class="language-bash"><code>php migrate.php</code></pre>
4. Запуск проекта:
   В корневой папке пропишите команду: <pre class="language-bash"><code>php -S localhost:8000</code></pre>

### Описание проект
- Проект является RESTful API, написанным на нативном PHP, реализованна авторизация/регистрация с помощью JWT, подключена база данных MySQL, была работа с миграциями;
- ER-диаграмма:
<div style="position: relative; display: inline-block;">
    <img src=".\pictures\er.jpg" alt="Banner" width="100%">
</div>

### Используемые технологии
- PHP 8.2;
- MySQL 8.0;
- Git;
- Postman.