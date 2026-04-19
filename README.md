Webtechnologi II

In deze opdracht heb ik een webapplicatie gemaakt waarin gebruikers recepten kunnen bekijken en toevoegen. De applicatie is gebaseerd op een eigen PHP framework zonder gebruik te maken van externe frameworks zoals Symfony of Laravel.

Applicatie starten

Gebruik in je terminal:

php -S localhost:8000 -t public

En ga daarna in je browser naar:

http://localhost:8000

Account aanmaken

Je kan zelf een account aanmaken via:

http://localhost:8000/register

Of via de "Registreren" knop op de website.

Admin account

Je kan ook inloggen met een bestaand admin account:
Gebruiker: admin
Wachtwoord: admin123

Database 

De applicatie maakt gebruik van een SQLite database:

database/database.db