# Second-Hand Book Exchange Platform

This project is a web-based application developed for the CENG361 Web Programming course. It is designed to allow students to exchange or sell second-hand textbooks.

The application is built using native PHP, MySQL, HTML, and CSS, without the use of any external frameworks, complying with the course restrictions.

## Group Members

This project is created by the following students:

1. Ahmet Talha Akyol - 230201006
2. Yusuf Buğra Yaman   - 230205021
3. Anıl Güngör - 230205003

## Project Description (Topic 11)

This system addresses Topic 11: Second-Hand Book Exchange Platform. It provides a digital marketplace where users can upload book details, search for materials.

### Core Functionality & Course Constraints

- Resource Availability Rule: The system implements the required "resource consumption" logic. When an offer for a book is accepted, that book is legally marked as "Sold" in the database. It effectively becomes unavailable for future offers, ensuring real-time data consistency.
- Persistent Storage: All user data, book listings, and offer histories are permanently stored in a MySQL database.
- User Interaction: The system supports complex interactions including registration, dynamic searching, and a bilateral offer system (swap or cash).

## Features

- User Management: Secure Sign-up and Login processes using password hashing.
- Profile System: Users can manage their inventory and view incoming/outgoing offers.
- Book Management: Users can add books with details (Title, Author, Category, Condition, Price, Image) and delete their own listings.
- Search Mechanism: A search bar allows filtering books by title or author.
- Offer System: Users can propose a "Book Trade" (offering their own book) or a "Cash Purchase".
- Transaction Status: Offers have states (Pending, Accepted, Rejected). Accepted offers lock the item preventing double-spending.
- Admin Panel: Manage book and access statistics

## Technical Stack

- Backend: PHP (Native)
- Database: MySQL (PDO Connection)
- Frontend: HTML5, CSS3 (Bootstrap 5), JavaScript
- Server: Apache (XAMPP/WAMP)

## Installation and Setup

Since this project runs on a local machine, please follow these steps to initialize the database:

1. Copy the project folder to your server's root directory (e.g., htdocs).
2. Open phpMyAdmin and create a new database named "bookexchange".
3. Import the "bookexchange.sql" file into this database.
4. Update "db.php" if your database credentials different from the default (root/empty).
5. Open your browser and navigate to the project folder (e.g., localhost/book-exchange).
