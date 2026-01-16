# Dynamic Restaurant Website

A dynamic website for a Cameroonian restaurant that allows users to browse meals, place orders, and manage basic user interactions using modern web technologies.

**Course:** CEC319 - Dynamic Web Development
**Institution:** University of Buea, College of Technology
**Lecturers:** Dr. Tchapga / Dr. Melingui

---

## Table of Contents

- [Objective](#objective)
- [Functional Requirements](#functional-requirements)
- [Technical Requirements](#technical-requirements)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Technologies Used](#technologies-used)
- [Features Checklist](#features-checklist)

---

## Objective

Design and develop a dynamic website for a restaurant selling Cameroonian meals that allows users to browse meals, place orders, and manage basic user interactions using modern web technologies.

---

## Functional Requirements

The website must allow users to:

- [ ] View the list of available meals along with their prices
- [ ] Place an order for one or more meals
- [ ] View an order receipt after placing an order
- [ ] Choose a payment method: Online payment or Payment upon delivery
- [ ] Register an account

---

## Technical Requirements

### 1. Web Pages (Minimum 3 Main Pages)

| Page | File | Description |
|------|------|-------------|
| Home Page | `index.php` | Landing page with restaurant introduction and featured meals |
| Menu Page | `menu.php` | Display all available meals with prices |
| About Us Page | `about.php` | Information about the restaurant |

### 2. Frontend Technologies

- **Bootstrap Template** - For layout and responsiveness
- **jQuery Effects** - At least one effect (animation, hide/show, fade, slide)
- **Bootstrap Components:**
  - Carousel (image slider)
  - Dropdown menu
  - Dynamic tabs

### 3. Backend Technologies

- **PHP Include** - Common header and footer shared across all pages
- **PHP + MySQL** - Database connection for storing and retrieving:
  - Meals
  - Users
  - Orders

---

## Project Structure

```
Dynamic_Restaurant/
│
├── public/                   # Public-facing pages (web root)
│   ├── index.php             # Home page
│   ├── menu.php              # Menu page - display all meals
│   ├── about.php             # About Us page
│   ├── register.php          # User registration page
│   ├── login.php             # User login page
│   ├── cart.php              # Shopping cart page
│   ├── checkout.php          # Checkout and payment selection
│   └── receipt.php           # Order receipt page
│
├── includes/                 # PHP includes (not directly accessible)
│   ├── header.php            # Common header (navigation)
│   ├── footer.php            # Common footer
│   ├── db_connect.php        # Database connection file
│   └── functions.php         # Reusable PHP functions
│
├── assets/                   # Static assets
│   ├── css/
│   │   ├── bootstrap.min.css # Bootstrap CSS
│   │   └── style.css         # Custom styles
│   │
│   ├── js/
│   │   ├── bootstrap.bundle.min.js  # Bootstrap JS
│   │   ├── jquery.min.js            # jQuery library
│   │   └── main.js                  # Custom JavaScript/jQuery effects
│   │
│   └── images/
│       ├── logo.png          # Restaurant logo
│       ├── carousel/         # Carousel images
│       └── meals/            # Meal images
│
├── admin/                    # Admin panel (restricted access)
│   ├── dashboard.php
│   ├── manage_meals.php
│   └── manage_orders.php
│
├── database/
│   └── restaurant_db.sql     # SQL file to create database and tables
│
├── README.md                 # Project documentation
└── project_CEC319_dynamic_websites_2026.pdf  # Project requirements
```

---

## Database Schema

### Database Name: `restaurant_db`

### Tables

#### 1. `users` - Store registered users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 2. `meals` - Store available meals
```sql
CREATE TABLE meals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 3. `orders` - Store customer orders
```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('online', 'delivery') NOT NULL,
    status ENUM('pending', 'confirmed', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### 4. `order_items` - Store items in each order
```sql
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    meal_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (meal_id) REFERENCES meals(id)
);
```

---

## Prerequisites

Before running this project, ensure you have the following installed:

- **Web Server:** XAMPP, WAMP, MAMP, or LAMP stack
- **PHP:** Version 7.4 or higher
- **MySQL:** Version 5.7 or higher
- **Web Browser:** Chrome, Firefox, Edge, or Safari

---

## Installation & Setup

### Step 1: Clone the Repository
```bash
git clone https://github.com/yourusername/Dynamic_Restaurant.git
```

### Step 2: Move to Web Server Directory
Copy the project folder to your web server's root directory:
- **XAMPP:** `C:\xampp\htdocs\`
- **WAMP:** `C:\wamp64\www\`
- **MAMP:** `/Applications/MAMP/htdocs/`
- **Linux:** `/var/www/html/`

### Step 3: Create the Database
1. Open phpMyAdmin (`http://localhost/phpmyadmin`)
2. Create a new database named `restaurant_db`
3. Import the SQL file from `database/restaurant_db.sql`

### Step 4: Configure Database Connection
Edit `includes/db_connect.php` with your database credentials:
```php
<?php
$host = 'localhost';
$dbname = 'restaurant_db';
$username = 'root';
$password = '';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### Step 5: Run the Application
Open your browser and navigate to:
```
http://localhost/Dynamic_Restaurant/
```

---

## Technologies Used

| Technology | Purpose |
|------------|---------|
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive layout and UI components |
| JavaScript | Client-side interactivity |
| jQuery | DOM manipulation and effects |
| PHP | Server-side logic |
| MySQL | Database management |

---

## Features Checklist

### Pages
- [ ] Home Page (`index.php`)
- [ ] Menu Page (`menu.php`)
- [ ] About Us Page (`about.php`)
- [ ] Registration Page (`register.php`)
- [ ] Login Page (`login.php`)
- [ ] Cart Page (`cart.php`)
- [ ] Checkout Page (`checkout.php`)
- [ ] Receipt Page (`receipt.php`)

### Frontend Requirements
- [ ] Bootstrap template integrated
- [ ] Responsive design (mobile-friendly)
- [ ] Carousel component on home page
- [ ] Dropdown menu in navigation
- [ ] Dynamic tabs (e.g., meal categories)
- [ ] jQuery effect implemented (fade/slide/animation)

### Backend Requirements
- [ ] PHP include for header
- [ ] PHP include for footer
- [ ] Database connection established
- [ ] Users table created and functional
- [ ] Meals table created and functional
- [ ] Orders table created and functional
- [ ] Order items table created and functional

### Functionality
- [ ] User registration working
- [ ] User login working
- [ ] Meals displayed from database
- [ ] Add to cart functionality
- [ ] Place order functionality
- [ ] Payment method selection (Online/Delivery)
- [ ] Order receipt generation

---

## Sample Cameroonian Meals

| Meal Name | Description | Price (XAF) |
|-----------|-------------|-------------|
| Ndole | Bitterleaf stew with peanuts and meat | 2,500 |
| Eru | Vegetable soup with waterleaf | 2,000 |
| Achu | Cocoyam fufu with yellow soup | 1,800 |
| Koki | Steamed bean pudding | 1,500 |
| Mbongo Tchobi | Black spice fish stew | 3,000 |
| Poulet DG | Fried chicken with plantains | 3,500 |
| Egusi Soup | Melon seed soup | 2,200 |
| Soya | Grilled spiced meat skewers | 500 |

---

## License

This project is developed for educational purposes as part of the CEC319 course at the University of Buea.

---

## Contributors

- [Your Name] - [Your Matricule]
- [Team Member 2] - [Matricule]
- [Team Member 3] - [Matricule]

---

**Note:** All group members must actively participate in the design and coding of the project.
