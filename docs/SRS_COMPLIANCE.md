# EventEase SRS Compliance

This checklist maps the implementation to the SRS in Project Report 2. It distinguishes implemented controls from deployment claims that require operational evidence.

## Functional requirements

| ID | Status | Implementation evidence |
|---|---|---|
| FR01 | Achieved | Event CRUD, client details, venue, PAX, setup, requests and overlap validation. |
| FR02 | Achieved | BEO PDFs are generated from event/client data without retyping. |
| FR03 | Achieved | Multi-department distribution, timestamp, readiness records and in-app/email delivery. |
| FR04 | Achieved | Seven-day venue calendar and overlapping venue/time prevention. |
| FR05 | Achieved | Deposit, LO, LOU, Partial and Full records with status, received/due dates and updater timestamps; mutation is restricted to Accounts/Admin. |
| FR06 | Achieved | In-app plus configurable SMTP email for assignments, readiness/BEO changes, cancellations, payments, customer requests and overdue payments. Hourly overdue reminders are scheduled. |
| FR07 | Achieved | Daily Forecast, Monthly Revenue by Sales Person and KPI-vs-target PDFs; daily forecast is scheduled and all reports remain available on demand. |
| FR08 | Achieved | Detailed mutation logs plus automatic successful-page READ logs with user, IP, route and timestamp. |
| FR09 | Achieved | Assigned departments acknowledge BEOs and set Confirmed, Need Changes or Ready with remarks. |
| FR10 | Achieved | Server-side role middleware and ownership checks; Sales cannot create/update financial records and Operations cannot edit event pricing. |
| FR11 | Achieved | Authenticated routes, active-account enforcement, session regeneration and hashed passwords. |
| FR12 | Achieved | Customers see only linked events and submit reviewed change requests without directly editing confirmed bookings. |

## Non-functional requirements

| ID | Status | Evidence / operational condition |
|---|---|---|
| NFR01 | Implemented | RBAC; hashed passwords; client identity/contact/address and payment references/notes encrypted using Laravel authenticated encryption. Hash indexes preserve account matching without plaintext lookup. Configure HTTPS in production. |
| NFR02 | Deployment verification required | Stateless Laravel web tier and indexed relational schema support scaling. Run the supplied load-test scenario against production/staging before claiming 100 concurrent users. |
| NFR03 | Implemented, user acceptance required | Consistent Blade/Tailwind navigation by role. Record a timed user-acceptance session to prove the two-hour training threshold. |
| NFR04 | Automated verification required | Keep dashboard under 3 seconds and BEO generation under 5 seconds in staging with representative 500-event data; record results for submission. |
| NFR05 | Partially operational | `/up` health endpoint, daily 02:00 database backup command. 99.5% uptime depends on hosting, scheduler and external monitoring. |
| NFR06 | Implemented | MVC controllers/models, migrations, service-level notifier, named routes and automated tests. |
| NFR07 | Manual verification required | Responsive Tailwind layouts. Execute and record the browser test matrix in Chrome, Firefox, Edge and Safari. |
| NFR08 | Implemented | Foreign keys, validation and transactions for multi-record event/customer registration workflows; MySQL provides ACID storage. |

## Production configuration

1. Configure real SMTP values (`MAIL_MAILER=smtp`, host, port, username, password and sender) in `.env`.
2. Keep `php artisan schedule:run` executing every minute through Windows Task Scheduler or cron.
3. Protect and copy `storage/app/private/backups` to separate storage; periodically test restoration.
4. Set `APP_ENV=production`, `APP_DEBUG=false`, HTTPS and secure session cookies.
5. Run `php artisan test`, the load test and the browser matrix before acceptance.

The application can implement controls, but availability, concurrency and cross-browser claims become fully achieved only after the listed deployment evidence is recorded.
