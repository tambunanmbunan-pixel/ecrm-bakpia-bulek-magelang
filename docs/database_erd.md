# Entity Relationship Diagram (ERD) & Kamus Basis Data
## Website e-CRM Usaha Bakpia Tradisional Bulek Magelang

* **Database:** `ecrm_bakpia_bulek` (MySQL / MariaDB)
* **Jumlah Tabel Inti:** `9` Tabel Relasional (melampaui ketentuan minimal 6 tabel pada Worksheet 5)
* **Framework ORM:** Eloquent ORM (Laravel 11.x — PHP 8.2)

---

## 1. Tabel D2 Worksheet 5 — Daftar Entitas, Atribut Utama & Relasi

> Tabel di bawah ini disusun siap salin untuk **Tabel D2 pada Laporan Worksheet 5**.

| No | Nama Tabel (Entitas) | Atribut / Field Utama | Kunci (PK / FK) | Relasi & Kardinalitas | Peran dalam Strategi CRM |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 1 | `users` | `id`, `name`, `email`, `phone`, `password`, `role` (`pelanggan`/`admin`/`owner`), `segment` (`grosir_hajatan`/`wisatawan`/`retail_lokal`), `level_member` (`silver`/`gold`/`platinum`), `points`, `points_expired_at`, `address`, `timestamps` | **PK:** `id` | **1:N** ke `orders`, `point_transactions`, `testimonials`, `complaints`, `leads` (konversi) | *Acquiring, Enhancing, Retaining* — Master akun multi-role, segmentasi CPM, & saldo poin member. |
| 2 | `products` | `id`, `name`, `slug`, `variant` (`kacang_hijau`/`ubi_ungu`/`bundling`), `description`, `composition`, `pieces_per_box`, `shelf_life`, `price`, `stock_daily`, `image`, `is_featured`, `status`, `timestamps` | **PK:** `id` | **1:N** ke `order_items` | *Acquiring & Enhancing* — Katalog produk boks isi 20 pcs & kontrol stok harian *real-time*. |
| 3 | `leads` | `id`, `first_name`, `last_name`, `company`, `email`, `phone`, `city`, `interest_notes`, `status` (`new`/`contacted`/`converted`), `converted_user_id`, `timestamps` | **PK:** `id`<br>**FK:** `converted_user_id` -> `users.id` | **N:1** opsional ke `users` | *Acquiring* — Menyimpan data calon pembeli potensial (Magelang, Jogja, Semarang, Solo) & konversi ke member. |
| 4 | `orders` | `id`, `order_code`, `user_id`, `customer_name`, `customer_phone`, `order_type` (`online_preorder`/`pos_kasir`), `order_date`, `pickup_date`, `payment_method`, `subtotal`, `discount_amount`, `total_amount`, `points_earned`, `promo_code`, `status` (`pending`/`diproses`/`siap_diambil`/`selesai`/`dibatalkan`), `notes`, `timestamps` | **PK:** `id`<br>**FK:** `user_id` -> `users.id` | **N:1** ke `users`<br>**1:N** ke `order_items`, `point_transactions`<br>**1:1** ke `testimonials` | *Acquiring & Enhancing* — Transaksi pre-order online & Kasir POS terintegrasi stok dan poin. |
| 5 | `order_items` | `id`, `order_id`, `product_id`, `quantity`, `unit_price`, `subtotal`, `timestamps` | **PK:** `id`<br>**FK:** `order_id` -> `orders.id`, `product_id` -> `products.id` | **N:1** ke `orders`<br>**N:1** ke `products` | *Enhancing* — Rincian item boks per transaksi untuk analitik varian terlaris & *cross-selling*. |
| 6 | `point_transactions` | `id`, `user_id`, `order_id`, `type` (`earn_register`/`earn_order`/`earn_review`/`redeem`), `points`, `description`, `voucher_code`, `expires_at`, `timestamps` | **PK:** `id`<br>**FK:** `user_id` -> `users.id`, `order_id` -> `orders.id` | **N:1** ke `users`<br>**N:1** opsional ke `orders` | *Retaining* — Audit trail perolehan poin (`+20`, `+10/Rp10rb`, `+5`), penukaran voucher, & masa berlaku 6 bulan. |
| 7 | `testimonials` | `id`, `user_id`, `order_id`, `rating`, `comment`, `is_approved`, `timestamps` | **PK:** `id`<br>**FK:** `user_id` -> `users.id`, `order_id` -> `orders.id` | **N:1** ke `users`<br>**1:1** ke `orders` | *Retaining & Acquiring* — Ulasan pelanggan (`+5 poin`) & bukti sosial publik. |
| 8 | `complaints` | `id`, `ticket_code`, `user_id`, `category`, `title`, `message`, `status` (`pending`/`diproses`/`selesai`), `admin_response`, `responded_by`, `responded_at`, `timestamps` | **PK:** `id`<br>**FK:** `user_id` -> `users.id`, `responded_by` -> `users.id` | **N:1** ke `users` (pelapor)<br>**N:1** ke `users` (admin penanggap) | *Retaining* — Sistem tiket layanan pelanggan & pelacakan resolusi keluhan. |
| 9 | `promos_campaigns` | `id`, `title`, `code`, `type` (`voucher`/`bundling`/`campaign`), `target_segment`, `discount_type`, `discount_value`, `min_boxes`, `valid_from`, `valid_until`, `status`, `delivered_count`, `opened_count`, `clicked_count`, `timestamps` | **PK:** `id` | Entitas aturan promosi & metrik kampanye | *Enhancing & Retaining* — Pengelolaan kode voucher, promo *bundling cross-selling*, & metrik efektivitas kampanye. |

---

## 2. Diagram ERD (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "membuat"
    USERS ||--o{ POINT_TRANSACTIONS : "memiliki mutasi"
    USERS ||--o{ TESTIMONIALS : "menulis"
    USERS ||--o{ COMPLAINTS : "mengajukan"
    USERS ||--o{ COMPLAINTS : "menanggapi (admin)"
    USERS ||--o{ LEADS : "konversi dari"
    ORDERS ||--|{ ORDER_ITEMS : "memuat"
    PRODUCTS ||--o{ ORDER_ITEMS : "dipesan dalam"
    ORDERS ||--o{ POINT_TRANSACTIONS : "menghasilkan"
    ORDERS ||--o| TESTIMONIALS : "diulas pada"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone UK
        enum role
        enum segment
        enum level_member
        int points
        timestamp points_expired_at
        text address
    }

    PRODUCTS {
        bigint id PK
        string name
        string slug UK
        enum variant
        int pieces_per_box
        string shelf_life
        bigint price
        int stock_daily
        string image
        boolean is_featured
        enum status
    }

    LEADS {
        bigint id PK
        string first_name
        string last_name
        string company
        string email
        string phone
        string city
        enum status
        bigint converted_user_id FK
    }

    ORDERS {
        bigint id PK
        string order_code UK
        bigint user_id FK
        string customer_name
        string customer_phone
        enum order_type
        timestamp order_date
        date pickup_date
        string payment_method
        bigint subtotal
        bigint discount_amount
        bigint total_amount
        int points_earned
        string promo_code
        enum status
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        bigint unit_price
        bigint subtotal
    }

    POINT_TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint order_id FK
        enum type
        int points
        string description
        string voucher_code
        timestamp expires_at
    }

    TESTIMONIALS {
        bigint id PK
        bigint user_id FK
        bigint order_id FK
        tinyint rating
        text comment
        boolean is_approved
    }

    COMPLAINTS {
        bigint id PK
        string ticket_code UK
        bigint user_id FK
        string category
        string title
        text message
        enum status
        text admin_response
        bigint responded_by FK
        timestamp responded_at
    }

    PROMOS_CAMPAIGNS {
        bigint id PK
        string title
        string code UK
        enum type
        string target_segment
        enum discount_type
        int discount_value
        int min_boxes
        date valid_from
        date valid_until
        enum status
        int delivered_count
        int opened_count
        int clicked_count
    }
```
