# Pura Vida Prepping — local theme preview

Modern WordPress theme for [puravidaprepping.com](https://puravidaprepping.com), with a local Docker preview.

## Quick start

```bash
docker compose up -d
docker compose run --rm wpcli sh /scripts/setup.sh
```

Then open **http://localhost:8080**

| | |
|---|---|
| Site | http://localhost:8080 |
| Admin | http://localhost:8080/wp-admin |
| User | `admin` |
| Password | `puraVidaLocal!` |

## Theme

Custom theme lives at `wordpress/wp-content/themes/pura-vida`. Edits sync live into the container via volume mount.

## Stop

```bash
docker compose down
```

To wipe the database and start fresh:

```bash
docker compose down -v
```
