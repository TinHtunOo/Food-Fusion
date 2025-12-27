# Food Fusion

A vibrant web-based food community platform where users can discover delightful recipes, share culinary inspiration, and connect with a vibrant food-loving community.

## Features

- **User Authentication**: Secure user registration and login system
- **Recipe Collection**: Browse and view recipes across various cuisines (Italian, Asian, Mexican, etc.)
- **Community Cookbook**: Share and discover recipes from community members
- **User Profiles**: Edit user information and manage personal profiles
- **Recipe Management**: Add, view, and organize recipes
- **Search & Filter**: Find recipes based on cuisine, ingredients, and preferences
- **Community Guidelines**: Learn about community standards and values
- **Contact System**: Get in touch with the support team

## Tech Stack

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Libraries**:
  - Swiper.js for carousels
  - Font Awesome for icons
  - Tailwind CSS concepts for styling

## Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- MySQL Server
- Web Server (Apache, Nginx, etc.)

### Steps

1. **Clone or Download the Project**

   ```bash
   # Navigate to your web server directory
   cd /path/to/webserver/htdocs
   ```

2. **Configure Database Connection**

   - Update [API/db_connection.php](API/db_connection.php) with your database credentials:
     ```php
     $servername = "localhost";
     $username = "your_username";
     $password = "your_password";
     $dbname = "your_database_name";
     ```

3. **Configure Base URL**

   - Update [API/config.php](API/config.php) with your application's base URL:
     ```php
     define("BASE_URL", "/your_path/");
     ```

4. **Create Database**

   - Create a MySQL database named `my_database` (or your preferred name)
   - Import the database

5. **Start Your Web Server**
   - Access the application at `http://localhost/204639_TinHtunOo_BEWD_Source_Code/`

## License

This project is part of an educational assignment. All rights reserved.
