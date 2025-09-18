# Symfony API Platform CRUD Operations

## Project Setup

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

3. Set up the database:
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

4. Load sample data:
   ```bash
   php bin/console doctrine:fixtures:load
   ```

5. Start the development server:
   ```bash
   php -S 127.0.0.1:8080 -t public
   ```

## API Endpoints

The API provides the following endpoints for the Product entity:

### Base URL: `http://127.0.0.1:8080/api`

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/products` | Get all products |
| GET | `/products/{id}` | Get a specific product |
| POST | `/products` | Create a new product |
| PUT | `/products/{id}` | Update a product (full update) |
| PATCH | `/products/{id}` | Update a product (partial update) |
| DELETE | `/products/{id}` | Delete a product |

## Product Entity Structure

```json
{
  "id": 1,
  "name": "Product Name",
  "description": "Product description",
  "price": "99.99",
  "stock": 10,
  "createdAt": "2025-09-18T10:45:00+00:00",
  "updatedAt": "2025-09-18T10:45:00+00:00"
}
```

## API Documentation

`http://127.0.0.1:8080/api` 
