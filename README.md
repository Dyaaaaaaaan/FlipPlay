# FlipPlay

**Discover your next story.** FlipPlay is a media catalog for anime, dramas, manga, and light novels. It pairs a responsive static frontend with a Laravel API, JWT authentication, and role-based tools for users, creators, and admins.

[Open the live site](https://flipplay.netlify.app/) · [Browse the live API catalog](https://divine-vision-production-c52827eb.up.railway.app/api/media)

## Features

| Area | What you can do |
| --- | --- |
| Catalog | Browse, search, and filter titles by category. |
| User | Save titles to a personal collection and track them as **Want to watch**, **Watching**, or **Completed**. |
| Creator Studio | Create, edit, and delete your own titles; upload JPG, PNG, or WEBP covers up to 2 MB. Exact duplicate cover images are rejected, even if renamed. |
| Admin | Review catalog totals and delete the entire catalog, including collection links and uploaded covers. This action requires typing `DELETE ALL` and confirming in the browser. |
| Authentication | Register and sign in with JWT. Public registration creates a `user` account; creator and admin access is assigned separately. |

## Tech stack

- **Frontend:** HTML, JavaScript, and Tailwind CSS
- **Backend:** Laravel 12, PHP 8.3+, and `tymon/jwt-auth`
- **Local database:** SQLite by default; Laravel also supports other configured databases
- **API testing:** Postman collection

## Run locally

Install PHP 8.3 or newer and Composer. Open two PowerShell terminals from the repository root.

### 1. Start the API

In the first terminal:

```powershell
cd api
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate
php artisan jwt:secret
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File | Out-Null }
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

The API is available at `http://127.0.0.1:8000/api`. If Laravel reports that the storage link already exists, continue. Avoid `migrate:fresh` on a database that contains data.

### 2. Start the frontend

In the second terminal:

```powershell
cd src
php -S localhost:5500
```

Open [http://localhost:5500](http://localhost:5500). Keep both terminals running while using the local app.

The frontend automatically uses the local API when opened on `localhost` or `127.0.0.1`. The API base URL is centralized in [`src/api-client.js`](src/api-client.js); it can also be overridden with the `?api=` query parameter or `localStorage` key `flipplay_api_base`.

### Laragon note

Make sure the PHP executable used by PowerShell is PHP 8.3 or newer (`php -v`). If Laragon has multiple PHP versions installed, select a recent version in Laragon or call its `php.exe` by full path.

## Roles

- **User:** Browse the catalog and manage a personal collection.
- **Creator:** Manage titles created by that account in Creator Studio.
- **Admin:** Perform global catalog actions.

The seeder creates sample content and local demo accounts. **Do not run the demo seeder against production.** It uses shared development credentials. If demo accounts were seeded in a deployed environment, change or remove their credentials before sharing the site.

## API documentation

- [Module 6 guide and endpoint list](api/README-MODUL6.md)
- [API README](api/README.md)
- [Postman collection](api/postman/FlipPlay-Modul6.postman_collection.json)

Import the Postman collection to explore the API. Protected endpoints require a JWT bearer token; creator and admin endpoints also check the account role on the server.

## Deployment

The frontend is hosted on Netlify and the API on Railway. For another deployment, configure `APP_URL`, set `CORS_ALLOWED_ORIGINS` to the frontend's exact origin, and point the frontend API base URL at the deployed API. Keep the API's uploaded-cover storage persistent. Avoid wildcard CORS when using JWT authentication.
