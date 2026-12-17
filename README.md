# Livewire: a stray `%` in the query string stops the page from booting

A fresh Laravel 13 app with Livewire 4 (tested on v4.4.13). It reproduces a crash in Livewire's `#[Url]` support when the page URL has a `%` that is not followed by two hex digits, for example `?x=20%off`.

Links like that turn up in the wild. Somebody types `?utm_content=20%off` into a newsletter or an ad, and every visitor who clicks it lands on a page that renders but does not respond.

## What is in the app

- `app/Livewire/Search.php` has one `#[Url]` property, `$x`, and a click counter.
- `app/Livewire/Counter.php` is a plain click counter with no `#[Url]`.
- `resources/views/welcome.blade.php` renders `Search`, then `Counter`, then a plain Alpine `x-data` element.

## Steps

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

1. Open http://127.0.0.1:8000/?x=20%25off (a valid escape). Click each button. Both counters go up and the Alpine section toggles between "Open" and "Closed".
2. Open http://127.0.0.1:8000/?x=20%off (a stray `%`). Open the browser console and click each button again.

## Expected

Both pages behave the same. `$x` shows `20%off` either way, because PHP keeps a malformed escape as it is.

## Actual

On `?x=20%off` the server renders the page and `$x` shows `20%off`, but the console has:

```
Uncaught URIError: URI malformed
    at decodeURIComponent (<anonymous>)
    at fromQueryString (livewire.js)
    at has (livewire.js)
    at track (livewire.js)
    ...
```

Neither button does anything, and the Alpine section still reads "Alpine has not started". Livewire and Alpine stop at the `#[Url]` component, so it and everything after it in the DOM never initialise. Roots that come before it are fine.

Remove `#[Url]` from `Search` and the same URL works.

## Cause

`fromQueryString` in `js/plugins/history/index.js` calls `decodeURIComponent` on every query key and value with no guard. A `#[Url]` property reads the query string while the component initialises, so the `URIError` escapes Livewire's start loop.
