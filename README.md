# Gladiators Gym Management System

A comprehensive gym management system for handling members, staff, equipment, trainers, schedules, and more.

## Features

- Member management (registration, profiles, payments)
- Staff management
- Equipment inventory
- Class schedules
- Trainer profiles
- Attendance tracking
- Role-based access control
- Mobile-responsive design
- Dark theme interface

## Setup Instructions

### Prerequisites

- Web server with PHP 7.4+ (XAMPP, WAMP, or similar)
- MySQL database
- Modern web browser

### Installation

1. **Clone the repository**

   ```
   git clone https://github.com/yourusername/gym-management-system.git
   ```

2. **Configure your web server**

   Copy the project files to your web server's document root directory:
   - For XAMPP: `C:\xampp\htdocs\gym-management-system`
   - For WAMP: `C:\wamp\www\gym-management-system`

3. **Start your web server**

   Start Apache and MySQL services in your XAMPP/WAMP control panel.

4. **Set up the database**

   There are two ways to set up the database:

   **Option 1: Automatic setup**
   - Open your browser and navigate to `http://localhost/gym-management-system/setup/setup.php`
   - The script will create the database and necessary tables

   **Option 2: Manual setup**
   - Create a new database named `managemembers` in phpMyAdmin
   - Import the `setup/database.sql` file to create the tables

5. **Access the application**

   Open your browser and navigate to `http://localhost/gym-management-system/`

### Default Login

After setting up the database, you can log in with these default credentials:

- **Username:** admin
- **Password:** admin123

## Usage

### Managing Members

1. Click on the "Membership" link in the navigation
2. Use the form to add new members
3. View, edit, or delete existing members from the list

### Managing Staff

1. Click on the "Staff" link in the navigation
2. Use the form to add new staff members
3. View, edit, or delete existing staff from the list

### Managing Equipment

1. Click on the "Equipment" link in the navigation
2. Use the form to add new equipment
3. View, edit, or delete existing equipment from the list

### Other Features

Similar workflows are available for trainers, schedules, and attendance.

## Local Storage vs. MySQL Database

The system supports two data storage methods:

1. **Local Storage (Client-side)**
   - Data is stored in the browser's localStorage
   - Works without a server but data is limited to the browser
   - Default mode if MySQL connection fails

2. **MySQL Database (Server-side)**
   - Data is stored in a MySQL database
   - Requires PHP and MySQL server
   - More secure and scalable for real-world use

## Troubleshooting

- If you encounter database connection issues, check your MySQL settings in `config.php`
- If the setup script fails, try creating the database manually with the SQL file
- Clear your browser cache if you experience display issues

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Contact

For support or inquiries, please contact support@gladiatorsgym.com 