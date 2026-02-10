Used Tools :
//Backend:

Laravel — REST API (Register / Login / Authentication)

MySQL — Database to store users

Laravel Sanctum — Token authentication

PHP — Server-side logic

//Frontend:

HTML5 — Pages (Register, Login, Map)

CSS3 — Styling

JavaScript (Vanilla JS) — API communication and page navigation

Fetch API — Sending & receiving data from Laravel

//Map & Location

Leaflet.js — Interactive map library

OpenStreetMap — Map data provider

Geolocation API (Browser) — Get user location permission

//Development Tools

Composer — Laravel dependencies manager

PHP Artisan — Local development server


Setup Instructions:
1- database settings inside .env:
   DB_DATABASE=hotel_map
   DB_USERNAME=root
   DB_PASSWORD=

2- Run Migrations:
php artisan migrate

3-Run Server (Important)
php artisan serve --port=9000
Server will run at:
http://127.0.0.1:9000

4-Register Page:

http://127.0.0.1:9000/register

5-Login Page:
http://127.0.0.1:9000/login

6-Map Page:
http://127.0.0.1:9000/map

//** 
How To Use

Open register page

Create new account

Go to login page

Login with your credentials

Accept location permission

Map and nearby hotels will appear **//

