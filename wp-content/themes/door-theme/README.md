## Требования
- **PHP:** 8.2
- **База данных:** MySQL
- **WordPress:** последняя версия

## Установка
1. Склонируйте репозиторий в папку где разместите ядро wp.
2. В корне темы wp-content\themes\door-theme выполните:
   ```bash
   yarn install
   yarn dev    # режим разработки (watch + source maps)
   # или
   yarn build  # продакшен-сборка (минифицированный CSS)


3. Активируйте тему в админке WordPress: **Внешний вид → Темы**.

## Где писать стили

* **Исходники SCSS:** `assets/scss/`
  * **Точка входа:** `assets/scss/main.scss`
  * **Компоненты:** `assets/scss/components/` (например, `header`, `footer`)
  * **Переменные/миксины:** `assets/scss/_variables.scss`, `assets/scss/_mixins.scss`
* **Собранный CSS:** `assets/css/main.css` (подключается в `functions.php` автоматически)
