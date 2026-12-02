# Pingme

Pingme is a reminder with a when, a short text, and a done flag.

![List of Reminder App records in Pingme](docs/screenshots/list.svg)

![New Pings form in Pingme](docs/screenshots/form.svg)

![Pocket view of Pingme](docs/screenshots/pocket.svg)

Pingme is the Reminder App for a person in Montreal. The only working list in the admin is **Pings**. Records live in `pings`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Pingme when they need when written down before the day moves on. Pingme is a reminder with a when, a short text, and a done flag. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Pings, and add a row. Each row is one reminder app entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Pingme screens, not a shared mock. The list shows saved rows. The form shows a new pings entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: When, Text, Done, Repeat.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| When | `when_at` | datetime | free value |
| Text | `text` | string | free value |
| Done | `done` | bool | free value |
| Repeat | `repeat` | select | once, daily, weekly |

- **When** (`when_at`) is the datetime a person fills when they are working in Pingme. On the Pings screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Text** (`text`) is the string a person fills when they are working in Pingme. On the Pings screen it is not optional decoration. Example: Text 1.
- **Done** (`done`) is the bool a person fills when they are working in Pingme. On the Pings screen it is not optional decoration. Example: yes.
- **Repeat** (`repeat`) is the select a person fills when they are working in Pingme. On the Pings screen it is not optional decoration. Example: once.

## Sample entries

| When | Text | Done | Repeat |
| --- | --- | --- | --- |
| 2026-12-02 07:30 | Text 1 | yes | once |
| 2026-12-03 08:30 | Text 2 | no | daily |
| 2026-12-04 09:30 | Text 3 | yes | weekly |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many pings rows exist.
3. Open **Pings**.
4. Create a row. Start with **When**.
5. Fill Text, Done, Repeat.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Pingme does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on reminder app.

## Later

- Export the `pings` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Text** falls due.
- Let two people share one Pingme login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pings rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

