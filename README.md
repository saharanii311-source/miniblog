# Mini Blog Kampus

Portal berita dan blog berbasis Laravel 12: artikel, kategori, pencarian, serta peran admin dan penulis.

## Cara Menjalankan
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Akun Demo (hanya untuk lokal)
- Admin: admin@battle.com / password
- Penulis: budi@battle.com / password
