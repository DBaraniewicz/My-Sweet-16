```markdown
# My Sweet 16 — Urodzony - Birthdays

Krótki opis
- **Nazwa:** My Sweet 16 (projekt "Urodzony - Birthdays")
- **Cel:** Prosty panel administracyjny do zarządzania użytkownikami / gośćmi (lista zaproszonych, deklaracja przyjścia), produktami oraz podstawowymi statystykami.
- **Technologie:** PHP (proceduralne), MySQL/MariaDB, HTML, CSS, Bootstrap, jQuery.

Zawartość repozytorium
- **`index.php`**: plik startowy (przekierowuje do `view/login.php`).
- **`controller/connection.php`**: połączenie z bazą danych (aktualnie zawiera statyczne dane konfiguracyjne).
- **`model/`**: logika aplikacji i widoki aplikacyjne (dashboard, user, product, customers, itd.).
- **`view/`**: widoki frontu (logowanie, rejestracja).
- **`css/`**: style (`style.css`, `login.css`).
- **`js/`**: skrypty klienta (`script.js`).
- **`db/inventory_project.sql`**: zrzut bazy danych z przykładowymi tabelami i danymi.
- **`model/Uploads/`, `model/Customers/`, `model/Users/`**: katalogi na przesłane pliki/awatar.

Szybki start (lokalnie)
- Wymagania:
  - PHP >= 7.2 (lub zgodne), z rozszerzeniem MySQLi
  - Serwer MySQL/MariaDB
  - Opcjonalnie: XAMPP, WAMP lub podobny stack na Windows

1) Skopiuj repo na maszynę lokalną (jeśli jeszcze nie):

```powershell
git clone <url-do-repozytorium>
cd "g:\Projects\git\Urodzony - Birthdays"
```

2) Zaimportuj bazę danych (użyj phpMyAdmin, MySQL Workbench lub CLI):

```powershell
# przykład (dostosuj użytkownika / nazwę DB):
# Utwórz bazę o nazwie inventory_project, potem importuj plik SQL
mysql -u <db_user> -p inventory_project < db\inventory_project.sql
```

3) Skonfiguruj połączenie z bazą danych:
- Plik: `controller/connection.php`
- Zamiast trzymać stałe hasła w repo, zalecane jest użycie zmiennych środowiskowych lub pliku konfiguracyjnego wyłączonego z kontroli wersji (`.env` lub `config.php` w `.gitignore`).

Przykład zmiany (bez haseł w repo):
- Zamień bezpośrednie wartości w `connect()` na odczyt z `getenv()` lub z pliku `config.php`.

4) Uruchom serwer deweloperski PHP (z katalogu projektu):

```powershell
# uruchomienie prostego serwera PHP
php -S localhost:8000 -t .
# potem otwórz: http://localhost:8000
```

Uwaga: Aplikacja oczekuje, że `index.php` będzie w katalogu root — upewnij się, że serwer wskazuje na katalog projektu.

Główne funkcje aplikacji
- Logowanie i rejestracja użytkowników (widok w `view/`).
- Dashboard z liczbą osób, które potwierdziły przyjście / nie / undecided.
- CRUD produktów (dodawanie obrazów, edycja, podgląd, usuwanie).
- Zarządzanie użytkownikami i klientami — profile i awatary.

Znane kwestie i uwagi bezpieczeństwa
- **Hasła i dane dostępu do bazy danych są umieszczone w `controller/connection.php`.**
  - PRZED wrzuceniem repo do publicznego GitHub: usuń dane dostępu lub zamień na odczyt z bezpiecznego źródła (zmienne środowiskowe lub `.env` w `.gitignore`).
- Hasła użytkowników są w kodzie porównywane z MD5 (w niektórych miejscach). MD5 nie jest bezpieczne — rozważ użycie `password_hash()` i `password_verify()` PHP.
- Nie ma przygotowanych zapytań parametryzowanych w całym kodzie — w niektórych miejscach występują bezpośrednie wstrzyknięcia zmiennych do SQL. Zastosuj przygotowane zapytania (`prepare` + `bind_param`) wszędzie tam, gdzie przychodzą dane od użytkownika.
- Walidacja plików przesyłanych przez użytkownika jest ograniczona — sprawdzaj MIME type i zabezpiecz ścieżki.

Sugestie poprawek / usprawnień
- Przenieś konfigurację bazy do pliku `config.php` lub `.env` (wcześniej dodaj do `.gitignore`).
- Zamień MD5 na `password_hash()` / `password_verify()`.
- Refaktoryzuj dostęp do DB na użycie przygotowanych zapytań wszędzie.
- Dodaj prostą instrukcję instalacji w pliku `INSTALL.md` (opcjonalnie).
- Dodaj `.gitignore` (jeśli nie ma) i wyklucz katalogi typu `model/Uploads/`, plik `controller/connection.php` (lub wersję z hasłem) itp.
