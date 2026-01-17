# Kampagnen-Manager (PHP + MySQL)

Ein schlanker Startpunkt für eine PHP-Web-App mit MySQL-Anbindung.

## Voraussetzungen

- PHP 8.2+
- MySQL 8+
- Composer (für Autoloading)

## Lokale Einrichtung (Kurzfassung)

1. Abhängigkeiten installieren:
   ```bash
   composer install
   ```
2. Beispiel-Konfiguration kopieren:
   ```bash
   cp .env.example .env
   ```
3. Datenbank-Zugangsdaten in `.env` eintragen.
4. Lokalen PHP-Server starten:
   ```bash
   php -S localhost:8000 -t public
   ```
5. Öffnen: <http://localhost:8000>

## Aufbau

- `public/` – Webroot, enthält den Front-Controller `index.php`
- `src/` – Anwendungslogik (z.B. Konfiguration, Datenbankzugriff)
- `.env.example` – Vorlage für Umgebungsvariablen

## Nächste Schritte (Ideen)

- Routing ergänzen
- CRUD für Kampagnen implementieren
- Templates/Views hinzufügen
