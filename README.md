# Mutah Demo Accounts

These demo accounts are created by the seeders in `database/seeders/DemoDataSeeder.php` and can be used to log in to the application during testing or demo sessions.

## Admin account

- Username: `admin`
- Email: `admin@mutah.test`
- Password: `Admin@123456`
- Role: `admin`

## Demo user accounts

All demo users use the same password:

- Password: `12345678`

| Full name | Username | Email | Role |
| --- | --- | --- | --- |
| أحمد سالم | `ahmed_salem` | `ahmed@demo.com` | user |
| محمد النجار | `mohammed_n` | `mohammed@demo.com` | user |
| محمود المدهون | `mahmoud_m` | `mahmoud@demo.com` | user |
| خالد أبو العوف | `khaled_a` | `khaled@demo.com` | user |
| عمر رضوان | `omar_r` | `omar@demo.com` | user |

## Login details

The login field accepts either:

- username
- email

Examples:

- `admin` or `admin@mutah.test`
- `ahmed_salem` or `ahmed@demo.com`

## Example API login request

```json
{
  "login": "admin",
  "password": "Admin@123456"
}
```

Or with email:

```json
{
  "login": "admin@mutah.test",
  "password": "Admin@123456"
}
```

## Notes

- These accounts are intended for local/demo usage.
- The admin account is created with `role = admin`.
- The hosted API can be tested using the same credentials after the database is seeded.
