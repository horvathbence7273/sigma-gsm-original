# Sigma GSM

## Elindítás

A weboldal és az adatbázis elindításához ezeket a parancsokat kell kiadni:

```bash
    chmod +x start.sh
    ./start.sh
```

Megeshet hogy az adatbázisba migrálni kell az adatokat, ehhez ezeket a parancsokat kell kiadni:

```bash
    docker compose exec app fish
    php artisan migrate --seed
```

## Leállítás

A weboldal és adatbázis leállításához ezeket a parancsokat kell kiadni:

```bash
    docker compose down -v
```