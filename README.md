# Webtechnologie II

In deze opdracht heb ik een receptenwebsite gebouwd met een eigen PHP-framework.

De applicatie maakt gebruik van:
- eigen routing
- middleware
- authenticatie en autorisatie
- SQLite database
- template engine
- uploaden van afbeeldingen

## Vereisten
- PHP 8.1 of hoger
- Composer

## Applicatie starten

Start de applicatie met:

php -S localhost:8000 -t public

Ga daarna naar:

http://localhost:8000

## Accounts

### Admin
- gebruikersnaam: admin
- wachtwoord: admin123

### Gewone gebruiker
- gebruikersnaam: user
- wachtwoord: user123

Je kunt zelf een account aanmaken via:
http://localhost:8000/register

## Rollen en rechten

### Anonieme gebruiker
- kan recepten bekijken
- kan niet inloggen / aanmaken / bewerken / verwijderen

### Ingelogde gebruiker
- kan recepten bekijken
- kan recepten toevoegen
- kan niet bewerken of verwijderen

### Admin
- kan alles:
- recepten bekijken
- recepten toevoegen
- recepten bewerken
- recepten verwijderen

---

## Functionaliteit

De applicatie bevat:

- Homepagina
- Receptenoverzicht
- Recept aanmaken (met afbeelding upload)
- Inloggen / registreren / uitloggen
- Recept bewerken (admin)
- Recept verwijderen (admin)
- 403 (toegang geweigerd)
- 404 (pagina niet gevonden)

---

## Database

De applicatie gebruikt SQLite.

Databasebestand:
database/database.db

Tabel `recipes` bevat:
- id
- title
- description
- image_path

## Uploads

Afbeeldingen worden opgeslagen in:

public/uploads/

## Framework structuur

Het framework is opgebouwd uit:

- Kernel zorgt voor de afhandeling van requests
- Routing koppelt URL's aan controllers
- Middleware regelt authenticatie en firewall
- Templating zorgt voor renderen van templates
- Database bevat data mappers en repositories

## Opmerking

Voor deze opdracht is gekozen voor een recepten site in plaats van de boeken/reviews site. De technische werking en architectuur zijn op dezelfde manier toegepast.