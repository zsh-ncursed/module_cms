# ModularCMS

Гибкая система управления контентом, построенная на принципе «ядро + модули».

## Установка

1.  **Клонировать репозиторий**
    ```bash
    git clone git@github.com:yourorg/modular-cms.git
    cd modular-cms
    ```

2.  **Установить зависимости**
    ```bash
    composer install
    npm install
    ```

3.  **Настроить окружение**
    Скопируйте `.env.example` в `.env` и настройте переменные окружения, особенно подключение к базе данных.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Выполнить миграции и сиды**
    ```bash
    php artisan migrate --seed
    ```

5.  **Собрать фронтенд-ресурсы**
    ```bash
    npm run dev
    ```

6.  **Запустить локальный сервер**
    ```bash
    php artisan serve
    ```

## Технологический стек

-   **Backend**: PHP 8.2, Laravel 10
-   **Database**: MySQL 5.7+ / MariaDB
-   **Frontend**: Blade, Tailwind CSS, Alpine.js
-   **Package manager**: Composer, npm
-   **CI/CD**: GitHub Actions

## Ключевые принципы

-   **Модульность**: Функционал расширяется через Composer-пакеты.
-   **Простота установки**: CMS легко разворачивается на стандартном виртуальном хостинге.
-   **Открытость**: Ядро и базовые модули могут быть опубликованы под MIT-лицензией.
