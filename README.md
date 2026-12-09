# Paidha Main Market Stall Management and Revenue Collection System

A PHP 8+ and MySQL web application based on the uploaded SRS for Paidha Main Market, Paidha Town Council, Zombo District.

## Included modules
- Login, password hashing, sessions, role-based access (administrator, supervisor, collector)
- Vendor registration and search
- Market zones and stall registration
- Stall allocation with protection against duplicate active allocation
- Revenue/payment recording with unique transaction references
- Printable receipt with QR code linked to a database-backed verification URL
- Receipt verification against the stored payment and its status
- Dashboard, date-filtered revenue summaries, payment category summaries and stall occupancy
- Payment reversal that retains the original transaction
- Administrator user management and activity/audit trail
- Receipt branding settings

## Requirements
- PHP 8.0 or newer with PDO MySQL enabled
- MySQL 8.0+ or a compatible MariaDB version
- Apache, Nginx, XAMPP, WAMP or another PHP web server
- Internet access for Bootstrap styling and QR-code JavaScript CDN, or replace CDN links with local copies for offline use

## Installation with XAMPP (Windows)
1. Copy the `paidha_market_system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `sql/schema.sql`. The script creates the `paidha_market` database and tables.
5. Check `config.php`. The default XAMPP MySQL settings are host `127.0.0.1`, database `paidha_market`, user `root`, and an empty password. Change these values if your setup differs.
6. Open `http://localhost/paidha_market_system/setup.php`.
7. Create the first administrator. Use a password with at least 10 characters and store it securely.
8. Sign in at `http://localhost/paidha_market_system/`.
9. **Delete `setup.php` after creating the administrator**, especially before deploying online.
10. Add market zones, stalls, vendors, allocations and then record test payments.

## Role guide
- **Administrator:** all modules, user accounts, audit trail and receipt branding.
- **Supervisor:** vendor/stall/allocation management, payment review and reversal, verification and reports.
- **Field revenue collector:** vendor records, payment recording and receipts. Cannot access user administration, reports, audit trail or payment reversal.

## QR receipt behaviour
The QR code contains a URL/reference for the application's verification endpoint. When scanned on a device that can reach the running application, the system looks up the reference in MySQL and checks whether the transaction exists and is marked `completed`. The QR code itself is not proof of payment. Configure a reachable HTTPS URL before printing receipts for use outside the local computer.

## Important scope notes
- The `mobile_money` payment method is only a record label. No money is collected or verified through a mobile-money or bank provider.
- The starter application displays active rent and recorded rent totals, but it does not calculate legally reliable arrears because due dates, billing cycles, exemptions and payment allocation rules must be defined with the market authority.
- The QR rendering uses a JavaScript CDN. It requires internet access unless the library is downloaded and served locally.
- Review user permissions, backups, HTTPS, server configuration and local council procedures before using real financial data. Use synthetic test data for academic demonstrations.

## Suggested demonstration test cases
1. Log in with the administrator account and create a zone.
2. Register a stall in that zone and a vendor.
3. Allocate the stall to the vendor. Try to allocate the same stall again and confirm the system rejects it.
4. Record a payment and open its receipt.
5. Scan the QR code or enter its reference in **Verify receipt**. Confirm a completed transaction is shown as valid.
6. Reverse a test payment as administrator/supervisor and verify that the same receipt is no longer marked valid.
7. Open reports and compare the total with the payments list for the selected date range.
8. Create a collector account and confirm it cannot access administrator-only modules.

## Troubleshooting
- **Database connection failed:** ensure MySQL is running, `schema.sql` was imported, and credentials in `config.php` are correct.
- **Blank page / PHP error:** check the PHP and Apache error logs; use PHP 8+.
- **No QR image:** confirm the browser can load the QRCode CDN script and that the browser has JavaScript enabled.
- **Cannot log in:** use the account created by `setup.php`; the database intentionally contains no hard-coded default password.
