# Currency Converter API

A small PHP API that converts an amount from one currency to another and stores each conversion in a MySQL database. Exchange rates come from [Fixer](https://fixer.io/).

I built it in March 2021. In December 2026, I came back to it to improve the security, error handling and tests.

**Built with:** PHP, MySQL, Composer, PHPUnit

## Example

Send a `POST` request with JSON to `api/controller/convert.php`:

```json
{
    "src_currency": "DKK",
    "tar_currency": "PKR",
    "amount": 10
}
```

Response:

```json
{ "message": 250.6727853174973 }
```

![A conversion request in Postman](blob/postman_screenshot.jpg)

If something goes wrong, the API returns an `error` message with one of these codes:

| Code | Meaning |
|---|---|
| 400 | A value is missing, invalid or not a supported currency |
| 405 | The request was not a POST request |
| 502 | The exchange rate service or the settings file is not available |
| 503 | The database is not available |

## Set up

You need PHP 7.4 or newer, MySQL, and a free Fixer access key.

1. Put the project in your local server folder, for example `MAMP/htdocs/currency-converter`.
2. Copy `config.example.php` to `config.php`, then add your Fixer key and database details. In MAMP, the MySQL port is often 8889.
3. Create the database and table:
   ```
   php migrations/index.php
   ```
4. Send a request to `http://localhost:[PORT]/currency-converter/api/controller/convert.php`, for example with Postman.

## Run the tests

```
composer install
./vendor/bin/phpunit tests
```

The tests use fixed exchange rates, so they need no internet connection or access key.

## Project structure

| Path | What it does |
|---|---|
| `api/controller/convert.php` | Receives the request and sends the response |
| `api/models/Converter.php` | Checks the input, converts the amount and stores the result |
| `api/models/FixerClient.php` | Gets the exchange rates from Fixer |
| `api/config/` | Loads the settings and connects to the database |
| `migrations/index.php` | Creates the database and table |
| `tests/ConverterTest.php` | Unit tests |

## What I improved in 2026

- **SQL injection:** database queries now use prepared statements.
- **Private settings:** the access key and database password moved to `config.php`, which is not in the repository.
- **Error handling:** wrong input and unavailable services return clear errors.
- **Exact amounts:** the database stores amounts as `DECIMAL` instead of `FLOAT`.
- **Tests:** they no longer depend on the live exchange rate service.

I used AI tools to help with these improvements.

## Limitations

This is a learning project for local use. It has no user accounts or request limits, which a public service would need.
