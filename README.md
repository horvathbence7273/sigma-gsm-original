# Sigma GSM

## Elindítás

### Backend

***Ha egyszer már elindítottad a megadott módon, akkor csak egy parancsot kell beírni.***
```bash
    docker compose up -d
    ```


A projekten belül a 'backend/' mappában sorban ezeket a parancsokat szükséges kiadni, hogy megfelelően elindulhasson az adatbázis.


```bash
    cp .env.example .env

    docker compose build

    docker compose up -d

    docker compose exec app composer install

    docker compose exec app php artisan key:generate
    ```

### Frontend

A projekten belül a 'frontend/' mappában sorban ezeket a parancsokat kell kiadni, hogy megfelelően elindulhasson a weboldal.

1. (Csak az első indításnál szükséges.)
```bash
    npm install
    ```
2.
```bash
npm run dev
```