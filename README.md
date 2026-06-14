# LEMP Docker Compose — Laboratorium 13, 13D i 14

## Temat projektu

Uruchomienie aplikacji wielokontenerowej LEMP z wykorzystaniem Docker Compose, Docker Secrets oraz mechanizmu merge plików Compose.

## Cel projektu

Celem projektu było przygotowanie działającego środowiska LEMP w Docker Compose. Aplikacja składa się z czterech kontenerów:

- Nginx
- PHP-FPM
- MySQL
- phpMyAdmin

Dodatkowo projekt został rozszerzony o wykorzystanie Docker Secrets do przechowywania danych wrażliwych oraz o podział konfiguracji na plik bazowy i plik override.

## Struktura projektu

lemp-compose
├── app
│   └── index.php
├── mysql
│   └── init.sql
├── nginx
│   └── default.conf
├── secrets
│   ├── mysql_password.txt
│   └── mysql_root_password.txt
├── screenshots
├── Dockerfile
├── docker-compose.yml
├── docker-compose.base.yml
├── docker-compose.override.yml
└── README.md

## Opis usług

Projekt uruchamia następujące usługi:

- nginx — obraz nginx:1.27 — serwer WWW obsługujący aplikację PHP
- php — własny obraz z Dockerfile — PHP-FPM z rozszerzeniem pdo_mysql
- mysql — obraz mysql:8.4 — serwer bazy danych MySQL
- phpmyadmin — obraz phpmyadmin:5.2 — panel do zarządzania bazą danych

## Porty

Aplikacja działa pod adresem:

http://localhost:4001

phpMyAdmin działa pod adresem:

http://localhost:6001

## Sieci

W projekcie zastosowano dwie sieci:

- frontend — sieć dla usług dostępnych z zewnątrz
- backend — sieć do komunikacji wewnętrznej między kontenerami

Nginx jest podłączony do sieci frontend i backend.

PHP i MySQL są podłączone do sieci backend.

phpMyAdmin jest podłączony do sieci frontend i backend, ponieważ musi być dostępny z poziomu przeglądarki oraz musi komunikować się z bazą MySQL.

## Dockerfile

Dla usługi PHP został przygotowany własny obraz na podstawie php:8.2-fpm.

Zawartość pliku Dockerfile:

FROM php:8.2-fpm

RUN docker-php-ext-install pdo pdo_mysql

Rozszerzenie pdo_mysql jest potrzebne, aby aplikacja PHP mogła połączyć się z bazą danych MySQL.

## Docker Secrets

W projekcie zastosowano Docker Secrets dla danych wrażliwych.

W katalogu secrets znajdują się pliki:

- mysql_password.txt
- mysql_root_password.txt

W pliku Compose użyto odwołań:

MYSQL_ROOT_PASSWORD_FILE: /run/secrets/mysql_root_password
MYSQL_PASSWORD_FILE: /run/secrets/mysql_password

Dzięki temu hasła do bazy danych nie są wpisane bezpośrednio jako zwykłe wartości zmiennych środowiskowych.

Hasło użytkownika aplikacyjnego jest odczytywane w pliku index.php z lokalizacji:

/run/secrets/mysql_password

Pliki secrets zawierają wyłącznie przykładowe dane laboratoryjne.

## Mechanizm merge

W ramach laboratorium 14 konfiguracja została podzielona na dwa pliki:

- docker-compose.base.yml
- docker-compose.override.yml

Plik docker-compose.base.yml zawiera główną konfigurację usług, sieci, wolumenów i secrets.

Plik docker-compose.override.yml zawiera ustawienia lokalne, w tym mapowanie portów.

Zawartość pliku docker-compose.override.yml:

services:
  nginx:
    ports:
      - "4001:80"

  phpmyadmin:
    ports:
      - "6001:80"

## Użyte polecenia

Uruchomienie projektu:

docker compose up -d --build

Sprawdzenie uruchomionych kontenerów:

docker compose ps

Zatrzymanie projektu i usunięcie wolumenów:

docker compose down -v

Uruchomienie projektu z wykorzystaniem pliku bazowego i pliku override:

docker compose -f docker-compose.base.yml -f docker-compose.override.yml up -d --build

Sprawdzenie kontenerów po uruchomieniu przez plik bazowy i override:

docker compose -f docker-compose.base.yml -f docker-compose.override.yml ps

Sprawdzenie wynikowej konfiguracji po scaleniu plików Compose:

docker compose -f docker-compose.base.yml -f docker-compose.override.yml config

## Weryfikacja działania

Po uruchomieniu projektu strona aplikacji jest dostępna pod adresem:

http://localhost:4001

Na stronie widoczny jest komunikat:

LEMP działa poprawnie
Połączenie z bazą danych działa poprawnie.

Oznacza to, że:

- Nginx działa poprawnie
- PHP-FPM obsługuje plik index.php
- aplikacja PHP łączy się z bazą danych MySQL
- hasło do bazy danych jest poprawnie odczytywane z Docker Secrets

phpMyAdmin jest dostępny pod adresem:

http://localhost:6001

W phpMyAdmin utworzono testową bazę danych:

baza_testowa_lab13

## Screeny

Screeny potwierdzające wykonanie zadania znajdują się w katalogu screenshots.

Lista screenów:

1. Struktura projektu w Visual Studio Code.
2. Działająca strona localhost:4001.
3. Ekran logowania phpMyAdmin.
4. Utworzona baza testowa baza_testowa_lab13.
5. Wynik polecenia docker compose ps.
6. Wynik polecenia docker compose -f docker-compose.base.yml -f docker-compose.override.yml config.
7. Wynik polecenia docker compose -f docker-compose.base.yml -f docker-compose.override.yml ps.

## Podsumowanie

Projekt spełnia wymagania laboratorium 13, ponieważ uruchomiono stack LEMP składający się z kontenerów Nginx, PHP-FPM, MySQL i phpMyAdmin.

Projekt spełnia również wymagania laboratorium 13D, ponieważ dane wrażliwe zostały skonfigurowane z wykorzystaniem Docker Secrets.

Dodatkowo wykonano element laboratorium 14, ponieważ konfiguracja została podzielona na plik bazowy oraz plik override, a poprawność mechanizmu merge została potwierdzona poleceniem docker compose config.