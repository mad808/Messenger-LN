<div align="center">

# 💬 Family Messenger

**A private real-time messenger with groups, stories, gifts and phone-number login, in Turkmen, Russian and English.**

![TypeScript](https://img.shields.io/badge/TypeScript-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Express](https://img.shields.io/badge/Express-5-000000?style=flat-square&logo=express&logoColor=white)
![WebSocket](https://img.shields.io/badge/WebSocket-ws-010101?style=flat-square)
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

## Run it

You need Node.js 22.9 or newer.

```bash
git clone https://github.com/mad808/Messenger-LN.git
cd Messenger-LN
npm install
cp .env.example .env
npm run dev
```

Open `http://localhost:3000` and register with a Turkmenistan number. In development mode the login code is shown on screen, so no SMS gateway is needed.

| Variable | Default | Meaning |
|---|---|---|
| `PORT` | `3000` | Port the server listens on |
| `APP_ENV` | `local` | `production` hides login codes and disables demo passwords |
| `SESSION_SECRET` | random on each start | Long random text that keeps people logged in after a restart |
| `ADMIN_PHONE` | `+99361000000` | Phone number of the admin account |
| `ADMIN_PASSWORD` | random, printed at start | Password of the admin account |

> [!NOTE]
> This is a demo: chats and accounts are kept in memory and reset on every restart. SMS codes wait in the admin panel's gateway queue and are not sent by this app itself.

## Structure

| Path | Contents |
|---|---|
| `server.ts` | Express app, sessions and the WebSocket server |
| `src/realtime.ts` | Presence and live delivery to every open device |
| `src/security.ts` | CSRF, captcha, rate limits and phone checks |
| `src/store.ts` | In-memory data and demo content |
| `src/routes/` | Login, chat and admin routes |
| `views/` | EJS pages |
| `lang/` | Turkmen, Russian and English texts |

An earlier Laravel version with database migrations is kept in the [`laravel`](https://github.com/mad808/Messenger-LN/tree/laravel) branch.

## Author

Made by **Abdyleziz Sopyyev** · [github.com/mad808](https://github.com/mad808) · [Portfolio](https://mad808.github.io)
