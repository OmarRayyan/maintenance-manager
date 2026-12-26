
# Maintenance Manager

A Laravel-based maintenance request management system developed as an academic project.

## Project Overview

Maintenance Manager is a web application designed to organize and manage the display of maintenance requests through a clear and structured interface.

The system provides an overview of maintenance requests, their details, device categories, current statuses, and estimated costs.

## Features

- **Dashboard:** Displays an overview of maintenance request statistics.
- **Request Management:** View all maintenance requests in an organized table.
- **Request Details:** View detailed information about individual requests.
- **Device Categories:** Organize requests according to device types and categories.
- **Request Statuses:** Display request statuses, including Pending, In Progress, and Completed.
- **About Us:** Provides information about the system.
- **Contact Us:** Displays contact information.
- **FAQ:** Provides answers to frequently asked questions.
- **Custom 404 Page:** Displays a dedicated page for unavailable routes.
- **Responsive Design:** Provides an interface with Arabic RTL support.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 13 | PHP web application framework |
| Bootstrap 5 RTL | Responsive layout and RTL components |
| HTML5 | Page structure |
| CSS3 | Custom styling and visual design |
| Blade | Laravel templating engine |

## Project Structure

```text
maintenance-manager/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── PageController.php
│   │       └── MaintenanceRequestController.php
│   │
│   └── Support/
│       └── MaintenanceRequestData.php
│
├── public/
│   └── css/
│       └── style.css
│
├── resources/
│   └── views/
│       ├── errors/
│       ├── layouts/
│       ├── pages/
│       └── requests/
│
├── routes/
│   └── web.php
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
└── README.md
```

## Application Pages

| Page | Description |
|---|---|
| Home | Main landing page |
| Dashboard | Maintenance request statistics |
| Requests | Displays all maintenance requests |
| Request Details | Displays information about a selected request |
| About Us | Information about the system |
| Contact Us | Contact information |
| FAQ | Frequently asked questions |
| 404 Error | Custom page for unavailable routes |

## Installation & Setup

### Prerequisites

- PHP 8.3 or later
- Composer
- Git

### Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/OmarRayyan/maintenance-manager.git
   ```

2. Navigate to the project directory:

   ```bash
   cd maintenance-manager
   ```

3. Install the project dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

7. Open the application in your browser:

   ```text
   http://127.0.0.1:8000
   ```

## Data Notes

The application currently uses predefined sample maintenance request data stored in a PHP array.

Maintenance requests are displayed through the application interface and are not stored in a database.

## Academic Project

This project was developed for academic purposes to demonstrate practical knowledge of Laravel routing, controllers, resource controllers, Blade templates, reusable layouts, and basic web application development.

## Author

**Omar Rayyan**

GitHub: [OmarRayyan](https://github.com/OmarRayyan)

