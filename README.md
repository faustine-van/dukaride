# DukaRide (MVP)

Delivery management for small shops, markets and restaurants.
Merchants post delivery jobs, riders claim them, and both see the same status
(Pending, Picked Up, On the Way, Delivered) plus Cash on Delivery (COD) tracking.

Built with plain PHP (mysqli), MySQL, HTML, CSS and JavaScript.

## Live site

**[Open DukaRide online](https://dukaride.infinityfree.io/)**

You can register a Merchant or a Rider account and try it right away.

## Download (no GitHub needed)

**[Download the project ZIP from Google Drive](https://drive.google.com/file/d/1gwFM_pfNstkGa47eiOKK-h8iTsBxG4QW/view?usp=sharing)**

On GitHub you can also click the green **Code** button, then **Download ZIP**.

## How to run on your computer (XAMPP)

1. Unzip the download and copy the project folder into `C:\xampp\htdocs\`.
   Name the folder `dukaride`.
2. In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. Open http://localhost/phpmyadmin, click **Import**, choose `sql/database.sql`, then click **Go**.
4. In the `config` folder, make a copy of `db.example.php` and name the copy `db.php`.
   (If you use XAMPP's default settings, you do not need to change anything inside it.)
5. Open `config/app.php` and check that `BASE_URL` matches the folder name:
   `define('BASE_URL', '/dukaride');`
6. Open http://localhost/dukaride/ in your browser.
7. Register one **Merchant** account and one or more **Rider** accounts, then try it out.

## Folders

- `config/`   settings and database connection
- `includes/` page pieces (header, footer, forms, cards, table)
- `helpers/`  functions: database, auth, validation, jobs, queries
- `merchant/` merchant pages
- `rider/`    rider pages
- `assets/`   css, js and images
- `sql/`      database files (`database.sql` for XAMPP, `database_infinityfree.sql` for online hosting)

## Team rules

- Every PHP file stays under 100 lines. If a file grows, move the logic into `helpers/`.
- Never put real passwords in files that go to GitHub. Database details live in `config/db.php`, which is ignored by Git.