# Certificate Generator — Setup Guide

## Requirements
- PHP 8.1+
- Composer
- ext-zip, ext-curl enabled

## Installation

```bash
# 1. Upload this entire folder to your subdomain (e.g. certs.idesignawards.com)
# 2. Install dependencies
composer install

# 3. Set permissions
chmod 755 output/ tmp/
```

## Configuration

Edit `config/config.php`:
- Change `ADMIN_PASSWORD` to something secure.
- API endpoints are already set correctly for all competitions.
- Prize hierarchy order can be adjusted per competition if Laurent provides an updated order.

## CSV Format

The uploaded CSV must have these columns (header names are flexible):

| Column      | Accepted header names                          |
|-------------|------------------------------------------------|
| Name        | `name`, `full name`, `fullname`                |
| Email       | `email`, `e-mail`, `email address`             |
| Entry IDs   | `entry id`, `entry_id`, `entries`              |

Multiple entry IDs per attendee: separate with comma or semicolon in the same cell.

**Example:**
```
Name,Email,Entry ID
Alice Smith,alice@example.com,7354628
Bob Jones,bob@example.com,"8821001,9012445"
```

## WordPress Template Path

In the UI, enter the **absolute server path** to the folder containing your `.php` certificate templates (e.g. `IDA-gold-certificate.php`, `opal-winner.php`, etc.).

This is the same folder your existing `index.php` lives in.

The standalone app reuses these templates exactly — fonts are loaded from mPDF's built-in font library (no custom font folder needed).

## Outputs (inside the downloaded ZIP)

| File                    | Description                             |
|-------------------------|-----------------------------------------|
| `reception_list.pdf`    | Alphabetical attendee check-in list     |
| `stage_call_list.pdf`   | MC call order with all prizes per person|
| `NNN_Surname_First_Prize_Category.pdf` | Individual certificates |

`NNN` is a zero-padded sequence number that matches the stage call order.
A small grey number is printed in the top-right corner of each certificate so
the stack can be sorted by hand before the ceremony.

## Adding New Competitions

1. Add the API endpoint to `COMPETITION_APIS` in `config/config.php`.
2. Add the prize hierarchy array to `PRIZE_HIERARCHY`.
3. Add the prize → template mapping to `CERTIFICATE_TEMPLATES`.

That's it — no code changes elsewhere.
