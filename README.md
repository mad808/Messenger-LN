<div align="center">

# 💬 Family Messenger

**A private real-time messenger with groups, stories, gifts and phone-number login, in Turkmen, Russian and English.**

![TypeScript](https://img.shields.io/badge/TypeScript-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Express](https://img.shields.io/badge/Express-5-000000?style=flat-square&logo=express&logoColor=white)
![WebSocket](https://img.shields.io/badge/WebSocket-ws-010101?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PWA](https://img.shields.io/badge/PWA-installable-5A0FC8?style=flat-square&logo=pwa&logoColor=white)

<img src="docs/chat.png" alt="A group chat with a reply and reactions" width="90%">

</div>

## Features

**Chat**
- Private and group conversations
- Replies, emoji reactions, photo, video and file attachments
- Typing indicator, read receipts and online status over WebSocket
- Contacts with nicknames, and blocking

**Stories, gifts and plans**
- Photo and video stories with view tracking and replies
- Star balance and gifts sent inside a chat
- Free, Plus and Pro plans with different file, story and privacy limits
- Crypto payment requests that an admin approves or rejects

**Login and security**
- Password or one-time SMS code, for Turkmenistan phone numbers
- Captcha, rate limiting, CSRF tokens and bcrypt password hashes
- Privacy settings for last seen, online status, read receipts and more

**Admin panel**
- Users, roles and blocking
- Conversations, stories, payments, plans and FAQs
- Broadcast notifications, SMS gateway queue and site settings

<div align="center"><img src="docs/plans.png" alt="Subscription plans page" width="75%"></div>

## Two versions in one repository

| | TypeScript | Laravel |
|---|---|---|
| **Purpose** | Fast demo with live WebSocket chat | Version with a database |
| **Entry point** | `server.ts` | `artisan` |
| **Code** | `src/`, `views/` (EJS) | `app/`, `routes/`, `resources/views/` (Blade) |
| **Data** | In memory, resets on every restart | Migrations and seeders in `database/` |

## Run the TypeScript version

You need Node.js 22 or newer.

```bash
git clone https://github.com/mad808/Messenger-LN.git
cd Messenger-LN
npm install
npm run dev
```

Open `http://localhost:3000` and register with a Turkmenistan number. In development mode the login code is shown on screen, so no SMS gateway is needed.

| Variable | Default | Meaning |
|---|---|---|
| `PORT` | `3000` | Port the server listens on |
| `SESSION_SECRET` | random on each start | Set a long random value to keep sessions valid |
| `APP_ENV` | `local` | Use `production` to stop showing login codes |

## Set up the Laravel version

You need PHP 8.5, Composer and a database.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Set `DB_CONNECTION` in `.env` to your database first. The example value, `memory`, is only for the TypeScript version.

> [!WARNING]
> The seed data contains demo accounts. Change their passwords before putting either version online.

## Author

Made by **Abdyleziz Sopyyev** · [github.com/mad808](https://github.com/mad808) · [Portfolio](https://mad808.github.io)
