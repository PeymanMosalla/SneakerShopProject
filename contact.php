<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Shoe Store</title>
  <link rel="stylesheet" href="./assets/css/contact.css">
</head>
<body>
  
    <?php include "./includes/navbar.php"?>
  <div class="contact-container">
    <h2>Contact Us</h2>
    <p>We’d love to hear from you! Please fill out the form below and we will get in touch as soon as possible.</p>
    
    <form action="send-message.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <div class="info">
      <p>Email: support@shoestore.com</p>
      <p>Phone: +1 234 567 890</p>
      <p>Address: 123 Sneaker Street, Fashion City</p>
    </div>
  </div>
  <?php include "./includes/footer.php"?>
</body>
</html>
