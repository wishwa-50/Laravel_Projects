# Agro-Ventures-Plantations-Pvt-Ltd

Agroventures Plantations (Pvt) Ltd pioneers in vanilla and spice cultivation, aiming to generate USD 1B for Sri Lanka by 2030. We grow premium-quality crops for global markets while also meeting local demand with sustainably farmed, export-grade spices and vanilla.

## Table of Contents
- [Technologies](#technologies)
- [Project Structure](#project-structure)
- [Setup](#setup)
- [Environment Configuration](#environment-configuration)
- [Running the Application](#running-the-application)
- [API Documentation](#api-documentation)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

## Technologies
- **PHP 8.1+**
- **Laravel 10.0+**
- **MySQL** (Dockerized)
- **Redis** (for caching)
- **JWT (JSON Web Tokens)** (for authentication)
- **Docker** (for containerization)

## Project Structure

The project follows a standard Laravel project structure with modularized features for ERP.

- **`app/`**: Contains the core of the application, including controllers, models, and business logic.
- **`bootstrap/`**: Middleware, service providers, and other bootstrap files.
- **`config/`**: Configuration files for the Laravel application.
- **`database/`**: Contains migrations, seeders, and factories for setting up the database schema and data.
  - `admin`: Admin panel and system management.
  - `inventory`: Inventory management.
- **`public/`**: Static assets and front-end files.
- **`routes/`**: Defines all API routes for the application.
  - **`api.php`**: API route definitions.
- **`storage/`**: Storage for logs, cache, and uploaded files.
- **`tests/`**: Unit and feature tests for the application.
- **`docker/`**: Docker configuration files for containerizing the application and setting up the environment.

## Setup

### Prerequisites
- PHP 8.1 or higher
- Composer (for PHP dependency management)
- Docker (for MySQL and Redis containers)
- Node.js and npm (for front-end build tools)

### Installing Dependencies
1. Clone the repository:
   ```bash
   git clone https://github.com/vitaloneglobal/Agro-Ventures-Plantations-Pvt-Ltd.git
   cd Agro-Ventures-Plantations-Pvt-Ltd
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Install node modules :
   ```bash
   yarn install
   yarn run build
   ```

## Environment Configuration
1. Configure the environment variables:
   ```bash
   cp .env.example .env
   ```
   ```bash
   chown -R www-data:www-data .
   ```
   - Copy the `.env.example` file to `.env` and update the necessary variables.
   - Configure the database connection in `.env`.
   - APP_URL: The URL where the backend is hosted.
   - Give permission to .env file
   - Generate an application key:
   ```bash
   php artisan key:generate
   ```

2. Run the database migrations and seeders:
   ```bash
   Create database 'second_database_<your_project_db>' 
   php artisan migrate
   php artisan module:seed Admin
   php artisan module:seed Finance
   ```

3. Create a symbolic link for storage:
   ```bash
   php artisan storage:link
   ```

4. Start the development server:
    - Serve the Laravel application using the built-in PHP server:
    ```bash
    php artisan serve
    ```
    - If you are using Laradock with Nginx, follow these steps:
        1. Create a Configuration File
            - Navigate to the Nginx configuration folder in Laradock and create a new configuration file:

                **`nginx/sites/your-config-file.conf`**
            - Update the configuration file with the correct server_name and root path.
        
        2. Update Your Hosts File
        - Add the following line to your hosts file (usually located at /etc/hosts):
        ```bash
        127.0.0.1 server_name
        ```
        3. Start Laradock Containers
        - Start the Laradock containers using the following command:
        ```bash
        sudo docker-compose restart nginx
        ```
        4. Access the Application
        - Access the application using the server_name you specified in the hosts file.
        - The application should be accessible at http://server_name.

        5. Test the Application
        - Test the application to ensure it is working correctly.
        - Verify that the application is running and responding as expected.

        6. Additional Configuration
        - If needed, you can configure additional settings such as SSL certificates, caching, and more in the Nginx configuration file.
        - Make sure to restart the Nginx container after making changes to the configuration file.
        - For more advanced configurations, you can explore the Nginx documentation and additional configuration options.

        7. In development,
        - Give permission to newly created files and folders
        ```bash
        chown -R laradock:laradock .
        chmod -R 777 storage/
        ```


## API Documentation
The backend provides a set of RESTful APIs for various functionalities. You can refer to the API documentation (if available) or test the endpoints using Postman or any other API testing tool. Endpoints are defined in the routes/api.php file.
- Authentication:
  - The application uses Laravel Sanctum for API authentication.
  - To authenticate, you need to obtain an API token. You can do so by logging in through the `/api/login` endpoint or by using the Sanctum authentication middleware.
  - For secured routes, include the Authorization header with the API token
  - Example:
  1. Login: Send a POST request to /api/login with user credentials to receive a token:
  ```bash
  POST /api/login
  Content-Type: application/json
  {
  "email": "user@example.com",
  "password": "password" 
  }
  ```
  2. Use the token in the Authorization header for secured routes:
  ```bash
  Authorization: Bearer your-api-token
  ```

## Testing
To run the unit tests, use the following command:
```bash
php artisan test
```

## Contributing
Contributions are welcome! Please follow the standard GitHub workflow for contributing to this project.
1. Fork the repository and clone your fork.
2. Create a feature branch (git checkout -b feature-branch).
3. Make your changes and commit them (git commit -am 'Add new feature').
4. Push to your branch (git push origin feature-branch).
5. Open a pull request to the main repository.

## License
This project is licensed under the MIT License.

---
