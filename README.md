# Movie Studio – sito del cinema

Sito vetrina del cinema **Movie Studio** (sala unica da 55 posti) con pannello di gestione.

- **Sito pubblico**: home con i film in sala, programmazione giorno per giorno, scheda di ogni film con orari e prezzo, pagina info e contatti.
- **Pannello `/admin`**: il gestore inserisce film/eventi (titolo, locandina, descrizione, prezzo), aggiunge gli orari (anche molti in un colpo solo: "dal giorno… al giorno… alle 18:30 e 21:00") e aggiorna le informazioni del cinema.
- **Predisposto per le prenotazioni**: il database contiene già capienza per proiezione e tabella prenotazioni (solo conteggio posti, senza pagamento e senza scelta della poltrona). Nel pannello c'è l'opzione per mostrare i posti rimasti.

## Tecnologie

| | |
|---|---|
| Linguaggio | PHP 8.3+ |
| Framework | Laravel 13 |
| Pannello admin | Filament 5 |
| Database | SQLite in locale, MySQL 8 in produzione |
| Grafica sito | Blade + un solo file CSS (`public/css/site.css`), nessun build |

Scelte pensate per l'**hosting Linux di Aruba** (PHP + MySQL, niente Node.js) e per sviluppare allo stesso modo su **macOS (M1)** e **Windows 11**.

## Avvio in locale

### 1. Installa PHP e Composer (una volta sola)

Il modo più semplice, uguale su Mac e Windows, è **[Laravel Herd](https://herd.laravel.com)** (gratuito): installa PHP e Composer in un clic.

In alternativa, da terminale:

- **macOS**: `/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"`
- **Windows (PowerShell come amministratore)**: `Set-ExecutionPolicy Bypass -Scope Process -Force; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))`

Controlla con `php -v` (serve 8.3 o superiore) e `composer -V`.

### 2. Prepara il progetto

```bash
git clone https://github.com/Xdestr99/MovieStudio.git
cd MovieStudio
composer run setup     # installa dipendenze, crea .env, database e utente admin
composer run demo      # (facoltativo) carica film e orari di esempio
composer run dev       # avvia il sito su http://localhost:8000
```

- Sito: <http://localhost:8000>
- Pannello: <http://localhost:8000/admin>, con le credenziali `ADMIN_EMAIL` / `ADMIN_PASSWORD` del file `.env` (di default `admin@moviestudio.test` / `cambiami`).

Per creare altri utenti del pannello: `php artisan make:filament-user`.

### Test automatici

```bash
php artisan test
```

## Dove mettere le mani

| Cosa | Dove |
|---|---|
| Colori e stile del sito | `public/css/site.css` (variabili in cima al file) |
| Pagine del sito | `resources/views/site/*.blade.php`, layout in `resources/views/layouts/site.blade.php` |
| Logica delle pagine | `app/Http/Controllers/SiteController.php`, rotte in `routes/web.php` |
| Pannello admin | `app/Filament/` (form film, orari, pagina "Info cinema", dashboard) |
| Struttura del database | `database/migrations/`, modelli in `app/Models/` |
| Locandine caricate | `public/uploads/locandine/` (non versionate su Git) |

## Pubblicazione su Aruba (quando il cliente approva)

Bozza della procedura, da confermare in base al piano Aruba del cliente:

1. Creare il database MySQL dal pannello Aruba e annotare host, nome, utente e password.
2. In locale: `composer install --no-dev --optimize-autoloader`.
3. Caricare via FTP (o SSH sul piano Linux Advanced) tutto il progetto, compresa la cartella `vendor/`.
4. Sul server, creare il file `.env` con `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://dominio-del-cliente.it` e i dati MySQL (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. Il sito deve rispondere dalla cartella `public/`: se Aruba non permette di cambiare la cartella principale del dominio, si usa un `.htaccess` nella radice che reindirizza verso `public/` (lo prepareremo in quella fase).
6. Eseguire le migrazioni (`php artisan migrate --force --seed`) via SSH, oppure importando lo schema SQL generato in locale.

Le locandine vengono salvate direttamente in `public/uploads`, quindi non serve il comando `storage:link` (che sugli hosting condivisi spesso non funziona).
