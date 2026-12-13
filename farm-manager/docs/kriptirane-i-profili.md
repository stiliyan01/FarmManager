# Криптиране на личните данни

## Какво се криптира

Ползва се вграденото криптиране на Laravel – `encrypted` cast в моделите (AES-256-CBC с ключа `APP_KEY` от `.env`).

| Таблица       | Колона  | Как е записана в базата  |
|---------------|---------|--------------------------|
| `users`       | `name`  | криптирана               |
| `users`       | `email` | криптирана               |
| `users`       | `phone` | криптирана               |
| `invitations` | `email` | криптирана               |

В базата стойностите изглеждат като `eyJpdiI6...`. В приложението се разшифроват автоматично при четене и се криптират при запис, така че кодът продължава да работи с `$user->name`, `$user->email` и т.н.

## Как работи търсенето по имейл

Криптирането на Laravel дава различен резултат всеки път, затова `WHERE email = ...` вече не може да намери потребител. За целта до имейла има колона **`email_hash`** – HMAC-SHA256 от имейла (с малки букви), изчислен с `APP_KEY`. Хешът не може да се върне обратно до имейла.

- `email_hash` се попълва автоматично при запис (`User::booted()` и `Invitation::booted()`).
- Търсене: `User::withEmail('x@y.bg')->first()`.
- Входът, забравената парола и потвърждаването на паролата търсят по `email_hash`.
- Уникалността на имейла се проверява с правилото `App\Rules\UniqueEmail` (вместо `unique:users,email`).
- Токените в `password_reset_tokens` също се пазят по хеша, а не по имейла.

Понеже имената са криптирани, списъкът с потребители и списъкът с ветеринари се търсят и сортират в PHP, след като се заредят.

## Важно

- **Не сменяйте `APP_KEY`.** Ако ключът се смени или изгуби, всички имена, имейли и телефони стават нечетими и никой не може да влезе. Пазете копие от `.env` на сигурно място.
- `.env` не е в git, значи ключът не се качва в репото.

## Променени файлове

- `database/migrations/2026_12_13_100000_encrypt_personal_data.php` – колоните стават `text`, добавя се `email_hash`.
- `app/Support/EmailHash.php` – изчислява хеша.
- `app/Rules/UniqueEmail.php` – проверка за свободен имейл.
- `app/Models/User.php`, `app/Models/Invitation.php` – `encrypted` casts и попълване на `email_hash`.
- `app/Http/Requests/Auth/LoginRequest.php`, `Auth/PasswordResetLinkController.php`, `Auth/NewPasswordController.php`, `Auth/ConfirmablePasswordController.php`, `Providers/AppServiceProvider.php` – вход и смяна на парола.
- `RegisteredUserController.php`, `ProfileUpdateRequest.php`, `StoreUserRequest.php`, `UpdateUserRequest.php` – проверка за уникален имейл.
- `UserController.php`, `FarmController.php`, `AcceptInvitationController.php` – търсене и сортиране.
- Сийдърите и тестовете – `User::withEmail(...)` вместо `User::where('email', ...)`.

## Как беше налята базата наново

```bash
php artisan migrate:refresh --seed   # rollback на всичко, после migrate и seed
```

---

## Профили за вход

Адрес: `http://localhost` (или адресът, на който Laragon пуска проекта).
**Паролата за всички профили е: `password`**

| Роля                    | Име                 | Имейл (потребител)     | Парола     |
|-------------------------|---------------------|------------------------|------------|
| Администратор           | Администратор       | admin@stado.test       | password   |
| Регистратор (ОДБХ Шумен)| Петя Николова       | registrar@stado.test   | password   |
| Инспектор (ОДБХ Шумен)  | Георги Стоянов      | inspector@stado.test   | password   |
| Ветеринар               | д-р Иван Петров     | vet@stado.test         | password   |
| Ветеринар               | д-р Мария Димитрова | vet2@stado.test        | password   |
| Ветеринар               | д-р Калин Тодоров   | vet3@stado.test        | password   |
| Собственик              | Стоян Иванов        | owner@stado.test       | password   |
| Собственик              | Елена Георгиева     | owner2@stado.test      | password   |
| Собственик              | Николай Василев     | owner3@stado.test      | password   |
| Собственик              | Димитър Колев       | owner4@stado.test      | password   |
| Собственик              | Мария Петкова       | owner5@stado.test      | password   |
| Собственик              | Георги Атанасов     | owner6@stado.test      | password   |
| Собственик              | Иванка Тодорова     | owner7@stado.test      | password   |
| Собственик              | Петър Стефанов      | owner8@stado.test      | password   |
| Собственик              | Росица Илиева       | owner9@stado.test      | password   |

Висящи покани (още нямат профил – регистрират се през линка в поканата):

- nov.sobstvenik@example.com – Ферма Смядово
- venets.ferma@example.com – Ферма Венец
