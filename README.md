
# Cusina Libre Ordering and Management System

## IT-ELEC 1 (PHP) Final Project

### Group RAB

## Group Members

| Name | Role |
|---|---|
| Jaiso Baguio | Project Lead and Integrator / QA and Documentation |
| Christopher Ravina | Database and Backend Developer |
| Louie Abanid | Frontend and Blade Developer |

## Project Overview

Cusina Libre is a web-based ordering and management system
designed for a neighborhood carinderia. The system allows
customers to browse the daily menu, check remaining servings,
place pickup orders, and track their order status.

The system also allows carinderia staff to manage menu items,
monitor available servings, and update customer orders.

## Assigned Scenario

Neighborhood Carinderia

## Technology Stack

- PHP
- Laravel
- MySQL
- Blade Templates
- Bootstrap
- XAMPP
- Composer
- Git and GitHub

## Planned Features

- Responsive customer website
- Database-driven daily menu
- Menu search and category filtering
- Food availability and remaining servings
- Pickup ordering system
- Automatic deduction of available servings
- Order status tracking
- Contact Us form
- Admin menu management
- Admin order management
- JSON catalog API
- Form validation and session management

  Milestone Checklist

- [x] M1 - Project Proposal
- [x] M2 - Database Design and Project Setup
- [x] M3 - Blade Layout and Public Pages
- [x] M4 - Orders with a Database Transaction
- [x] M5 - Management Pages and Web Service
- [ ] M6 - Final System and Documentation
- [ ] M7 - Individual Written Defense

## Project Status

Milestone 1 - Project planning and repository setup.

Milestone 2 - Database Design and Project Setup

### Implemented Features

- Laravel project installation and configuration
- MySQL database integration using XAMPP
- Database migrations and foreign key constraints
- Eloquent models and relationships
- Database seeders with 7 categories and 12 menu items
- Entity Relationship Diagram (ERD)
- Environment configuration and installation instructions

### Database Tables

- categories
- menu_items
- orders
- order_items
- contact_messages

Milestone 3 - Blade Layout and Public Pages

### Implemented Features

- Laravel project installation and configuration
- MySQL database integration using XAMPP
- Database migrations and foreign key constraints
- Eloquent models and relationships
- Database seeders with 7 categories and 12 menu items
- Entity Relationship Diagram (ERD)
- Environment configuration and installation instructions

### Database Tables

- categories
- menu_items
- orders
- order_items
- contact_messages

### Milestone Tag

https://github.com/JaisoBaguio/IT-ELEC1-RAB/tree/m2

Milestone 4 - Orders With a Database Transaction
### Implemented Features

- Customer pickup ordering form
- Customer information and quantity validation
- Multiple food items in a single order
- Automatic order total calculation
- Unique order reference number generation
- Database transactions using DB::transaction()
- Automatic deduction of available food servings
- Row locking using lockForUpdate()
- Insufficient inventory validation
- Transaction rollback on failure
- Successful order flash messages
- Session-based remembered order reference
- Customer order tracking page

### Database Transaction

The ordering process updates three database tables:

- orders - Stores customer order information.
- order_items - Stores ordered food items and quantities.
- menu_items - Updates remaining available servings.

All database operations are performed within a single
transaction to maintain data consistency and prevent
incomplete orders.

### Order Statuses

- Pending
- Preparing
- Ready for Pickup
- Completed

### Ordering Pages

- /orders/create - Place Order
- /orders/status - Track Order

Milestone 5 - Administrator Management

The administrator can perform the following operations:

- Secure administrator login and logout
- View administrator dashboard
- Create, read, update and delete menu items
- Manage food prices and available servings
- Update customer order statuses
- Validate submitted information

### Administrator Pages

- /admin/login
- /admin
- /admin/menu
- /admin/orders

## JSON Web Service

Endpoint: /api/catalog

HTTP Method: GET

Response Format: JSON

The endpoint returns menu items, categories, descriptions,
prices, available servings and availability from the database.
