# Issue 1 - Foundation and Authentication

Step 1 — Establish the project structure
First, create this directory structure in your project repository:
shop-manager/
│
├── index.php
├── .htaccess
│
├── config/
│   ├── app.php
│   └── database.php
│
├── api/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── google-login.php
│   │
│   └── shops/
│       ├── create.php
│       ├── update.php
│       └── current.php
│
├── includes/
│   ├── auth.php
│   ├── functions.php
│   └── bootstrap.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── app.js
│   │   ├── api.js
│   │   └── auth.js
│   └── images/
│
└── uploads/
    └── logos/


The structure separates the frontend, backend, configuration and reusable functions.

We will use PHP primarily as a lightweight API and application entry point. The interface and interactions will be JavaScript.
Step 2 — Create the MySQL database tables
Open Bluehost → phpMyAdmin → your existing database → SQL.

Execute the following SQL script. We'll use the sm_ prefix to keep our tables separate from other applications.

-- SHOP MANAGER: ISSUE 1
-- Database foundation

CREATE TABLE sm_users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NULL,
    google_id VARCHAR(191) NULL UNIQUE,
    profile_photo VARCHAR(500) NULL,
    status ENUM('active', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE sm_shops (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    logo VARCHAR(500) NULL,
    address VARCHAR(255) NULL,
    phone VARCHAR(30) NULL,
    currency CHAR(3) NOT NULL DEFAULT 'USD',
    timezone VARCHAR(50) NOT NULL DEFAULT 'Africa/Kinshasa',
    created_by BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_shop_creator
        FOREIGN KEY (created_by)
        REFERENCES sm_users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


CREATE TABLE sm_shop_users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shop_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    role ENUM('owner', 'manager', 'cashier')
        NOT NULL DEFAULT 'owner',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_shop_user (shop_id, user_id),

    CONSTRAINT fk_membership_shop
        FOREIGN KEY (shop_id)
        REFERENCES sm_shops(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_membership_user
        FOREIGN KEY (user_id)
        REFERENCES sm_users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;



What these three tables accomplish
Table	Responsibility
sm_users	Stores application users and authentication information.
sm_shops	Stores individual business profiles.
sm_shop_users	Connects users to businesses and defines permissions.
This structure supports multiple businesses per owner and multiple authorized users per business.
Database foundation
Step 3 — Verify the environment
Before writing the backend, let's verify that Bluehost supports the PHP version and extensions we need.

Create a temporary file called check.php in your project root:

<?php
echo "PHP Version: " . PHP_VERSION . "<br>";

$extensions = [
    'pdo',
    'pdo_mysql',
    'openssl',
    'fileinfo'
];

foreach ($extensions as $extension) {
    echo $extension . ': ';
    echo extension_loaded($extension) ? 'Available' : 'Missing';
    echo '<br>';
}



Visit:

https://app.congoempire.org/check.php

Delete this file after testing.
What I need from you now
Please complete these two actions:
1. Create the project folders.
2. Execute the SQL script and verify that all three tables were created.
Then tell me:
- Did the SQL execute successfully?
- What PHP version does Bluehost report?
Next: We'll implement the database connection (database.php), reusable backend functions and authentication API.

Let's get Issue #1 working before moving on.