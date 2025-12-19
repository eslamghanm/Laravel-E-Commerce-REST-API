# Ecommerce Task

A robust Ecommerce application built with **Laravel** and **Filament**, featuring a comprehensive Admin Panel and RESTful APIs for frontend integration.

## Features

- **Admin Panel (Filament)**:
  - **Manage Products**: CRUD operations with translations and image upload.
  - **Manage Orders**: View order details only (no modification).
- **API Integration**:
  - **Cart Management**: Add, update, and remove items from the cart.
  - **Order Processing**: Place and manage orders.
  - **Authentication**: Secure API endpoints using **Laravel Sanctum**.

## Tech Stack

- **Framework**: [Laravel 12](https://laravel.com)
- **Admin Panel**: [FilamentPHP 3](https://filamentphp.com)
- **API Authentication**: Laravel Sanctum
- **Media**: Spatie Media Library
- **Translations**: Spatie Laravel Translatable

## Installation

Follow these steps to set up the project locally:

1.  **Clone the repository**
    ```bash
    git clone <https://github.com/eslamghanm/Laravel-E-Commerce-REST-API.git>
    cd Ecommerce-Task
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```

3.  **Environment Configuration**
    Copy the example environment file and configure your database settings:
    ```bash
    cp .env.example .env
    ```
    Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in the `.env` file.

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Run Migrations & Seeds**
    Set up the database tables and populate them with initial data:
    ```bash
    php artisan migrate --seed
    ```

6.  **Link Storage**
    Create a symbolic link to make your storage accessible from the web:
    ```bash
    php artisan storage:link
    ```

7.  **Create Admin User**
    Create a user to access the Filament Admin Panel:
    ```bash
    php artisan make:filament-user
    ```
    Follow the prompts to enter a name, email, and password.

8.  **Run the Server**
    Start the local development server:
    ```bash
    php artisan serve
    ```
 ## Admin Panel (Filament)

Admin URL:
http://127.0.0.1:8000/admin

Login Credentials:
Email: admin@email.com  
Password: password123   

## Usage

-   **Admin Panel**: Visit `http://127.0.0.1:8000/admin` and log in with the credentials you created.
-   **API Endpoints**: The application provides a full suite of RESTful APIs.

## API Documentation

A Postman collection is included in the repository to help you test the API endpoints.

**[Download Postman Collection](./Ecommerce_API.postman_collection.json)**

### Available Endpoints

**Authentication**
-   `POST /api/signup` - Register a new user
-   `POST /api/signin` - Login
-   `POST /api/logout` - Logout (Requires Token)

**Products**
-   `GET /api/products` - List all products
-   `GET /api/products/{id}` - View a single product

**Cart**
-   `GET /api/cart` - View cart
-   `POST /api/cart/add` - Add item to cart
-   `PATCH /api/cart/{product}` - Update cart item quantity
-   `DELETE /api/cart/{product}` - Remove item from cart

**Orders**
-   `POST /api/orders` - Place a new order
-   `GET /api/orders` - List user orders
-   `GET /api/orders/{id}` - View order details

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
