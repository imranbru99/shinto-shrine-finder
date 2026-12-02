# Jinjashrine

Jinjashrine lists a shrine, the kami enshrined, the city, and whether you have confirmed the visit hours before Hatsumode.

![List in Jinjashrine](docs/screenshots/list.svg)

![Form in Jinjashrine](docs/screenshots/form.svg)

![Pocket view of Jinjashrine](docs/screenshots/pocket.svg)

Jinjashrine is a Shinto desk for **Shinto Shrine Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Shrines** and **Circle**.

## The work this week

Hatsumode, the first shrine visit of the year, comes in the opening days of January 2027. December is the year-end approach to that visit.

In Jinjashrine, that week is not a banner. You open **Shrines** and write **Shrine** while the date is still true. Jinjashrine lists a shrine, the kami enshrined, the city, and whether you have confirmed the visit hours before Hatsumode.

## Screens

The three pictures are this product. The list shows saved shrines rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shrine | `shrine_name` | string | written by the steward |
| Kami | `kami_name` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Hours | `hours_text` | string | written by the steward |
| Checked | `checked_on` | date | written by the steward |
| Visited | `visited` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Shrine.** On the Shrines form this is the string a steward fills for Jinjashrine. A saved example from the seeder looks like: Shrine 1.

**Kami.** On the Shrines form this is the string a steward fills for Jinjashrine. A saved example from the seeder looks like: Kami 1.

**City.** On the Shrines form this is the string a steward fills for Jinjashrine. A saved example from the seeder looks like: City 1.

**Hours.** On the Shrines form this is the string a steward fills for Jinjashrine. A saved example from the seeder looks like: Hours 1.

**Checked.** On the Shrines form this is the date a steward fills for Jinjashrine. A saved example from the seeder looks like: 2026-12-02.

**Visited.** On the Shrines form this is the bool a steward fills for Jinjashrine. A saved example from the seeder looks like: yes.

**Note.** On the Shrines form this is the text a steward fills for Jinjashrine. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Shrine | Kami | City | Hours | Checked | Visited | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Shrine 1 | Kami 1 | City 1 | Hours 1 | 2026-12-02 | yes | Notes for note on record 1. |
| Shrine 2 | Kami 2 | City 2 | Hours 2 | 2026-12-03 | no | Notes for note on record 2. |
| Shrine 3 | Kami 3 | City 3 | Hours 3 | 2026-12-04 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, shrine, a way to reach them, whether they are active, and a short note. Roles for this faith are member, priest, host, student, guest. A record in Shrines can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts shrines rows and circle.
3. Open **Shrines**. Edit a seeded row or create one.
4. Fill Shrine, Kami, City, Hours, Checked, Visited, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Local leaders still set the practice. This desk stores what your community decided.

Jinjashrine does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `jinja_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Kami** falls due.
- Let two people edit the same Jinjashrine row without overwriting each other’s last note.
- Keep a weekly digest that lists open shrines rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

