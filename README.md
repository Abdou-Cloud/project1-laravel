# MyBlog

MyBlog is een Laravel 12 webapplicatie waarin gebruikers nieuwsartikelen kunnen lezen en liken, FAQ's kunnen bekijken en contact kunnen opnemen. De applicatie bevat ook een admin gedeelte voor het beheren van content en gebruikers.

## Functionaliteiten

- Registratie en login
- Publieke nieuwsartikelen met like / unlike functie
- FAQ-pagina met categorieën en suggesties
- Contactformulier
- Publieke gebruikersprofielen
- Admin panel voor:
  - gebruikersbeheer
  - nieuwsbeheer
  - FAQ-beheer
  - contactberichten

## Technologieën

- Laravel 12
- SQLite
- Blade templates
- Tailwind CSS
- PHP 8.2+

## Installatie

### 1. Clone het project

```bash
git clone <repository-url>
cd project1-laravel
```

### 2. Installeer dependencies

```bash
composer install
npm install
```

### 3. Omgeving instellen

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database (SQLite)

```bash
touch database/database.sqlite
```

Controleer in `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 5. Migraties en seeders

```bash
php artisan migrate --seed
```

### 6. Storage link

```bash
php artisan storage:link
```

### 7. Start de applicatie

De website is beschikbaar via:
- `http://localhost:8000` (via `php artisan serve`)
- of via een lokale domeinnaam wanneer Laravel Herd gebruikt wordt (bv. `https://project1-laravel.test`)


## Admin account

Na het seeden is er een admin account beschikbaar:

- **Email**: `admin@ehb.be`
- **Wachtwoord**: `Password!321`

## Database bekijken

De SQLite database staat in:

```
database/database.sqlite
```

Deze kan bekeken worden met:

- DB Browser for SQLite
- of via `php artisan tinker`

## Bronvermelding

- Stack Overflow – Laravel Questions  
  https://stackoverflow.com/questions/tagged/laravel  
  (gebruikt voor specifieke problemen zoals validatie, relaties en CSRF errors)

- Stack Overflow – SQLite with Laravel  
  https://stackoverflow.com/questions/tagged/sqlite+laravel

- YouTube – Laravel Daily (losse tips & uitleg)  
  https://www.youtube.com/@LaravelDaily  
  (voor korte uitleg over Laravel concepts, geen volledige tutorial gevolgd)

- YouTube – Code With Dary  
  https://www.youtube.com/@CodeWithDary  
  (voor verduidelijking van Blade en Eloquent basics)

