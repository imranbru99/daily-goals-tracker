# Threegoals

Threegoals allows a small set of outcomes for a date, each with a done flag and a miss note.

![List of Daily Goals Tracker records in Threegoals](docs/screenshots/list.svg)

![New Goals form in Threegoals](docs/screenshots/form.svg)

![Pocket view of Threegoals](docs/screenshots/pocket.svg)

Threegoals is the Daily Goals Tracker for a person in Colombo. The only working list in the admin is **Goals**. Records live in `daily_goals`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Threegoals when they need goal written down before the day moves on. Threegoals allows a small set of outcomes for a date, each with a done flag and a miss note. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Goals, and add a row. Each row is one daily goals tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Threegoals screens, not a shared mock. The list shows saved rows. The form shows a new goals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Goal, Date, Met, If missed.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Goal | `goal` | string | free value |
| Date | `for_date` | date | free value |
| Met | `met` | bool | free value |
| If missed | `miss_note` | text | free value |

- **Goal** (`goal`) is the string a person fills when they are working in Threegoals. On the Goals screen it is not optional decoration. Example: Goal 1.
- **Date** (`for_date`) is the date a person fills when they are working in Threegoals. On the Goals screen it is not optional decoration. Example: 2026-12-02.
- **Met** (`met`) is the bool a person fills when they are working in Threegoals. On the Goals screen it is not optional decoration. Example: yes.
- **If missed** (`miss_note`) is the text a person fills when they are working in Threegoals. On the Goals screen it is not optional decoration. Example: Notes for if missed on record 1..

## A worked week

| Goal | Date | Met | If missed |
| --- | --- | --- | --- |
| Goal 1 | 2026-12-02 | yes | Notes for if missed on record 1. |
| Goal 2 | 2026-12-03 | no | Notes for if missed on record 2. |
| Goal 3 | 2026-12-04 | yes | Notes for if missed on record 3. |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many goals rows exist.
3. Open **Goals**.
4. Create a row. Start with **Goal**.
5. Fill Date, Met, If missed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Threegoals does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on daily goals tracker.

## Road ahead

- Export the `daily_goals` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Date** falls due.
- Let two people share one Threegoals login without overwriting each other's last edit.
- Add a quiet weekly email that lists open goals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

