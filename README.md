# Public Holidays

![CI](https://github.com/darisfilovic/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-production-5093b85d.up.railway.app

Shows the public holidays of a country for a chosen year. The page calls our endpoint
`api/holidays.php?country=BA&year=2027`, and the endpoint calls the [Nager.Date](https://date.nager.at/) API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/darisfilovic/web-lab13-holidays/actions/runs/52772269407
