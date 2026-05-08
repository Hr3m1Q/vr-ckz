# CKZ VR - platforma kursow VR (Symfony)

Nowoczesny landing + panel kursow dla projektu Centrum Ksztalcenia Zawodowego w VR.

## Uruchomienie jednym kliknieciem (Windows)
1. Zainstaluj Docker Desktop.
2. Otworz folder projektu.
3. Kliknij dwukrotnie `start.bat`.
4. Otworz `http://localhost:8000/`.

Zatrzymanie: uruchom `stop.bat`.

## Co jest w projekcie
- strona glowna w klimacie VR,
- rejestracja i logowanie (Doctrine + Symfony Security),
- galeria kursow z klikalnymi kartami,
- placeholder strony kursu (`Tu bedzie kurs`),
- konfiguracja Docker dla PostgreSQL i Mailpit.

## Wymagania
- Git
- Docker Desktop (z `docker compose`)
- PHP 8.2+
- Composer

## Szybki start (po klonowaniu)
```powershell
git clone https://github.com/Hr3m1Q/vr-ckz.git
cd vr-ckz

# 1) Start bazy i narzedzi deweloperskich
docker compose up -d

# 2) Instalacja zaleznosci PHP
composer install

# 3) Migracje bazy
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n

# 4) Start aplikacji (wybierz jedna opcje)
# Opcja A: Symfony CLI
symfony server:start

# Opcja B: wbudowany serwer PHP
php -S 127.0.0.1:8000 -t public public/router.php
```

## Adresy
- Aplikacja: `http://127.0.0.1:8000`
- Mailpit: `http://127.0.0.1:8025`

## Trasy
- `/` - strona glowna
- `/register` - rejestracja
- `/login` - logowanie
- `/courses` - galeria kursow (wymaga logowania)
- `/courses/{slug}` - placeholder kursu (wymaga logowania)

## Zmienne srodowiskowe
Domyslna konfiguracja jest w `.env` i dziala z Docker Postgres na porcie `5432`.
Lokalne nadpisania ustawiaj w `.env.local` (plik jest ignorowany przez Git).

## Grafiki makiet
Folder `public/prev` jest materialem referencyjnym. UI nie renderuje tych grafik bezposrednio,
bo podglady sa stylizowane przez CSS.

## Najczestsze problemy
- Brak polaczenia z DB: upewnij sie, ze `docker compose up -d` dziala i port `5432` jest wolny.
- Po zmianach encji: uruchom `php bin/console doctrine:migrations:migrate -n`.
- Pusty cache/problem z trasami: `php bin/console cache:clear`.
