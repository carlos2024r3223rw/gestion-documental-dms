# Document Management DMS

A portfolio document management app built with Laravel. Authenticated users can upload files, add versions, preview or download previous versions, and follow status changes and activity from a shared workspace.

[Live demo](https://gestion-documental-dms-production.up.railway.app/)

> **Portfolio project:** Use sample documents only. The current application is a demonstration, not a production-ready repository for confidential business records.

## What the app does

- Shows document totals by status and recent documents on the dashboard.
- Creates documents with a title, description, and an initial file upload (maximum 10 MB; PDF, DOCX, XLSX, PNG, or JPG).
- Adds new file versions with a change summary and keeps previous versions available for preview and download.
- Moves documents through draft, pending, approved, and rejected states. Approval and rejection require a reviewer or admin role.
- Records document creation, views, previews, downloads, version uploads, and status changes in an activity log.
- Provides English and Spanish interface selection.
- Includes Laravel authentication, profile management, and a responsive interface.
- Uses seeded demo accounts; public self-registration is disabled. Upload endpoints are rate limited to 10 requests per hour per account and route.

**Access scope:** The current document routes require a signed-in user. They do not enforce per-document confidentiality: authenticated users can list, open, preview, and download documents. Do not upload sensitive files or describe this demo as having document-level access control.

## Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13, Eloquent |
| Interface | Blade, Tailwind CSS, Alpine.js |
| Assets | Vite |
| Database | SQLite by default; Laravel also supports other configured database drivers |
| Deployment | Railway demo |

## Run locally

Requirements: PHP 8.3 or newer with the SQLite extension, Composer, Node.js, and npm.

```bash
git clone https://github.com/carlos2024r3223rw/gestion-documental-dms.git
cd gestion-documental-dms
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm install
```

Start the Laravel server and Vite in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Open the local address printed by `php artisan serve`. The example environment uses SQLite; configure `.env` before migrating if you prefer another supported database. Uploaded documents use Laravel's private local storage.

Run `php artisan migrate --seed` to populate the local demo users. The public demo intentionally shares sample credentials; never reuse them for other services. The database stores document metadata, while files use Laravel's private local storage. On Railway this file storage is ephemeral, so uploaded files may disappear after a restart even when their database records remain.

## Screenshots

| Home | Document list and upload |
| :---: | :---: |
| <img width="1852" height="942" alt="Document Management DMS home dashboard" src="https://github.com/user-attachments/assets/51a39b84-f5c5-42ba-8917-8b8a0974d029" /> | <img width="1685" height="621" alt="Document list with upload option" src="https://github.com/user-attachments/assets/5070f169-814e-4c52-af87-1d763d5d4320" /> |

| Employee dashboard | Activity tracking and supervision |
| :---: | :---: |
| <img width="1857" height="938" alt="Employee dashboard" src="https://github.com/user-attachments/assets/7527d080-b5d2-4047-ac10-231ca0b8d4f2" /> | <img width="1726" height="822" alt="Activity log showing actions by other employees" src="https://github.com/user-attachments/assets/186a3cc9-98ea-4c88-9af8-bd8114b032d8" /> |

## Project map

- `app/Http/Controllers/`: dashboard, document workflow, authentication, and profile controllers.
- `app/Models/`: users, documents, document versions, and activity logs.
- `database/migrations/`: Laravel schema migrations.
- `database/seeders/`: local demonstration users.
- `resources/views/`: Blade pages and components.
- `routes/web.php`: dashboard, documents, language selection, and profile routes.
- `resources/js/` and `resources/css/`: frontend assets.

## Current limitations

The role check applies to approval and rejection, but the application does not provide document-level authorization. Audit entries record actions in the app; they should not be treated as a complete compliance or security audit. Review authentication, authorization, file validation, storage, and deployment settings before adapting this project to real organizational data.

## Author

Carlos Manuel Martínez Lima · [Portfolio](https://www.webcarlos.dev) · [LinkedIn](https://www.linkedin.com/in/carlos-manuel-martinez-lima-ba238a1a9/)
