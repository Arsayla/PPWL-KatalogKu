# ERD KatalogKu

```mermaid
erDiagram
    CATEGORIES ||--o{ ITEMS : contains
    ITEMS ||--o{ ITEM_IMAGES : has
    ITEMS ||--o{ ITEM_TAG : tagged
    TAGS ||--o{ ITEM_TAG : labels
    USERS { bigint id PK string name string email string password }
    CATEGORIES { bigint id PK string name string slug text description }
    ITEMS { bigint id PK bigint category_id FK string name string slug decimal price unsigned_int stock string status boolean is_featured }
    TAGS { bigint id PK string name string slug }
    ITEM_TAG { bigint item_id PK,FK bigint tag_id PK,FK }
    ITEM_IMAGES { bigint id PK bigint item_id FK string path string alt_text unsigned_int sort_order }
    CONTACTS { bigint id PK string name string email string subject text message boolean is_read }
```

`items.category_id` wajib mengarah ke satu kategori. Relasi item-tag adalah many-to-many melalui `item_tag`. Setiap item dapat memiliki banyak gambar melalui `item_images`.
