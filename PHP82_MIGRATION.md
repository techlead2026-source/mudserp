# PHP 5.4 -> PHP 8.2 migration notes (2026-12-19)

Backup of the original (PHP 5.4) code: `C:\xampp\Muds_backup_php54_20261219`
Rollback = copy files back from that folder.

## What was changed

1. **`mysql_compat.php` (new, project root)** - the `mysql_*` extension was removed in PHP 7.
   This file re-implements every `mysql_*` function that the project uses on top of `mysqli`
   (connect, select_db, query, fetch_*, num_rows, real_escape_string, error, insert_id, affected_rows,
   close, free_result, set_charset, ...). It also:
   - turns off mysqli exceptions (`mysqli_report(MYSQLI_REPORT_OFF)`) - PHP 8.1+ throws by default,
     the legacy code expects `false` / `or die()`;
   - defines `php8_count()` = `count()` with PHP 5/7 semantics (`count(null)` = 0, `count(scalar)` = 1).
   It is guarded by `function_exists('mysql_connect')`, so on PHP 5.4 it does nothing (rollback-safe).
   It is loaded via `require_once` at the top of every file that opens a DB connection
   (`mysql_connect`, `new mysqli`, `mysqli_connect`) and of every file that uses `php8_count`.
2. **`count()` / `sizeof()` -> `php8_count()`** in 235 application files (2236 calls). PHP 8 throws a
   TypeError on `count(null|false|string)`. Libraries under `vendor/`, `test/`, razorpay-php,
   sendgrid, phpword were not touched.
3. **mPDF 6.0 (`admin/mpdf`, `user/mpdf`)**: `$str{0}` -> `$str[0]` (450 places), `each()` -> `foreach`,
   PHP4-style constructors (`function mPDF()`) -> `__construct`, `'auto'`+int TypeError guard,
   `break` outside loop in `classes/svg.php`, string->array autovivification in `cssmgr.php`.
4. **PHP4-style constructors -> `__construct`** (PHP 8 no longer treats them as constructors) in
   32 files: mPDF classes, `chat` classes, `dbconfig` (`admin/accounts/ajax/config.php`), razorpay `Request`.
5. **PHPMailer / SMTP** (`class.phpmailer.php`, `class.smtp.php`, `mail_api/*`): `each()` -> `foreach`,
   `preg_replace /e` -> `preg_replace_callback`, magic-quotes version checks.
6. **`online_pay/Crypto.php`** (CCAvenue): `mcrypt` -> `openssl` (AES-128-CBC, same key/IV/padding;
   output verified identical to the old algorithm).
7. Razorpay Requests lib: `implode($arr, $glue)` argument order. ckeditor samples: `get_magic_quotes_gpc()`.
   `support/example-mailhide.php`: short open tags.

## Verified

- `php -l` with PHP 8.2.12 on all 5625 PHP files: **9 files fail, all 9 were already broken before the migration**
  (truncated / unbalanced code, they would not parse on PHP 5.4 either, so they were NOT touched):
  `admin/accounts/ajax/report_creditor.php`, `admin/accounts/ajax/report_recommended_debtor1.php`,
  `admin/support/generate_quote.php`, `admin/support/policy_eligible_ticket_list.php`,
  `admin/support/email_schedule.php` (missing `;`), `admin/lead/lead_new.php`, `admin/lead/report_followup.php`,
  `admin/new_support/lead_whatsapp_chat.php`, `lead_assign.php`.
- `mysql_compat.php` tested against a throw-away MariaDB (connect, query, fetch, errors, escape, close, bad login).
- mPDF (admin and user): multi-page PDF with images, header/footer, CSS, barcode, 120-row table.
- PHPMailer: full MIME message with attachment + inline image + UTF-8 headers.

## NOT verifiable statically - test these flows on the PHP 8.2 server

- Production DB was not reachable from this machine (credentials in `config.php` are rejected by the local
  MySQL), so no real page was executed against real data.
- PHP 8 now throws TypeError for arithmetic on non-numeric strings (`"" + 1`, `"abc" * 2`) and for
  `round("")`, `number_format("")`, `array_sum(null)`, `in_array(x, null)`, `implode(',', null)` and for
  `mysqli_*()` procedural calls with a `false` result. Legacy code that does this on empty DB values will fail
  only when that data is hit at runtime. Turn on logging during testing:
  `error_reporting(E_ALL)` + `log_errors=On` (config.php currently has `error_reporting(0)`), then walk through
  invoices/PDF, salary slips, e-mails, payments (Razorpay/Instamojo/CCAvenue), crons.
- Libraries that are old and were not upgraded (only lint-checked): razorpay-php, swiftmailer, sendgrid, phpword.
- Deprecation notices (dynamic properties, `utf8_encode`, `strftime`, optional-before-required parameters)
  are harmless on 8.2; keep `error_reporting` without `E_DEPRECATED` in production.
- Security: `config.php` files contain plain-text DB passwords. Rotate them and move to env/ignored config.

## Database credentials centralised (2026-12-20)

- **`db_config.php` is now the only file with DB host/user/password/name** (8 profiles, e.g. `mudsborg__gsumer`,
  `goodpickborg__goodpickborg`, `hypatias_chat__root`). Helpers: `db_cred($profile,$field)`,
  `db_connect_legacy($profile[,$die])` (mysql_*), `db_connect_mysqli($profile)` (`new mysqli`),
  `db_connect_mysqli_proc($profile)` (`mysqli_connect`). Any value can be overridden with an env var
  `DB_<PROFILE>_<HOST|USER|PASS|NAME>` (e.g. `DB_MUDSBORG__GSUMER_PASS`), so the password can be taken out of the code.
- 77 files rewritten: inline `$HOST/$USER/$PASS` + `mysql_connect` + `mysql_select_db` blocks, `new mysqli(...)`,
  `mysqli_connect(...)` and the `dbConfig` class now just call the helpers. Root `config.php`, `admin/support/config.php`,
  `user/config.php` etc. load `db_config.php` the same way.
- Different apps use different databases/users (`mudsborg`, `goodpickborg`, `hypatias_chat`, `management`), so each file keeps
  the profile it used before - the effective connection is unchanged. Merging them into one connection would change which
  database a page talks to.
- Old passwords that were left in commented-out code were replaced with `***REDACTED***` (13 files).
- NOT touched: SMS-gateway `$password` values (`partners/*`, `superadmin/*`, `admin/inventory/*`) - they are not DB credentials.
- `new mysqli()` in `ssp.class.php` (datatables example) / PDO example are library demo code.
- The previous commit on GitHub (`aa3af25`) still contains the old passwords in its history -> rotate the DB passwords.
