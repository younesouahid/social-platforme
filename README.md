# Facebook Laravel

Laravel-based social app with posts, likes, comments, friend requests, direct messages, and notifications.

## Features

- Posts with optional media upload
- Likes and comments with notifications
- Friend requests, accept/reject, and remove
- Direct messages between friends
- User profiles with avatar and bio updates
- Auth, password reset, and email verification (Breeze)

## Tech Stack

- PHP 8.2+, Laravel 12
- Vite + Tailwind CSS + Alpine.js
- MySQL or SQLite

## Local Setup

1. Install dependencies

```bash
composer install
npm install
```

2. Create environment file

```bash
copy .env.example .env
php artisan key:generate
```

3. Configure database in `.env`

Example (SQLite):

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Create the SQLite file if needed:

```bash
type NUL > database\database.sqlite
```

4. Run migrations (and optional seeders)

```bash
php artisan migrate
php artisan db:seed --class=UserSeeder
```

5. Link storage for uploads

```bash
php artisan storage:link
```

## Run the App

```bash
php artisan serve
npm run dev
```

Or use the combined dev script:

```bash
composer run dev
```

## Key Routes

- `/home` - main feed
- `/addfriends` - discover users and send requests
- `/requestfriends` - pending friend requests
- `/messages/{user}` - chat with a friend
- `/profile/{id}` - public profile

## Data Model

Core models: `User`, `Post`, `Comment`, `Like`, `Friendship`, `Message`, `Notification`.

## Tests

```bash
php artisan test
```

## Notes

- Media uploads are stored in `storage/app/public` and served via `public/storage`.
- Notifications are created for likes, comments, friend requests, and messages.
