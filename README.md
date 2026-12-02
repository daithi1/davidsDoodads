# David's Doodads – the best Trinkets and Knicknacks in Limerick

## 1. Flat file (starting point)
One row per ordered item, all data repeated:

| order_id | order_date | customer_name | customer_email | customer_phone | table_number | table_seats | item_name | category | description | price | vegetarian | quantity |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | 2026-11-20 19:30 | Aoife Byrne | aoife@example.com | 0851234567 | 3 | 4 | Margherita Pizza | Mains | Mozzarella, tomato, basil | 12.50 | 1 | 2 |
| 1 | 2026-11-20 19:30 | Aoife Byrne | aoife@example.com | 0851234567 | 3 | 4 | Beef Burger | Mains | Cheddar, house sauce, fries | 15.00 | 0 | 2 |

Reservations (customer, table, date, time, party size, status) are collected the same way.

## 2. Normalisation
- **1NF:** atomic values, one row per ordered item; key = (order_id, item_name).
- **2NF:** partial dependencies removed. Order data (date, customer, table) depends only on order_id; item data (price, category, description) depends only on the item. Split into `orders`, `menu_items`, `order_items`.
- **3NF:** transitive dependencies removed. Customer name/phone depend on the customer, not the order -> `customers`. Seats depend on the table -> `restaurant_tables`. Category name depends on category -> `categories`.

Result: 7 tables (`categories`, `menu_items`, `customers`, `restaurant_tables`, `reservations`, `orders`, `order_items`).

## 3. ER diagram (Mermaid – paste into mermaid.live, or redraw in draw.io)
```mermaid
erDiagram
  CATEGORIES ||--o{ MENU_ITEMS : contains
  CUSTOMERS ||--o{ ORDERS : places
  CUSTOMERS ||--o{ RESERVATIONS : makes
  RESTAURANT_TABLES ||--o{ ORDERS : "served at"
  RESTAURANT_TABLES ||--o{ RESERVATIONS : booked
  ORDERS ||--|{ ORDER_ITEMS : has
  MENU_ITEMS ||--o{ ORDER_ITEMS : "appears in"
```
(The M:N relationship between orders and menu items is resolved by `order_items`.)

## 4. Setup (XAMPP/WAMP/MAMP)
1. Start Apache + MySQL. 2. Import `schema.sql` in phpMyAdmin. 3. Copy this folder to `htdocs/restaurant`. 4. Edit credentials in `config.php` if needed. 5. Open `http://localhost/restaurant/`.

## 5. Pages
- `index.php` – home page
- `menu.php` – filter dishes by category / vegetarian (display of user-selected data)
- `orders.php` – choose an order, see its items and total (joins across 3 tables)
- `reservations.php` – filter by date, **add** a reservation (inserts customer + reservation in a transaction), **modify** status

Security: PDO prepared statements (SQL injection), `htmlspecialchars` output escaping (XSS), server-side validation.
