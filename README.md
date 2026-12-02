# Auditline

Auditline records who changed what, when, and the before-and-after in one line.

![List of Audit Log records in Auditline](docs/screenshots/list.svg)

![New Audit form in Auditline](docs/screenshots/form.svg)

![Pocket view of Auditline](docs/screenshots/pocket.svg)

Auditline is the Audit Log for a person in Dhaka. The only working list in the admin is **Audit**. Records live in `audit_events`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Auditline when they need who written down before the day moves on. Auditline records who changed what, when, and the before-and-after in one line. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Audit, and add a row. Each row is one audit log entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Auditline screens, not a shared mock. The list shows saved rows. The form shows a new audit entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Who, What, When, Change.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Who | `actor` | string | free value |
| What | `what` | string | free value |
| When | `at` | datetime | free value |
| Change | `change` | text | free value |

- **Who** (`actor`) is the string a person fills when they are working in Auditline. On the Audit screen it is not optional decoration. Example: Who 1.
- **What** (`what`) is the string a person fills when they are working in Auditline. On the Audit screen it is not optional decoration. Example: What 1.
- **When** (`at`) is the datetime a person fills when they are working in Auditline. On the Audit screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Change** (`change`) is the text a person fills when they are working in Auditline. On the Audit screen it is not optional decoration. Example: Notes for change on record 1..

## Sample entries

| Who | What | When | Change |
| --- | --- | --- | --- |
| Who 1 | What 1 | 2026-12-02 07:30 | Notes for change on record 1. |
| Who 2 | What 2 | 2026-12-03 08:30 | Notes for change on record 2. |
| Who 3 | What 3 | 2026-12-04 09:30 | Notes for change on record 3. |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many audit rows exist.
3. Open **Audit**.
4. Create a row. Start with **Who**.
5. Fill What, When, Change.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Auditline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on audit log.

## Later

- Export the `audit_events` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **What** falls due.
- Let two people share one Auditline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open audit rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

