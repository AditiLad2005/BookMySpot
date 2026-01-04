# BookMySpot - Parking Management System


**"Park Your Worries Away!"** - A comprehensive web-based parking management system that allows users to book, manage, and track parking spots in real-time.

## 🚗 Features

### User Authentication
- **User Registration**: Secure signup with name, email, vehicle ID, and password
- **User Login**: Authentication system with session management
- **Password Security**: Encrypted password storage using PHP's password hashing
- **Session Management**: Secure user sessions

### Parking Management
- **Real-time Lot Visualization**: Interactive parking lot layout showing available/booked spots
- **Live Status Updates**: Dynamic display of parking spot availability
- **Instant Booking**: Click-to-book parking spots with confirmation system
- **Booking Release**: Option to release booked parking spots

### Ticket System
- **Color-coded Tickets**: Different ticket types based on booking status
  - **Green Ticket** (`green.php`): Successful parking confirmation
  - **Red Ticket** (`redt.php`): Time-limited booking with countdown timer
  - **Grey Ticket** (`greyt.php`): Temporary ticket status
- **Detailed Ticket Information**: 
  - Unique Ticket ID
  - Vehicle ID tracking
  - Slot number assignment
  - Time tracking and cost calculation

### Booking Confirmation
- **15-minute Buffer Timer**: Users have 15 minutes to confirm their booking
- **Visual Countdown**: Circular progress indicator with timer display
- **Confirmation Dialog**: User-friendly confirmation interface

## 🛠 Technology Stack

### Backend
- **PHP**: Server-side scripting and business logic
- **MySQL**: Database for user management and parking lot data
- **Session Management**: Secure user authentication and state management

### Frontend
- **HTML5**: Modern markup structure
- **CSS3**: Responsive styling with custom themes for each ticket type
- **JavaScript**: Interactive functionality and real-time updates


### Database
- **bookmyspot**: Main database
  - `registered_users`: User account information
  - `lots`: Parking lot status and booking data

## 📁 Project Structure

```
BookMySpot/
├── index.php              # Main landing page with login/signup forms
├── login_register.php     # Authentication handling
├── connection.php         # Database connection configuration
├── lot.html              # Parking lot visualization interface
├── book_lot.php          # Parking spot booking logic
├── fetch_lots.php        # API to retrieve current lot status
├── confirmation.html     # Booking confirmation interface
├── logout.php            # User logout functionality
│
├── Ticket System/
│   ├── green.php         # Success ticket display
│   ├── greyt.php         # Alternative ticket status
│   └── redt.php          # Time-limited booking ticket
│
├── Styling/
│   ├── login.css         # Login/signup page styles
│   ├── lot.css           # Parking lot interface styles
│   ├── confirmation.css  # Confirmation page styles
│   ├── green.css         # Green ticket styles
│   ├── greyt.css         # Grey ticket styles
│   └── redt.css          # Red ticket styles
│
├── JavaScript/
│   ├── login.js          # Login/signup functionality
│   ├── lot.js            # Parking lot interactions
│   ├── confirmation.js   # Booking confirmation logic
│   ├── green.js          # Green ticket functionality
│   ├── greyt.js          # Grey ticket functionality
│   └── redt.js           # Red ticket with timer functionality
│
└── images/
    ├── home.jpg          # Homepage background
    ├── lot.jpg           # Parking lot background
    ├── green-ticket.jpg  # Green ticket design
    ├── red-ticket.jpg    # Red ticket design
    └── grey-ticket.png   # Grey ticket design
```

## 🚀 Installation & Setup

### Prerequisites
- **XAMPP** (Apache + MySQL + PHP)
- Web browser (Chrome, Firefox, Safari, Edge)

### Installation Steps

1. **Install XAMPP**
   ```
   Download and install XAMPP from https://www.apachefriends.org/
   ```

2. **Clone the Project**
   ```bash
   cd C:\xampp\htdocs\
   # Copy BookMySpot folder to htdocs directory
   ```

3. **Database Setup**
   - Start Apache and MySQL services in XAMPP Control Panel
   - Open phpMyAdmin (`http://localhost/phpmyadmin/`)
   - Create a new database named `bookmyspot`
   - Create the following tables:

   ```sql
   -- Users table
   CREATE TABLE `registered_users` (
     `id` int(11) AUTO_INCREMENT PRIMARY KEY,
     `name` varchar(100) NOT NULL,
     `email` varchar(100) UNIQUE NOT NULL,
     `vehicle_id` varchar(50) NOT NULL,
     `password` varchar(255) NOT NULL,
     `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
   );

   -- Parking lots table
   CREATE TABLE `lots` (
     `lot_id` int(11) AUTO_INCREMENT PRIMARY KEY,
     `status` enum('available','booked') DEFAULT 'available',
     `booked_by` varchar(50) DEFAULT NULL,
     `booking_start` timestamp NULL DEFAULT NULL,
     `created_at` timestamp DEFAULT CURRENT_TIMESTAMP
   );

   -- Insert initial parking lots (8 spots)
   INSERT INTO `lots` (`lot_id`, `status`) VALUES 
   (1, 'available'), (2, 'available'), (3, 'available'), (4, 'available'),
   (5, 'available'), (6, 'available'), (7, 'available'), (8, 'available');
   ```

4. **Configure Database Connection**
   - Verify database credentials in [connection.php](connection.php):
   ```php
   $con = mysqli_connect("localhost", "root", "", "bookmyspot");
   ```

5. **Launch Application**
   ```
   Open browser and navigate to: http://localhost/BookMySpot/
   ```

## 🎯 How to Use

### For New Users
1. **Sign Up**: Create an account with your vehicle details
2. **Login**: Use your email and password to access the system
3. **View Parking Lot**: Browse available parking spots
4. **Book a Spot**: Click on an available (green) parking spot
5. **Confirm Booking**: Complete the 15-minute confirmation process
6. **Get Ticket**: Receive your parking ticket with slot details

### For Returning Users
1. **Login**: Access your account
2. **Manage Bookings**: View current bookings or book new spots
3. **Release Spots**: Free up parking spots when leaving
4. **Logout**: Securely end your session

## 🎨 User Interface

### Color-Coded System
- **Green**: Available parking spots and success confirmations
- **Red**: Booked spots and time-limited bookings
- **Grey**: Alternative status and neutral elements


## 🔒 Security Features

- **Password Hashing**: Secure password storage with PHP's `password_hash()`
- **Session Management**: Secure user sessions with proper validation
- **Input Validation**: Client and server-side input validation
- **Authentication Guards**: Protected pages require user login

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

**Built for seamless parking management**

*Last Updated: January 2026*