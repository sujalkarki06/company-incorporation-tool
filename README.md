# Company Incorporation Tool

## About This Project

Company Incorporation Tool is a web application built with Laravel that allows users to register companies and their shareholders in a secure, step-by-step process. Admins can view all registered companies along with shareholder details.  

Features include:  
- Multi-step company registration  
- Shareholder registration  
- Admin dashboard to view company and shareholder details  
- Success page after registration  
- Dark/Light theme toggle  

## Setup Instructions

1. Install Requirements

- PHP(>= 8.2): [Download PHP](https://www.php.net/downloads)  
- Composer: [Download Composer](https://getcomposer.org/download/)  
- Node.js & npm: [Download Node.js](https://nodejs.org/en/download/)  
- Database: MySQL, MariaDB, or any supported database  

2. Clone the repository

- git clone https://github.com/sujalkarki06/company-incorporation-tool.git
- cd company-incorporation-tool

3. Install PHP dependencies: composer install
4. Configure environment:
-Update database credentials in .env file:

	DB_CONNECTION=MySQL

	DB_HOST=127.0.0.1

    DB_PORT=3306
	
    DB_DATABASE=company_incorporation
	
    DB_USERNAME=root
	
    DB_PASSWORD=

- Generate Laravel app key: php artisan key:generate
5. Run migrations: php artisan migrate
6. Install Node.js dependencies: npm install
7. Compile frontend assets: npm run dev
8. Run the application: php artisan serve
- Open your browser and visit http://127.0.0.1:8000/.

**Running the Admin Dashboard
- The admin dashboard can be accessed at:
http://127.0.0.1:8000/admin/dashboard?key=mysecret

- Replace mysecret with your secret key defined in the controller for restricted access.

** Project Structure

- app/Models – Eloquent models for Company and Shareholder
- app/Http/Controllers – Controller logic for registration and admin
- resources/views – Blade templates
- resources/css – Stylesheets (theme.css, form.css, admin.css, etc.)
- resources/js – JS files (theme.js)


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
