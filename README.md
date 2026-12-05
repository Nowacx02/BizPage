# BizPage – CMS dla firmy zabudowującej busy na kampery

Projekt na przedmiot *Systemy zarządzania treścią* (PUT). Autorzy: Kacper Złotowski, Adam Nowacki.

## Obecny stan
Gotowe jest logowanie do panelu administratora (AdminLTE 4):
- logowanie e-mailem i hasłem (hasło zapisane jako skrót bcrypt),
- blokada konta na 15 minut po 5 błędnych próbach,
- ochrona formularzy tokenem CSRF,
- wylogowanie,
- pulpit dostępny tylko po zalogowaniu.

Strona publiczna (szablon BizPage) i kolejne moduły panelu są w przygotowaniu.

## Uruchomienie
Wymagany Docker Desktop. W folderze projektu:
```
docker compose up -d --build
```

| Co | Adres |
|---|---|
| Panel | http://localhost:8080/admin – `admin@example.com` / `Kamper2026!` |
| phpMyAdmin | http://localhost:8081 |
| Mailpit (SMTP) | http://localhost:8025 |

Po zmianie `database/schema.sql` lub `seed.sql` bazę trzeba utworzyć od nowa: `docker compose down -v`, a potem `docker compose up -d`.

## Technologie
PHP 8.3 + Apache, MariaDB 11.4, AdminLTE 4, Bootstrap 5, Bootstrap Icons, Docker.
