# Country Explorer

![CI](https://github.com/adnanhadzic1/web-lab13-countries/actions/workflows/ci.yml/badge.svg)

**Live:** Add the actual Render or Railway URL after deployment.

Search countries by name and see their capital, population, region and flag. The PHP backend fetches data from the public REST Countries API. The browser only calls our own JSON endpoint; no API key is required.

## Run locally (optional)

```bash
composer install
php -S localhost:8000 -t public
```

Open http://localhost:8000. Run the unit tests with `vendor/bin/phpunit`.

## Endpoints

- `GET /api/countries.php?name=Bosnia` — country search results as JSON.
- `GET /api/health.php` — status and deployed Git commit.

## CI/CD

GitHub Actions installs dependencies, checks PHP syntax and runs PHPUnit on pushes to `main` and pull requests. Tests use mock data, not the public API. The Dockerfile serves only `public/` using PHP 8.3 and the hosting platform's `PORT`.

On Render, set Auto-Deploy to **After CI Checks Pass**. On Railway, enable **Wait for CI**. Verify the live commit through `/api/health.php`.

## Red run (not deployed)

Add the actual failed GitHub Actions run URL here after verifying that the live commit did not change. Restore the correct test and verify the subsequent green deployment.
