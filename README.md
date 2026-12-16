# DukaRide (MVP)

Delivery management for small shops, markets and restaurants.
Merchants post delivery jobs, riders claim them, and both see the same status
(Pending, Picked Up, On the Way, Delivered) plus Cash on Delivery (COD) tracking.

Built with plain PHP (mysqli), MySQL, HTML, CSS and JavaScript. No frameworks.

## Live site

**[Open DukaRide online](https://dukaride.infinityfree.io/)**

You can register a Merchant or a Rider account and try it right away.

## Features

**Merchant**
- Create a delivery job: customer name, phone, text address, item description and COD amount.
- Assign the job to a specific rider, or leave it open for **Any available rider**.
- Follow each delivery status from Pending to Delivered.
- Daily summary: deliveries today, COD collected today and pending deliveries.

**Rider**
- Job feed with assigned jobs and open jobs, with the customer phone and address.
- Claim an open job (only one rider can get it).
- Move a job forward: Picked Up, On the Way, Delivered. Then mark COD as collected.
- Earnings summary: completed deliveries, COD collected and COD not yet collected.

## Get the project

**Option A: Download the ZIP (no GitHub needed)**

**[Download the project ZIP from Google Drive](https://drive.google.com/file/d/1gwFM_pfNstkGa47eiOKK-h8iTsBxG4QW/view?usp=sharing)**

You can also open the GitHub page, click the green **Code** button, then **Download ZIP**.
GitHub's ZIP unzips to a folder called `dukaride-main`. Rename it to `dukaride`.

**Option B: Clone with Git**

```powershell
cd C:\xampp\htdocs
git clone https://github.com/YOUR-USERNAME/dukaride.git dukaride
```

The last word, `dukaride`, is the folder name. Keep it, because the app expects it (see step 5 below).

## Requirements

- [XAMPP](https://www.apachefriends.org/) with Apache and MySQL (PHP 7.4 or newer. It was tested on PHP 8.3).
- A web browser.
- An internet connection, because the icons (Font Awesome) load from a CDN.
- [Git](https://git-scm.com/) only if you use Option B.

## How to run on your computer (XAMPP)

1. Put the project folder inside `C:\xampp\htdocs\` and name it `dukaride`.
2. In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin, click **Import**, choose `sql/database.sql`, then click **Go**.
   This creates a database called `duka_plus` with the `users` and `jobs` tables.
4. In the `config` folder, make a copy of `db.example.php` and name the copy `db.php`.
   (If you use XAMPP's default settings, you do not need to change anything inside it.)
5. Open `config/app.php` and check that `BASE_URL` matches the folder name:
   `define('BASE_URL', '/dukaride');`
6. Open http://localhost/dukaride/ in your browser.
7. Register one **Merchant** account and one or more **Rider** accounts, then try it out.

**Quick test:** as the merchant, create a job. As the rider (use a private window to stay
logged in as both), claim the job, press the status buttons, then mark COD collected.

## Folders

- `config/`   settings and database connection
- `includes/` page pieces (header, footer, forms, cards, table)
- `helpers/`  functions: database, auth, validation, jobs, queries
- `merchant/` merchant pages
- `rider/`    rider pages
- `assets/`   css, js and images
- `sql/`      database files (`database.sql` for XAMPP, `database_infinityfree.sql` for online hosting)

## Security notes

- Database queries use prepared statements (protects against SQL injection).
- Passwords are stored hashed with `password_hash()`.
- Everything a user types is escaped before it is shown (protects against XSS).
- Every merchant and rider page checks the logged-in role, and rider updates check that the job belongs to that rider.

## Troubleshooting

| What you see | What to do |
| --- | --- |
| "Could not connect to the database" | Check that MySQL is running, that you imported `sql/database.sql`, and that `config/db.php` exists. |
| Page has no styling or links go to the wrong place | `BASE_URL` in `config/app.php` must match the folder name exactly, for example `/dukaride`. |
| "Not Found" (404) | The folder is not inside `htdocs`, or its name is different from the address you typed. |
| Blank white page | A PHP error is hidden. Temporarily add `ini_set('display_errors', 1);` under `<?php` in `config/app.php`, reload, read the error, then remove the line. |
| Icons are missing | You are offline. Connect to the internet. |
| "Table doesn't exist" | The SQL file was not imported. Repeat step 3. |

## Deploy online (InfinityFree)

1. Create a MySQL database in the InfinityFree control panel and note the host, database name, user and password.
2. In phpMyAdmin, import `sql/database_infinityfree.sql` into that database.
3. On the server copy, put those four details in `config/db.php` and set `BASE_URL` to `''` (empty) in `config/app.php`.
4. Upload the project contents into `htdocs/` so that `index.php` sits directly inside it.

## Working as a team

If you use Git:

```powershell
git pull                         # get the latest changes before you start
git add .
git commit -m "Describe what you changed"
git push
```

If you downloaded the ZIP, send your changed files to the project owner instead of pushing.

Rules:

- Every PHP file stays under 100 lines. If a file grows, move the logic into `helpers/`.
- Never put real passwords in files that go to GitHub. Database details live in `config/db.php`, which is ignored by Git. Share only `config/db.example.php`.
- Pull before you start work, and commit small changes with clear messages.

## Future improvements

- CSRF tokens on forms and a login attempt limit.
- Real-time status updates instead of the 30-second refresh.
- An Unclaim button for riders, and an admin role.
- Notifications by SMS or WhatsApp.

## Team

| Name |
| --- | --- | --- |
| MUHAYEMARIYA Faustine ([@faustine-van](https://github.com/faustine-van)) | 
| Jesca |
| NSHUTI MABANO Dabine |
| TUMUKUNDE Alliance |
| IRADUKUNDA Gemma |
| TUMUKUNDE Alliance |
| IRADUKUNDA Gemma |
| IKIREZI Dorcas |
| Ton Nadege |
|TUYISHIMIRE Jean Claude|
