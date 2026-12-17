# Фільмотека: API та консольний клієнт

Лабораторна робота №1. API на PHP (Composer) віддає дані про фільми з `data/films.json`.

## Запуск

```bash
composer install
php -S localhost:8000 -t public
```

В іншому терміналі:

```bash
python -m pip install -r client/requirements.txt
python client/client.py
```

## Адреси

| Адреса | Результат |
|---|---|
| `/api/films` | список фільмів |
| `/api/films/{id}` | один фільм або помилка 404 |
