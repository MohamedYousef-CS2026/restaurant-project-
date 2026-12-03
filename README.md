# Tasty Bites Restaurant — final website

Topic: Restaurant and food. Every page is about the restaurant and its
dishes. The table is `dishes` (id, name, category, price, description),
with 5 example dishes: Tomato Soup, Grilled Chicken, Margherita Pizza,
Chocolate Cake, Fresh Orange Juice. Prices are in Egyptian pounds.

## Files

| File | What it does | Spec item |
|---|---|---|
| index.php | Home. Dynamic date with PHP `date()`, anchors, 3 float columns, images | 1, 3, 4, 5, 6 |
| about.php | About the restaurant, lists, show/hide box | 1, 3, 5 |
| menu.php | Menu: display all dishes, `SELECT * FROM dishes` in an HTML table | 1, 5, 10 |
| add.php | Add a dish form: `INSERT INTO dishes ... VALUES ...` | 1, 10 |
| search.php | Search by category and/or description: `SELECT ... WHERE ... OR ...` | 1, 10 |
| update.php | Update a dish in one form: `UPDATE dishes SET ... WHERE id = ...` | 1, 10 |
| update2.php | Update in two steps: show current values, then save new ones | 1, 10 |
| delete.php | Delete a dish by Id: `DELETE FROM dishes WHERE id = ...` | 1, 10 |
| db.php | ONE database connection file (`mysqli_connect`), used by all CRUD pages | 10 |
| database.sql | Setup only: creates the database and dishes table, with 5 example rows | 10 |
| style.css | Shared CSS: float layout, navbar + dropdown, @keyframes animation, hover transition/transform | 7, 8, 9 |
| script.js | Shared JS: welcome prompt, date/time alert | 7 |
| images/ | 3 food images with alt text naming the dish | 4 |

Every page also has its OWN small `<style>` block and its OWN small
`<script>` block, both actually used on that page (Spec item 7 — no empty
placeholders). Every file has a comment at the top saying which lecture /
lab / spec item it comes from, so it can be defended in the discussion.

## Colours

A simple warm restaurant palette, flat colours only, Lab 4 style:
cream background (#F5E9D3), off-white pages (#FFFDF5), dark brown text
(#3B2314), brick red headings and buttons (#B3402A), olive green
(#6B7A2A) and warm orange (#E67E22) as accents. No gradients, no neon,
no purple/blue — the colours are meant to look like a student picked
them from the lab material, not generated.

## How to deploy on InfinityFree (free PHP + MySQL host)

1. Create a free account on InfinityFree and create a website (free subdomain).
2. In the control panel, create a MySQL database. Write down the MySQL
   host, database name, username and password it gives you.
3. Open phpMyAdmin, select your database, open the Import tab, upload
   `database.sql` and run it. This creates the `dishes` table + 5 rows.
4. Upload ALL files in this folder to the `htdocs` folder (File Manager
   or FTP). Keep the same structure: `images/` inside the same folder.
5. Open `db.php` on the host and edit the 4 values at the top
   (`$dbhost`, `$dbuser`, `$dbpass`, `$dbname`) to the ones from step 2.
6. Open the site URL. Home must show today's date. Go to Menu —
   the 5 example dishes must appear. Try Add, Search, Update, Delete.
7. Do NOT use 000webhost — it shut down in October 2024. Do NOT use
   GitHub Pages for this site — it is static only and cannot run PHP/MySQL.

## NOT tested live yet

This site has NOT been run on a live server yet — there is no PHP/MySQL
server in this workspace, so the PHP was only syntax-checked here. The
first live test must happen on InfinityFree after the database
credentials are filled in (step 5 above).
