# Stadium Ticket Booking System (STBS-24)

## Project Overview
The Stadium Ticket Booking System is a comprehensive web application designed to facilitate seamless booking of stadium seats for upcoming matches, along with an integrated food ordering service. Users can register accounts, log in, browse available matchdays, select seats from an interactive stadium layout, pre-order food and beverages, and complete transactions through a secure-looking mock payment portal. The system also generates an E-Ticket summarizing the booking details.

## Key Features
- **User Authentication:** Sign-up and Sign-in functionality to maintain user sessions and track individual bookings.
- **Interactive Seat Selection:** A visual stadium layout mapping different sections (e.g., East Lower, West Upper) to varying price tiers. Users can dynamically pick and unpick individual seats (up to 100 per section) and see real-time price calculation.
- **Matchday Management:** Users can toggle between different matchdays (e.g., Matchday 1, Matchday 2) to see details regarding the teams playing, date, and time.
- **In-Stadium Food Services:** A fully functional mock shopping cart system for stadium food (Pizzas, Burgers, Beverages, etc.) where users can select sizes, types (Veg/Non-Veg), and proceed to a separate checkout.
- **Mock Payment Gateway:** A payment portal simulating transactions with various payment methods (GPay, Visa, Mastercard, PayPal).
- **E-Ticket Generation:** Automatically generated E-Tickets providing booking ID, match details, selected seats, section, and user information post-payment.
- **Admin Record Viewing:** Backend PHP scripts for viewing user records, booking records, and service order histories.

## Tech Stack Used
* **Frontend:**
  * **HTML5:** Structures the web pages and defines elements like forms, seat grids, and the food cart.
  * **CSS3:** Handles responsive layouts, UI aesthetics, hover effects, and conditional coloring (e.g., booked seats shown in red, selected in green).
  * **JavaScript (Vanilla):** Powers the client-side logic. It manages state (e.g., storing `selectedSeats` in `localStorage`), calculates total prices dynamically, interacts with the mock payment gateway, generates the E-Ticket, and handles asynchronous API calls (using `fetch`) to the backend.
* **Backend:**
  * **PHP:** Processes form submissions, acts as the API layer to receive JSON payloads from the frontend via `POST` requests, handles database connections, and serves data for administrative views.
* **Database:**
  * **MySQL:** Stores persistent data related to users, bookings, and food service orders.

## File Structure & Details

### Frontend Pages
- `index.html` / `signin.html`: The entry points for user authentication, containing the login form.
- `signup.html`: The registration form where users can create an account providing basic details.
- `booking.html`: The core interactive page displaying the stadium layout, match details, and the grid for seat selection.
- `payment.html`: The checkout page handling mock transactions and displaying the final E-Ticket.
- `services.html`: The food ordering portal presenting the menu and an interactive shopping cart.
- `foodpayment.html`: A dedicated checkout page for the food services.
- `about.html`: Contains informational content about the project/stadium.
- `records.html`: Likely a navigational page pointing to various backend data viewing scripts.

### CSS & JS Assets
- `booking.css`, `home.css`, `services.css`, `about.css`, `foodpayment.css`, `records.css`: Specific stylesheets tailoring the design of their respective HTML counterparts.
- `booking.js`, `services.js`, `foodpayment.js`: Specific logic controllers handling DOM manipulation and `localStorage` state management for their respective features.

### Backend Scripts (PHP)
- `login.php`, `signin.php`: Authenticates existing users against the database.
- `signup.php`: Inserts new user registrations into the database.
- `insertBooking.php`: A JSON-based API endpoint that accepts ticket booking payloads from the frontend and inserts them into the `booking` table.
- `insertServices.php`: An API endpoint that records food service orders linked to a specific booking ID.
- `deleteBooking.php`: Script to remove an existing booking.
- `userrecords.php`, `bookingrecords.php`, `servicesrecords.php`, `bookedservices.php`: Administrative scripts used to query the database and render HTML tables displaying the stored records.
- `test.php`, `new.php`: Likely testing or developmental sandbox files.

### Media (Images)
- `layout.jfif`, `stadium.jfif`, `background.jfif`: Structural and background images for the UI.
- `f1.jfif` to `f6.jfif`: Thumbnails for the food menu (Pizza, Burger, Sandwich, etc.).
- `gpay.jfif`, `visa.png`, `mastercard.png`, `paypal.png`: Logos used in the mock payment portal.

## Database Schema
The project primarily utilizes a MySQL database named `stadiumbooking`. (Note: The login script makes a reference to a database named `LOGIN`, implying there may be isolated schemas or an inconsistency during development).

### 1. Table: `user`
Stores information about registered users.
* `username` (VARCHAR)
* `email` (VARCHAR)
* `password` (VARCHAR)
* `gender` (VARCHAR)
* `userid` (VARCHAR) - Uniquely generated ID during signup.
* `firstName` (VARCHAR)
* `lastName` (VARCHAR)

### 2. Table: `booking`
Stores ticket transaction details.
* `method` (VARCHAR) - The payment method used (e.g., Visa, GPay).
* `seats` (VARCHAR) - Comma-separated list of selected seats (e.g., S1, S4).
* `username` (VARCHAR) - The user who made the booking.
* `email` (VARCHAR)
* `phone` (VARCHAR)
* `match_date` (VARCHAR) - Date of the match.
* `match_details` (VARCHAR) - Details like "FCG vs OFC".
* `bid` (VARCHAR) - The generated Booking ID (e.g., #BID12345).

### 3. Table: `services`
Stores details of the food ordered in relation to a booking.
* `book_id` (VARCHAR) - Reference to the Booking ID (`bid`).
* `price` (VARCHAR) - Total price of the food ordered.
* `food` (VARCHAR) - Details/JSON of the food items ordered.

*(In the `login.php` script, there is also an interaction with a `signin` table located in a `LOGIN` database, which stores `username`, `email`, and `password`).*
