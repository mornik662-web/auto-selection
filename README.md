## Запуск
```bash
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite
php artisan migrate --seed --seeder=CarSeeder
php artisan storage:link
npm install
npm run dev
php artisan serve
```