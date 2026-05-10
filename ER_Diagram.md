# Entity-Relationship Diagram

Below is the Mermaid ER diagram representing the database schema for the Vehicle Service Booking System. You can view this directly in any markdown viewer that supports Mermaid (like GitHub, VS Code), or copy-paste it into an online Mermaid Live Editor (https://mermaid.live).

```mermaid
erDiagram
    CUSTOMERS {
        int id PK
        varchar name
        varchar email
        varchar password
        varchar phone
        timestamp created_at
    }

    ADMINS {
        int id PK
        varchar username
        varchar password
        timestamp created_at
    }

    VEHICLES {
        int id PK
        int customer_id FK
        varchar make
        varchar model
        int year
        varchar license_plate
    }

    SERVICES {
        int id PK
        varchar service_name
        text description
        decimal price
    }

    BOOKINGS {
        int id PK
        int customer_id FK
        int vehicle_id FK
        int service_id FK
        date service_date
        time service_time
        enum status "Pending, In Progress, Completed"
        timestamp created_at
    }

    PAYMENTS {
        int id PK
        int booking_id FK
        decimal amount
        enum payment_status "Pending, Paid"
    }

    CUSTOMERS ||--o{ VEHICLES : "owns"
    CUSTOMERS ||--o{ BOOKINGS : "makes"
    VEHICLES ||--o{ BOOKINGS : "is scheduled for"
    SERVICES ||--o{ BOOKINGS : "is included in"
    BOOKINGS ||--o| PAYMENTS : "has"
```

## Relationships Explained
- A **Customer** can own multiple **Vehicles** (1-to-many).
- A **Customer** can make multiple **Bookings** (1-to-many).
- A **Booking** must belong to exactly one **Customer**, one **Vehicle**, and one **Service**.
- A **Booking** can have one associated **Payment** record (1-to-1).
