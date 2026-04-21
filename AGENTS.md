# AGENTS.md

## Purpose
- This repository is a legacy CodeIgniter 3.1.3 application for SIPRE.
- Main runtime entrypoint: `index.php` at the repository root.
- App code lives in `application/`; framework code lives in `system/`.
- Static assets live mostly in `public/` and `img/`.
- Default route is `Welcome/index` via `application/config/routes.php`.

## Rules From Editor/Assistant Config
- No repository-level Cursor rules were found in `.cursor/rules/`.
- No repository-level `.cursorrules` file was found.
- No Copilot instructions file was found at `.github/copilot-instructions.md`.
- Agents should therefore follow this file plus the existing project conventions.

## High-Level Architecture
- Framework: CodeIgniter `3.1.3` (`system/core/CodeIgniter.php`).
- Language: PHP, primarily procedural CodeIgniter style with legacy controllers, models, helpers, and views.
- Database: PostgreSQL in current config (`application/config/database.php` uses `postgre` on port `5432`).
- Auth/session flow depends on `session` plus helper functions in `application/helpers/main_helper.php`.
- `main_model` is autoloaded as `$this->main` in `application/config/autoload.php`.
- Common helpers autoloaded: `html`, `url`, `language`, `form`, `cookie`, `text`, `main`, `date`.
- Common libraries autoloaded: `database`, `session`, `form_validation`, `breadcrumbs`, `pdf`, `user_agent`.
- Views are server-rendered PHP templates under `application/views/`.
- There is a legacy PostgreSQL utility class at `application/models/ClaseBaseDatos.php` that uses raw `pg_*` calls.

## What To Avoid Touching Lightly
- Do not edit `system/` unless the task explicitly requires framework-level changes.
- Treat `application/libraries/tcpdf/` as vendored third-party code.
- `application/views/index.php` appears to be unrelated Yii bootstrap code; do not assume it is active.

## Local Runtime Commands
- Install PHP dependencies: `composer install`
- Start the app quickly with PHP built-in server: `php -S 0.0.0.0:8000`
- Start the app with Apache: point DocumentRoot at the repository root and enable rewrite rules.
- Set environment explicitly when needed: `CI_ENV=development`
- Writable directories usually needed by the app: `application/cache`, `application/logs`, `img/uploads`, `public/uploads`, `public/files`

## Build Commands
- There is no compiled build step for the PHP application itself.
- There is no root `package.json`; do not assume `npm install` works here.
- Treat asset work as static-file editing unless the task proves a missing frontend toolchain exists elsewhere.

## Lint Commands
- Lint one PHP file: `php -l application/controllers/Items.php`
- Lint another single file: `php -l application/models/Main_model.php`
- Lint all tracked app PHP files on Bash-compatible shells:
  `git ls-files '*.php' ':!system/*' ':!application/libraries/tcpdf/*' | xargs -n1 php -l`
- Exclude `system/` and `application/libraries/tcpdf/` from routine lint passes.

## Test Commands
- There is no active `phpunit.xml` or `application/tests/` directory in the current repository snapshot.
- `composer.json` declares legacy dev dependencies: `phpunit/phpunit` `4.* || 5.*` and `mikey179/vfsStream`.
- Because of that, automated tests are effectively not configured out of the box.

## Single-Test Commands
- If a test suite is added and Composer dev dependencies are installed, run one test file with:
  `vendor/bin/phpunit path/to/Test.php`
- Run one specific test method with:
  `vendor/bin/phpunit --filter testMethodName path/to/Test.php`
- Run tests matching a class or partial method name with:
  `vendor/bin/phpunit --filter ItemsTest`
- If PHPUnit installation fails on modern PHP, use the legacy runtime guidance in the Docker section below.

## Validation Commands That Work Today
- Smoke-check routes by loading `/`, `/proyecto`, `/item`, or `/insumo` in the browser after login.
- Watch PHP logs in `application/logs/`.
- Confirm uploads still work after changes touching `Items` or `Insumo` controllers.

## Docker Guidance For 2026
- Recommended pragmatic runtime in 2026: `php:7.4-apache` for the web container.
- Why PHP 7.4: this codebase is legacy CI3, uses old patterns, and declares PHPUnit 4/5 for dev.
- Do not start with PHP 8.2/8.3 unless you are explicitly doing a compatibility upgrade.
- Required PHP extensions for normal runtime: `pgsql`, `pdo_pgsql`, `mbstring`, `zip`.
- Apache requirements: `mod_rewrite` enabled.
- PHP setting to enable: `short_open_tag=On` because at least one view uses `<?` short tags.
- Mount the repository to `/var/www/html` in the container.
- Expose port `80` from the container to a local port such as `8080`.
- Set `CI_ENV=development` for local debugging.

## Example Docker Commands
- Build the image from a `php:7.4-apache`-based Dockerfile after enabling `rewrite`, `short_open_tag`, and `pgsql` extensions: `docker build -t sipre-ci3 .`
- Run the web container: `docker run --rm -p 8080:80 -e CI_ENV=development -v "$PWD:/var/www/html" sipre-ci3`
- For multi-container local development, prefer `docker compose up --build` with a separate PostgreSQL service.

## Web Server Notes
- `.htaccess` rewrites all non-file and non-directory requests to `index.php/...`.
- `.htaccess` also sets upload and execution limits; Apache with `AllowOverride All` is expected.
- `application/config/config.php` computes `base_url` dynamically from `HTTP_HOST` and `SCRIPT_NAME`.
- That dynamic base URL makes local port mapping easier, but it should still be verified behind proxies.

## Configuration Notes
- `application/config/database.php` is the primary DB connection file.
- The committed README still shows `mysqli`, but the real app config currently uses PostgreSQL.
- `application/config/autoload.php` is authoritative for globally available helpers, libraries, and model aliases.
- `application/config/hooks.php` defines an audit hook, but `application/config/config.php` has `enable_hooks = FALSE`.
- Do not assume hook-based auditing currently runs automatically.

## Code Style: General
- Follow the existing CodeIgniter 3 style before introducing modern framework patterns.
- Keep controllers, models, helpers, and views in their existing directories.
- Preserve Spanish route names, labels, flash messages, and domain terms unless the task says otherwise.
- Preserve current behavior first; many flows are tightly coupled to views and session state.

## Code Style: Imports And Loading
- There are no PHP `use` imports in normal app code; dependencies are usually loaded through `$this->load`.
- Load per-controller dependencies in `__construct()` when they are not already autoloaded.
- Reuse the autoloaded alias `$this->main` for `main_model` where the file already does so.
- Match the existing file’s convention instead of mixing both styles in one edit.

## Code Style: Formatting
- Use PHP opening tags as `<?php`.
- Keep the `defined('BASEPATH') OR exit('No direct script access allowed');` guard in app files.
- Preserve the surrounding indentation style of the file you edit; many files use tabs, some use spaces.
- Keep arrays in legacy `array(...)` form when that is what the file already uses.

## Code Style: Types And Data Shapes
- This codebase is not typed; do not introduce typed properties, union types, or strict modern signatures piecemeal.
- Return CodeIgniter query results in the form already expected by callers: `row()`, `result()`, scalar counts, or arrays.
- When building data for inserts/updates, use associative arrays keyed to DB columns.

## Code Style: Naming
- Controller class names usually start with uppercase letters and extend `CI_Controller`.
- Some filenames and class names are inconsistent in legacy code; do not “fix” naming unless required.
- Database column names, route slugs, and flash messages are mostly Spanish; follow the existing terminology.
- Existing helper functions use lowercase names like `login()`, `mostrar()`, `audit()`, `fecha_view()`.

## Code Style: Database Access
- Prefer existing `main_model` helpers such as `get()`, `getList()`, `getListSelect()`, `insert()`, `update()`, and `delete()`.
- Reuse existing joins and select strings instead of rewriting whole queries unless necessary.
- If you touch `ClaseBaseDatos.php`, remember it bypasses CodeIgniter DB and uses raw PostgreSQL functions.

## Code Style: Validation And Input Handling
- Use `$this->form_validation->set_rules(...)` for form workflows, matching current patterns.
- Read request data through `$this->input->post()` and `$this->input->get()`.
- Keep server-side validation even if the UI already validates input.
- Redirect after successful POST handling; that is the dominant pattern here.

## Code Style: Error Handling
- Existing app code usually handles user-facing errors with `set_flashdata(...)` plus `redirect(...)`.
- Use `show_404()` or existing error controllers only when that matches the current flow.
- Avoid introducing exception-heavy patterns into legacy controllers unless the code already uses them.
- Be careful with fatal behavior such as `die()` in legacy utility code; avoid spreading that pattern further.

## Code Style: Auth, Permissions, And Audit
- Session-based login is central; many controllers expect `$this->session->userdata('usuario')`.
- Several controllers implement `check_permissions()` by comparing the current route against DB-backed permissions.
- Call `audit(...)` where nearby code already audits similar create/update/delete/list actions.

## Code Style: Views And Frontend
- Views are plain PHP templates and often assume controller-prepared arrays like `dropdown_*` and `estado`.
- Do not move business logic into views, but preserve existing helper usage such as `base_url()` and `link_tag()`.
- Keep asset paths rooted under `public/` unless the task is an asset migration.

## Safe Change Strategy For Agents
- Read the whole controller or helper before editing a method inside it; files are often tightly coupled.
- Search for matching logic in sibling controllers before introducing new patterns.
- Prefer surgical fixes over cleanup-driven rewrites.
- If you add tests, document exactly how to run them and update this file.
