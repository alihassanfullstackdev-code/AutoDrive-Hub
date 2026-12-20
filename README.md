<h1 align="center">Empire Link Limo</h1>

<p align="center">A chauffeur service website where visitors can compare vehicles, explore service options, and view the fleet gallery.</p>

<p align="center">
  <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" alt="" width="19" height="19" align="absmiddle">&nbsp;Laravel 12 &nbsp;·&nbsp; <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vuejs/vuejs-original.svg" alt="" width="19" height="19" align="absmiddle">&nbsp;Vue 3 &nbsp;·&nbsp; <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/inertiajs/inertiajs-original.svg" alt="" width="19" height="19" align="absmiddle">&nbsp;Inertia &nbsp;·&nbsp; <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg" alt="" width="19" height="19" align="absmiddle">&nbsp;TypeScript &nbsp;·&nbsp; <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg" alt="" width="19" height="19" align="absmiddle">&nbsp;Tailwind CSS 4
</p>

<p align="center"><a href="#local-setup">Local setup</a> &nbsp;·&nbsp; <a href="#source-guide">Source guide</a></p>

<p align="center">
  <img src="https://raw.githubusercontent.com/alihassanfullstackdev-code/Portfolio-Website/4f272e9386924e3e39414744370681dee4564b1c/ali-hassan-_-portfolio/src/assets/work/empirelink.jpg" alt="Empire Link Limo preview from Ali Hassan’s portfolio" width="780">
</p>

## Explore the fleet

A visitor can start with the featured cars on the home page, open the full fleet, narrow it by vehicle type, and inspect a car in a detail panel. Service, gallery, and editorial pages share the guest layout.

| Route | What to try |
| --- | --- |
| `/fleet` | Filter the vehicle cards and open a vehicle to see its details. |
| `/gallery` | Change the category to explore different sets of images. |
| `/blog` | Switch article categories and compare the selection with the featured post. |
| `/contact` | Preview the form. The current handler uses a timer and a browser alert, so it sends no enquiry. |

## Local setup

The application lives in [`Nimo/`](Nimo/). Use PHP 8.2 or later with SQLite support, Composer, Node.js 22, and npm. The following commands assume a fresh checkout and a POSIX shell.

```bash
cd Nimo
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
composer run dev
```

Open [localhost:8000](http://localhost:8000). The development script starts Laravel, the queue listener, and Vite. Run `npm run build` for the frontend bundle and `php artisan test` for the PHP tests.

## How the pages fit together

Laravel routes dispatch to page controllers, which select Vue pages through Inertia. Vehicle and article lists live in the frontend. Fortify handles account features, including two-factor authentication, separately from the public catalogue.

## Source guide

| File | What to look for |
| --- | --- |
| [`routes/web.php`](Nimo/routes/web.php) | Public resources and the authenticated dashboard. |
| [`app/Http/Controllers/PageController/`](Nimo/app/Http/Controllers/PageController/) | Inertia page selection for each public route. |
| [`resources/js/pages/Fleet.vue`](Nimo/resources/js/pages/Fleet.vue) | Vehicle catalogue, category selection, and detail state. |
| [`resources/js/components/landing/FleetModel.vue`](Nimo/resources/js/components/landing/FleetModel.vue) | Vehicle detail overlay. |
| [`resources/js/pages/Contact.vue`](Nimo/resources/js/pages/Contact.vue) | Contact form and submission state. |
