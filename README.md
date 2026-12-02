# Vendorroom

Vendorroom lists what a vendor can see: the order, the vendor, and a visible flag.

![List of Vendor Portal records in Vendorroom](docs/screenshots/list.svg)

![New Vendor portal form in Vendorroom](docs/screenshots/form.svg)

![Pocket view of Vendorroom](docs/screenshots/pocket.svg)

Vendorroom is the Vendor Portal for a person in Montreal. The only working list in the admin is **Vendor portal**. Records live in `vendor_shares`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Vendorroom when they need vendor written down before the day moves on. Vendorroom lists what a vendor can see: the order, the vendor, and a visible flag. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Vendor portal, and add a row. Each row is one vendor portal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Vendorroom screens, not a shared mock. The list shows saved rows. The form shows a new vendor portal entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Vendor, Order, Visible, Updated.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Vendor | `vendor` | string | free value |
| Order | `order_no` | string | free value |
| Visible | `visible` | bool | free value |
| Updated | `updated_on` | date | free value |

- **Vendor** (`vendor`) is the string a person fills when they are working in Vendorroom. On the Vendor portal screen it is not optional decoration. Example: Vendor 1.
- **Order** (`order_no`) is the string a person fills when they are working in Vendorroom. On the Vendor portal screen it is not optional decoration. Example: Order 1.
- **Visible** (`visible`) is the bool a person fills when they are working in Vendorroom. On the Vendor portal screen it is not optional decoration. Example: yes.
- **Updated** (`updated_on`) is the date a person fills when they are working in Vendorroom. On the Vendor portal screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Vendor | Order | Visible | Updated |
| --- | --- | --- | --- |
| Vendor 1 | Order 1 | yes | 2026-12-02 |
| Vendor 2 | Order 2 | no | 2026-12-03 |
| Vendor 3 | Order 3 | yes | 2026-12-04 |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many vendor portal rows exist.
3. Open **Vendor portal**.
4. Create a row. Start with **Vendor**.
5. Fill Order, Visible, Updated.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Vendorroom does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on vendor portal.

## Road ahead

- Export the `vendor_shares` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Order** falls due.
- Let two people share one Vendorroom login without overwriting each other's last edit.
- Add a quiet weekly email that lists open vendor portal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

