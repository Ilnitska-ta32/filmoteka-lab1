"""Консольний клієнт фільмотеки."""
import sys

import requests

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

BASE = "http://localhost:8000/api/films"


def get(url):
    response = requests.get(url, timeout=5)
    data = response.json()
    if not response.ok:
        print(f"Помилка {response.status_code}: {data['error']}")
        return None
    return data


def main():
    films = get(BASE)
    if films is None:
        return

    print("ФІЛЬМОТЕКА")
    for film in films:
        print(f"{film['id']:>3}. {film['title']} ({film['year']})")

    while True:
        choice = input("\nНомер фільму (0 — вихід): ").strip()
        if choice in ("", "0"):
            break
        if not choice.isdecimal():
            print("Введіть число.")
            continue
        film = get(f"{BASE}/{choice}")
        if film:
            print(f"Назва:    {film['title']}")
            print(f"Режисер:  {film['director']}")
            print(f"Рік:      {film['year']}")
            print(f"Жанр:     {film['genre']}")
            print(f"Доступний: {'так' if film['available'] else 'ні'}")


if __name__ == "__main__":
    try:
        main()
    except requests.ConnectionError:
        print("Немає з'єднання. Спочатку запустіть сервер.")
    except (requests.RequestException, ValueError):
        print("Не вдалося отримати відповідь від сервера.")
    except (KeyboardInterrupt, EOFError):
        print()
