# Discgolf REST API (Laravel)

Länk till publicering på Render: [https://discgolf-api-lab2.onrender.com/api/discs](https://discgolf-api-lab2.onrender.com/api/discs)
Ett REST-baserat webb-API byggt med **Laravel** för att hantera en samling av discgolf-discar. API:et stöder fullständig CRUD-funktionalitet (`GET`, `POST`, `PUT`, `DELETE`), lagrar data i en **SQLite**-databas och returnerar samtliga svar i **JSON**-format med validering och tydliga HTTP-statuskoder.

---

## Databasstruktur

Webbtjänsten använder en SQLite-databas med tabellen **`discgolf`**:

| Kolumn       | Datatyp   | Beskrivning                                          | Krav / Regler                        |
| :----------- | :-------- | :--------------------------------------------------- | :----------------------------------- |
| `id`         | Integer   | Unikt ID för varje disc                              | Primärnyckel (auto-increment)        |
| `name`       | String    | Discens namn och modell (t.ex. _"Innova Destroyer"_) | Obligatorisk, max 255 tecken         |
| `speed`      | Integer   | Discens fartvärde                                    | Obligatorisk, heltal mellan 1 och 15 |
| `in_bag`     | Boolean   | Anger om discen ligger i väskan (`true` / `false`)   | Obligatorisk (`true` / `false`)      |
| `created_at` | Timestamp | Tidpunkt då posten skapades                          | Sätts automatiskt av Laravel         |
| `updated_at` | Timestamp | Tidpunkt då posten senast uppdaterades               | Sätts automatiskt av Laravel         |

---

## Installation och körning lokalt

1. **Klona repot och gå in i projektmappen:**

    ```bash
    git clone [https://github.com/runegranath/Lab-2.2-fullstack.git](https://github.com/runegranath/Lab-2.2-fullstack.git)
    cd Lab-2.2-fullstack
    ```

2. **Installera PHP-beroenden med Composer:**

    ```bash
    composer install
    ```

3. **Skapa miljöfil och applikationsnyckel:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Skapa SQLite-databasen och kör migreringar:**

    ```bash
    php artisan migrate
    ```

5. **Starta utvecklingsservern:**
    ```bash
    php artisan serve
    ```
    API:et är nu tillgängligt på `http://127.0.0.1:8000/api/discs`.

---

## API-endpoints (CRUD)

Samtliga anrop bör inkludera headern `Accept: application/json` (samt `Content-Type: application/json` vid `POST` och `PUT`).

| Metod    | Endpoint          | Beskrivning                                  | Statuskoder                                            |
| :------- | :---------------- | :------------------------------------------- | :----------------------------------------------------- |
| `GET`    | `/api/discs`      | Hämtar alla discar i databasen               | `200 OK`                                               |
| `GET`    | `/api/discs/{id}` | Hämtar en specifik disc utifrån dess ID      | `200 OK`, `404 Not Found`                              |
| `POST`   | `/api/discs`      | Skapar och sparar en ny disc                 | `201 Created`, `422 Unprocessable Content`             |
| `PUT`    | `/api/discs/{id}` | Uppdaterar en befintlig disc utifrån dess ID | `200 OK`, `404 Not Found`, `422 Unprocessable Content` |
| `DELETE` | `/api/discs/{id}` | Raderar en disc utifrån dess ID              | `200 OK`, `404 Not Found`                              |

---

## Exempel på JSON-anrop och svar

### Skapa eller uppdatera en disc (`POST` / `PUT`)

**Request Body:**

```json
{
    "name": "Innova Destroyer",
    "speed": 12,
    "in_bag": true
}
```

**Response (`201 Created` / `200 OK`):**

```json
{
    "id": 1,
    "name": "Innova Destroyer",
    "speed": 12,
    "in_bag": true,
    "created_at": "2026-12-01T17:00
```
