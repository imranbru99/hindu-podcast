# Kathacast

Kathacast queues a katha or a talk, the speaker, the text they opened, and the minute you had reached when you stopped.

![List in Kathacast](docs/screenshots/list.svg)

![Form in Kathacast](docs/screenshots/form.svg)

![Pocket view of Kathacast](docs/screenshots/pocket.svg)

Kathacast is a Hinduism desk for **Hindu Podcast**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Talks** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Kathacast, that week is not a banner. You open **Talks** and write **Talk** while the date is still true. Kathacast queues a katha or a talk, the speaker, the text they opened, and the minute you had reached when you stopped.

## Visuals

The three pictures are this product. The list shows saved talks rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Talk | `talk_title` | string | written by the steward |
| Speaker | `speaker_name` | string | written by the steward |
| Text | `text_name` | string | written by the steward |
| Heard | `heard_on` | date | written by the steward |
| Minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Talk.** On the Talks form this is the string a steward fills for Kathacast. A saved example from the seeder looks like: Talk 1.

**Speaker.** On the Talks form this is the string a steward fills for Kathacast. A saved example from the seeder looks like: Speaker 1.

**Text.** On the Talks form this is the string a steward fills for Kathacast. A saved example from the seeder looks like: Text 1.

**Heard.** On the Talks form this is the date a steward fills for Kathacast. A saved example from the seeder looks like: 2026-12-02.

**Minute.** On the Talks form this is the int a steward fills for Kathacast. A saved example from the seeder looks like: 3.

**Finished.** On the Talks form this is the bool a steward fills for Kathacast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Talks form this is the text a steward fills for Kathacast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Talk | Speaker | Text | Heard | Minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Talk 1 | Speaker 1 | Text 1 | 2026-12-02 | 3 | yes | Notes for takeaway on record 1. |
| Talk 2 | Speaker 2 | Text 2 | 2026-12-03 | 7 | no | Notes for takeaway on record 2. |
| Talk 3 | Speaker 3 | Text 3 | 2026-12-04 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Talks can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts talks rows and families.
3. Open **Talks**. Edit a seeded row or create one.
4. Fill Talk, Speaker, Text, Heard, Minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Kathacast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `katha_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Speaker** falls due.
- Let two people edit the same Kathacast row without overwriting each other’s last note.
- Keep a weekly digest that lists open talks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

