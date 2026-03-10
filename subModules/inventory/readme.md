# Inventory Module
This module manages products, warehouses, and stock levels.

You can access the available stock via sending a GET request
to _http://localhost:8080/inventory_
## Setup

## 1. Running the server
#### If Your're on docker:

```
docker compose down
docker compose up -d
```
#### If running Locally:
```
php yii serve --docroot=backend/web
```

## 2. Run migrations:

#### Docker:
```
docker compose exec backend php yii migrate --migrationPath=/app/subModules/inventory/migrations
docker compose exec backend php yii migrate 
```

#### Local:
```
php yii migrate
```

## 3. Seed Commands

#### Docker:
```
docker compose exec backend php yii inventory/seed
```
#### Local:
```
php yii inventory/seed
```


## APIs
### Product
to get the Products:
```
GET /inventory/Product
```
to Create a new Product:
```
POST /inventory/Product

{
  "name": "gpu",
  "sku": "gpu-001"
}
```
### Inventory
to get inventory
```
GET /inventory
```
### Transaction
To Create a new transaction

```
TYPE_IN = 1;
TYPE_OUT = 2;
TYPE_RESERVE = 3;
TYPE_RELEASE = 4;
TYPE_COMMIT  = 5;
```
```
POST /inventory/transactions

{
  "product_id": 4,
  "type": 1,
  "quantity": 32,
  "warehouse_id": 1
}
```
To get transaction:

```
GET /inventory/transactions
```

### Reserve, Release and Commit
To Reserve a product:
```
POST /inventory/transaction/reserve

{
  "product_id": 3,
  "warehouse_id": 1,
  "quantity": 10
}
```
To Release a product:
```
POST /inventory/transaction/release
{
  "product_id": 12,
  "warehouse_id": 1,
  "quantity": 100
}
```
To Commit a product:
```
POST /inventory/transaction/commit
{
  "product_id": 12,
  "warehouse_id": 1,
  "quantity": 100
}
```
### Adjust
To adjust a product (negative or positive value):
```
POST /inventory/transaction/adjust
{
  "product_id": 12,
  "warehouse_id": 1,
  "quantity": 5
}
```



## Data Model
- product
    - id
    - sku
    - name
    - created_at

- warehouse
    - id
    - name
- transaction
  - product_id
  - warehouse_id
  - quantity
  - type (in or out, reserve ...)
