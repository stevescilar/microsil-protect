# Microsil Protect

Microsil Protect is a Laravel-based website for a service business, featuring marketing pages, a portfolio, service listings, support ticket submission, and quote requests.

## Features

- Home page with latest portfolio projects and service offerings.
- Services listing page.
- Portfolio page showing completed or showcased projects.
- Contact page.
- Quote request form that saves requests and redirects to WhatsApp for follow-up.
- Support ticket form with submission tracking.
- Built with Laravel 12, Filament, and Vite.

## Requirements

- PHP ^8.2
- Composer
- Node.js and npm
- SQLite / MySQL / supported Laravel database

## Installation

1. Clone the repository:

    ```bash
    git clone https://github.com/stevescilar/microsil-protect.git
    cd microsil-protect
    ```

2. Install PHP dependencies:

    ```bash
    composer install
    ```

3. Install JavaScript dependencies:

    ```bash
    npm install
    ```

4. Copy the environment file and generate an app key:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. Configure your database in `.env`.

6. Run database migrations:

    ```bash
    php artisan migrate
    ```

7. Build frontend assets:

    ```bash
    npm run build
    ```

8. Start the application:

    ```bash
    php artisan serve
    ```

## Available Routes

- `/` - Home page
- `/services` - Services overview
- `/portfolio` - Portfolio gallery
- `/contact` - Contact page
- `/quote` - Request a quote
- `/support` - Submit a support ticket

## Database Models

- `Service` - service offerings displayed across the site
- `Project` - portfolio entries
- `QuoteRequest` - quote requests submitted by visitors
- `SupportTicket` - support requests submitted by visitors
- `User` - application users

## Development

- Run the test suite:

    ```bash
    php artisan test
    ```

- Start local development with Vite:

    ```bash
    npm run dev
    ```

## License

This project is open source and available under the [MIT license](https://opensource.org/licenses/MIT).
