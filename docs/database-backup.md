# Kopia zapasowa bazy danych

Aplikacja trzyma dane w jednym pliku SQLite. W środowisku dev jest to `var/data_dev.db`.

## Tworzenie kopii

Uruchom `php bin/console app:database:backup`.

Komenda zapisuje kopię w folderze `backups/` i sprawdza, czy nie jest uszkodzona. Zostawia 14 najnowszych kopii. Tę liczbę zmienia opcja `--keep`, np. `--keep=30`.

Rób kopię raz dziennie, gdy używasz aplikacji, i przed każdą migracją bazy.

Kopie zawierają dane osobowe, więc nie dodawaj ich do repozytorium. Co jakiś czas skopiuj je na drugi dysk.

## Odtwarzanie z kopii

1. Zatrzymaj serwer i zamknij inne programy, które używają bazy.
2. Zrób kopię obecnej bazy.
3. Skopiuj wybrany plik z `backups/` do `var/data_dev.db`.
4. Uruchom `php bin/console doctrine:migrations:migrate`, bo kopia może być starsza niż ostatnia migracja.
5. Uruchom `php bin/console doctrine:schema:validate`.
6. Uruchom serwer i sprawdź dane.
