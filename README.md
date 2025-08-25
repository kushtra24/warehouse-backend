# Warehouse Management System

This project is a **Warehouse Management System** built using the Laravel framework. It provides tools to manage clients, products, shipments, suppliers, and invoices efficiently.

## Features

- **User Management**: Create and manage user accounts with role-based access control.
- **Client Management**: Add, update, and manage client information.
- **Product Inventory**: Track product details, stock levels, and suppliers.
- **Shipment Tracking**: Manage shipments and their statuses.
- **Invoice Generation**: Generate and manage invoices for clients.
- **Email Notifications**: Notify users via email for account creation and other events.

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/kushtra24/warehouse-backend.git
   ```
2. Navigate to the project directory:
   ```bash
   cd warehouse-laravel
   ```
3. Install dependencies:
   ```bash
   composer install
   ```
4. Set up the environment file:
   ```bash
   cp .env.example .env
   ```
   Update the `.env` file with your database and application settings.
5. Generate the application key:
   ```bash
   php artisan key:generate
   ```
6. Run migrations and seed the database:
   ```bash
   php artisan migrate --seed
   ```
7. Start the development server:
   ```bash
   php artisan serve
   ```

## Usage

- Access the application at `http://localhost:8000` (or the URL configured in your `.env` file).
- Use the provided API endpoints for integration with frontend applications.

## Testing

Run the test suite to ensure everything is working correctly:
```bash
php artisan test
```

## Contributing

Contributions are welcome! Please fork the repository and submit a pull request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
