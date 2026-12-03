# WEB 250 — asgn13: Bird photographs from an API

This project starts from the completed Assignment 12 tutorial, not a new architecture. Bird and Member CRUD, PDO, Composer, session login, personalized navigation, and role checks remain in place. Only the individual `public/bird.php` page calls the new API. No new database columns or paid service required.

## Setup

1. Place this folder inside `web250` under your MAMP/XAMPP document root. Start Apache and MySQL. Open the project folder in VS Code.
2. Run `composer install` here (not in `public`). Copy `.env.example` to `.env`, or copy your working asgn12 `.env`. Verify the host, port, database and account. Never commit `.env` or passwords.
3. Use your existing compatible birds/members schema. `sql/reference_schema.sql` is a reference; for a new empty test DB select it first in phpMyAdmin, import the schema, and optionally `sql/demo_birds.sql` once. Do not import sample rows into your course database without checking for duplicates.
4. Ensure Apache PHP has `curl`, `pdo_mysql`, and `json` available. `private/photo_cache/` must exist and be writable by PHP (not world-writable). The archive includes `.gitignore` so Git preserves the directory.
5. With your normal port 55000, browse to `http://localhost:55000/web250/asgn13/public/index.php` (replace asgn13 with the folder name, adjust port/path). Sign in with your existing test accounts; session name is now `WEB250_ASGN13`. For a new test DB, register a normal member and separate admin, then promote only the intended account using phpMyAdmin (see schema comments).
6. Follow the assignment tutorial. If a webhost cannot run Composer, install dependencies locally with the host-compatible PHP version and transfer `vendor/` privately. Configure the host's .env separately.

## Safe deployment

Use Apache (MAMP/XAMPP) with private files outside the public document root where possible. With the course's existing `/web250/asgn13/public/` layout, Apache must honor the supplied `.htaccess` restrictions: deny `.env`, `private/` (including cache), and `sql/`; do not use PHP's built-in server with the entire project as its document root. Check denied routes in a browser without exposing real credentials. Never upload sandbox folders, tests, or instructor materials. Keep real `.env`, `vendor/`, and cache contents out of Git. The production webhost needs outbound HTTPS, a working CA certificate bundle, and the PHP cURL extension. Never disable TLS verification.

## API design

One GET to iNaturalist for a scientific name on a detail page, small result limit, exact taxon match, only CC0 or CC BY photos from the documented open-data domain. Credit and original photo/license link appear beside the image. The app stores only photo metadata in a private file cache (24 hours for a hit, 15 minutes for no suitable result, 1 minute for network failure). A shared lock and one-second gate limit requests per installation. No bulk lookup, no API call from the bird list or navigation. The browser retrieves the selected image separately. If missing or unavailable, normal bird details and permissions remain intact. A photo may later be removed; alt text and the source link remain available, and the metadata expires.

## Student README questions (answer before submitting)

1. Why use scientific names and `http_build_query()` instead of concatenating raw input?
  Scientific names are more precise, and spaces and special characters have meaning in URLs so should be encoded.
2. What does `json_decode($body, true)` do, and why is `results` a nested array?
  json_decode($body, true) converts the string into a usable PHP associative aray.
3. Why check the photo license rather than the observation license?
  An observation can have multiple photos of differing licenses.
4. Why use a separate API service and a cache? What is the difference between `api` and `cache` on screen?
  The API is where you initially get the photo from, and information about that photo can be stored in the cache so that it can be more easily found later. The API is external and the cache is internal to your site. It makes no difference where the image is coming from to the user, though.
5. What happens when the external service fails? How did you test that without breaking login or CRUD?
  The rest of the bird information displays fine, and a message informs the user that the photograph is temporarily unavailable. Tested by adding 'BIRD_API_ENABLED=false' to .env.

## Test notes

Record two bird scientific names tested, results/attribution, cache refresh result, fallback result, visitor/member/admin tests, and local + deployed URLs. If live requests are blocked on your host, document the error and show your instructor the offline fixture checks and local live attempt.

Cyanocitta cristata
1. Results/attribution: Photo information: api, (c) Sheila S, some rights reserved (CC BY) (CC-BY)
2. Results/attribution: Photo information: cache, (c) Sheila S, some rights reserved (CC BY) (CC-BY)
3. Photograph temporarily unavailable. Bird information is still available.
4. Visible to all users
5. https://xevpunch.nfshost.com/web250/asgn13/public/bird.php?id=3

Turdus migratorius
1. Results/attribution: Phot information: api, (c) blu1iroi, some rights reserved (CC BY) (CC-BY)
2. Results/attribution: Phot information: cache, (c) blu1iroi, some rights reserved (CC BY) (CC-BY)
3. Photograph temporarily unavailable. Bird information is still available.
4. Visible to all users
5. https://xevpunch.nfshost.com/web250/asgn13/public/bird.php?id=2
