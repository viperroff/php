# AURUM — бронирование премиальных автомобилей

Учебный проект на Laravel: клуб аренды премиальных автомобилей с тёмным editorial-дизайном (шрифтовая пара Fraunces + Inter, бронзовый акцент, без градиентов и «стекляшек»).

## Технологии

- Laravel 12 + Laravel Breeze (blade) — аутентификация
- Livewire 3 — каталог с фильтрами, панель бронирования, checkout, админка
- Spatie Laravel Permission — роли `admin` и `client`
- Tailwind CSS 3 — дизайн-система (цвета ink/surface/line/muted/accent)
- FakePaymentGateway — платёжный шлюз-заглушка: 80% успешных платежей, 20% отказов

## Установка

```bash
composer create-project laravel/laravel aurum
cd aurum

composer require laravel/breeze --dev
php artisan breeze:install blade

composer require livewire/livewire spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

npm install && npm install -D @tailwindcss/forms
```

Затем распакуйте содержимое архива поверх проекта (с заменой файлов) и зарегистрируйте alias middleware `role` в `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
    ]);
})
```

Дальше:

```bash
npm run build
php artisan migrate --seed
php artisan serve
```

## Доступные аккаунты (после миграции с сидером)

| Роль | Email | Пароль |
| --- | --- | --- |
| admin | admin@aurum.ru | password |
| client | client@aurum.ru | password |

## Маршруты

- `/` — главная (editorial-лендинг, избранная тройка автомобилей)
- `/catalog` — каталог с фильтрами по бренду, типу кузова и сортировкой (Livewire)
- `/cars/{car}` — карточка автомобиля и панель бронирования с проверкой пересечения дат
- `/bookings` — мои бронирования (оплатить, отменить, детали)
- `/bookings/{booking}/checkout` — оплата брони: успех с референсом транзакции или отказ с причиной и возможностью повторной попытки
- `/admin` — статистика: выручка, число броней, активные, автомобили, процент отказов платежей, последние брони
- `/admin/cars` — CRUD автомобилей: добавление, редактирование, поиск, переключение «в прокате», удаление

## Как работает бронирование

1. В каталоге фильтры на Livewire, в карточке авто — панель с выбором дат; занятые даты блокируются (проверка пересечения с существующими бронями `awaiting_payment` и `confirmed`).
2. Кнопка «Забронировать» создаёт бронь в статусе `awaiting_payment` и платёж `pending`, затем FakePaymentGateway обрабатывает транзакцию: с вероятностью 80% — успех (бронь становится `confirmed`, у платежа появляется референс `AUR-…`), с вероятностью 20% — отказ с одной из реалистичных причин банка.
3. При отказе в checkout видна причина и попытки, бронь можно оплатить повторно или отменить.
4. Админка считает выручку и процент отказов по реальным платежам из базы.
