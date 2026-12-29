# PayHere setup for Airport Parking

The booking form is MODX resource 1, editable through `/manager/` (Home resource content). The manager URL itself is the CMS login, not the public checkout. `php tools/install-payhere.php` patches the form, adds `reserved_slots.payment_choice`, and creates `payhere_payments`. It is safe to rerun. Existing form content is backed up in `core/config/booking-before-payhere-1.json`.

## 1. Set up a sandbox account and public test site

Create a PayHere sandbox account from https://sandbox.payhere.lk/ . In its Integrations section, obtain the Merchant ID, register the domain used to open the booking form, and obtain that domain's Merchant Secret. Sandbox and live credentials are separate.

PayHere must be able to POST to your server. Localhost alone cannot receive notifications. Use a publicly accessible HTTPS staging deployment or a tunnel to your local Apache server. If using a tunnel, use a stable hostname, register that hostname with PayHere, and open the booking form through it. Do not expose the MODX manager or database administration tools unnecessarily.

## 2. Configure server credentials

Copy `core/config/payhere.example.php` to `core/config/payhere.local.php` and fill it in:

```php
<?php
return [
    'merchant_id' => 'YOUR_SANDBOX_MERCHANT_ID',
    'merchant_secret' => 'YOUR_DOMAIN_MERCHANT_SECRET',
    'sandbox' => true,
    'base_url' => 'https://your-public-host/airport',
];
```

Use the actual public application root, without a trailing slash. If the application is at the domain root, omit `/airport`. The local config is ignored by Git. `core/config/.htaccess` denies HTTP access to this directory; preserve that protection in Apache, or add equivalent rules if deploying elsewhere. The secret must never be put into MODX page content or browser JavaScript.

Alternatively configure Apache/PHP environment variables: `PAYHERE_MERCHANT_ID`, `PAYHERE_MERCHANT_SECRET`, `PAYHERE_BASE_URL`, `PAYHERE_SANDBOX`. Set the last variable to the literal string `false` for live mode. Local configuration overrides environment settings. Restart Apache after changing its environment configuration.

## 3. Install on each deployment

Back up the database, deploy the changed PHP files, and run from the project directory:

```powershell
php tools/install-payhere.php
php tools/test-payhere.php
```

The local installation was applied as part of this change. MODX cache is refreshed by the installer. Reload the public booking page at `/airport/`.

## 4. Understand the flow

- **Pay at arrival:** saves the booking as unpaid and keeps the existing invoice flow.
- **Pay now:** opens a new tab from the Reserve Now click, recalculates price on the server including promotions, saves an unpaid booking and a payment order, and submits PayHere checkout in that tab using a server-generated hash. The booking page stays open. There are no extra billing fields: the existing hometown supplies the address/city parameters and country is Sri Lanka. If the browser blocks the tab, the form asks the customer to allow pop-ups before saving a booking.
- **Notification:** `https://your-public-host/airport/api/payhere-notify.php` verifies the signature, merchant, order, amount and currency. Only a verified success settles payment. Duplicate notifications do not add another payment. Chargebacks remove the online amount from the paid balance.
- **Return/cancel:** `assets/includes/payhere-return.php` opens the booking invoice PDF directly using an unguessable token. The invoice shows the selected payment method (Pay now / PayHere or Pay at arrival). This label does not confirm payment; only the verified notification updates payment status in the database.
- **Balances:** successful online payments reduce the remaining receipt balance and cash handover amounts. They are stored separately from cash receipts in `payhere_payments`; this integration does not generate a cash receipt PDF for online payments.

Cancelled and failed checkout attempts leave the booking saved and unpaid. Contact staff to arrange payment; there is no automated retry or booking expiry in this integration. PayHere refunds are not initiated or synchronized by this implementation; reconcile refunds manually before changing balances. No payment has been sent to PayHere during implementation.

## 5. Test before live use

Use the current test cards and scenarios from https://support.payhere.lk/sandbox-and-testing . Test a normal booking and a promotion, Pay at arrival, successful checkout, cancellation, failure, delayed notification and a booking extension after prepayment. Verify the saved reference and exact amount, database status, remaining receipt balance, and cash handover totals. Confirm the callback is publicly reachable without login. Test return-page status after closing checkout and verify refresh does not create another booking.

Automated checks cover signature tampering, amount/currency mismatches, duplicate callbacks, delayed callbacks and chargebacks using rolled-back database changes. A real sandbox checkout still requires merchant credentials and a public callback URL.

## 6. Go live

Get your live PayHere merchant account approved. In the live portal, register the production domain under Integrations and obtain its Merchant Secret. Update the local config to the live Merchant ID and secret, production HTTPS base URL, and `'sandbox' => false`. Start checkout from that registered domain. Run a small real payment and confirm the verified callback and remaining balance before general use. Keep sandbox and live payments in separate databases.

Official protocol reference: https://support.payhere.lk/api-&-mobile-sdk/checkout-api . Use its current status codes, hash rules and domain requirements if troubleshooting. The checkout endpoint is selected automatically: sandbox uses `https://sandbox.payhere.lk/pay/checkout`, live uses `https://www.payhere.lk/pay/checkout`.
