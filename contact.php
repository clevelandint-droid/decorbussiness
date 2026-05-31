<html>
    <head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="portfolio.php">Portfolio</a>
    <a href="services.php">Services</a>
    <a href="contact.php">Contact</a>
    <a href="payement.php">Payments</a>
</nav>

<section class="section">
    <h2>Book Your Event</h2>

    <form action="submit_form.php" method="POST" class="contact-form">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <select name="service">
            <option>Wedding Decoration</option>
            <option>Birthday Decoration</option>
            <option>Corporate Event</option>
            <option>Interior Decoration</option>
        </select>

        <input type="date" name="event_date">

        <input type="text" name="location" placeholder="Event Location">

        <select name="budget">
            <option>Below UGX 500,000</option>
            <option>UGX 500,000 - 1,500,000</option>
            <option>UGX 1,500,000 - 3,000,000</option>
            <option>Above UGX 3,000,000</option>
        </select>

        <textarea name="message" placeholder="Tell us about your event"></textarea>

        <button type="submit">Submit Booking</button>
    </form>
</section>

<section class="section">
    <h2>Contact Information</h2>

    <p>📞 +256707140136</p>
    <p>📧 cleverbyamugisha2@gmail.com</p>
    <p>📍 Kampala, Uganda</p>
</section>

</html>