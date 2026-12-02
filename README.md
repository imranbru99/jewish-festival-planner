# Moedplan

Moedplan plans one festival from candle lighting through the meal, the synagogue, and the guests.

![List in Moedplan](docs/screenshots/list.svg)

![Form in Moedplan](docs/screenshots/form.svg)

![Pocket view of Moedplan](docs/screenshots/pocket.svg)

Moedplan is a Judaism desk for **Jewish Festival Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Festivals** and **Households**.

## December 2026

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Moedplan, that week is not a banner. You open **Festivals** and write **Festival** while the date is still true. Moedplan plans one festival from candle lighting through the meal, the synagogue, and the guests.

## How it looks

The three pictures are this product. The list shows saved festivals rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Festival | `festival_name` | string | written by the steward |
| Starts | `starts_on` | date | written by the steward |
| Candles | `candles` | string | written by the steward |
| Shul | `shul_name` | string | written by the steward |
| Meal | `meal` | string | written by the steward |
| Guests | `guests` | string | written by the steward |
| Ready | `ready` | bool | written by the steward |
| Plan | `plan` | text | written by the steward |

**Festival.** On the Festivals form this is the string a steward fills for Moedplan. A saved example from the seeder looks like: Festival 1.

**Starts.** On the Festivals form this is the date a steward fills for Moedplan. A saved example from the seeder looks like: 2026-12-02.

**Candles.** On the Festivals form this is the string a steward fills for Moedplan. A saved example from the seeder looks like: Candles 1.

**Shul.** On the Festivals form this is the string a steward fills for Moedplan. A saved example from the seeder looks like: Shul 1.

**Meal.** On the Festivals form this is the string a steward fills for Moedplan. A saved example from the seeder looks like: Meal 1.

**Guests.** On the Festivals form this is the string a steward fills for Moedplan. A saved example from the seeder looks like: Guests 1.

**Ready.** On the Festivals form this is the bool a steward fills for Moedplan. A saved example from the seeder looks like: yes.

**Plan.** On the Festivals form this is the text a steward fills for Moedplan. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Festival | Starts | Candles | Shul | Meal | Guests | Ready | Plan |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Festival 1 | 2026-12-02 | Candles 1 | Shul 1 | Meal 1 | Guests 1 | yes | Notes for plan on record 1. |
| Festival 2 | 2026-12-03 | Candles 2 | Shul 2 | Meal 2 | Guests 2 | no | Notes for plan on record 2. |
| Festival 3 | 2026-12-04 | Candles 3 | Shul 3 | Meal 3 | Guests 3 | yes | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Festivals can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts festivals rows and households.
3. Open **Festivals**. Edit a seeded row or create one.
4. Fill Festival, Starts, Candles, Shul, Meal, Guests, Ready, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Moedplan does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `moed_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Starts** falls due.
- Let two people edit the same Moedplan row without overwriting each other’s last note.
- Keep a weekly digest that lists open festivals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

