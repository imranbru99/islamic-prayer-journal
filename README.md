# Munajatbook

Munajatbook is a private dua page: the date, the need you named, and whether you raised your hands after the salah.

![List in Munajatbook](docs/screenshots/list.svg)

![Form in Munajatbook](docs/screenshots/form.svg)

![Pocket view of Munajatbook](docs/screenshots/pocket.svg)

Munajatbook is a Islam desk for **Islamic Prayer Journal**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Journal** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Munajatbook, that week is not a banner. You open **Journal** and write **Need** while the date is still true. Munajatbook is a private dua page: the date, the need you named, and whether you raised your hands after the salah.

## How it looks

The three pictures are this product. The list shows saved journal rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Need | `need_name` | string | written by the steward |
| Date | `prayed_on` | date | written by the steward |
| After salah | `after_salah` | bool | written by the steward |
| Hands raised | `hands_raised` | bool | written by the steward |
| Salah | `salah_name` | select | fajr, dhuhr, asr, maghrib, isha |
| Private | `private` | bool | written by the steward |
| Words | `words` | text | written by the steward |

**Need.** On the Journal form this is the string a steward fills for Munajatbook. A saved example from the seeder looks like: Need 1.

**Date.** On the Journal form this is the date a steward fills for Munajatbook. A saved example from the seeder looks like: 2026-12-02.

**After salah.** On the Journal form this is the bool a steward fills for Munajatbook. A saved example from the seeder looks like: yes.

**Hands raised.** On the Journal form this is the bool a steward fills for Munajatbook. A saved example from the seeder looks like: yes.

**Salah.** On the Journal form this is the select a steward fills for Munajatbook. A saved example from the seeder looks like: fajr.

**Private.** On the Journal form this is the bool a steward fills for Munajatbook. A saved example from the seeder looks like: yes.

**Words.** On the Journal form this is the text a steward fills for Munajatbook. A saved example from the seeder looks like: Notes for words on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Need | Date | After salah | Hands raised | Salah | Private | Words |
| --- | --- | --- | --- | --- | --- | --- |
| Need 1 | 2026-12-02 | yes | yes | fajr | yes | Notes for words on record 1. |
| Need 2 | 2026-12-03 | no | no | dhuhr | no | Notes for words on record 2. |
| Need 3 | 2026-12-04 | yes | yes | asr | yes | Notes for words on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Journal can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts journal rows and households.
3. Open **Journal**. Edit a seeded row or create one.
4. Fill Need, Date, After salah, Hands raised, Salah, Private, Words.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Munajatbook does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `dua_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Munajatbook row without overwriting each other’s last note.
- Keep a weekly digest that lists open journal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

