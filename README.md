# Monopoly API

Monopoly API is a very basic, read-only API designed for educational purposes. The API is used to retrieve property information from the Monopoly board game.

Monopoly API runs on Laravel 12 and uses a JSON data file. No database is required.

## Setup

Requires PHP 8.4+ and Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Endpoints
All endpoints are read-only and response to a GET request only.

| Path | Description |
| --- | --- |
| `/api/properties` | Returns the next 5 properties or the remaining properties if less than 5. The `offset` attribute can be used to set the starting property. An invalid `offset` or one below `0` will return the first 5 properties. An `offset` larger than the last index will return an empty array.|
| `/api/{property_name}` | Returns the details of a specific property. Returns a `404` response if a invalid property was requested.|

```
# examples
http://monopoly.zoodinkers.com/api/properties
http://monopoly.zoodinkers.com/api/properties?offset=5
http://monopoly.zoodinkers.com/api/properties/boardwalk
```