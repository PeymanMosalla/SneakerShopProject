<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    list-style: none;
    text-decoration: none;
}

:root{
    --main-color:  #d1cfcf;
    --font-color: #1a1616;
    --button-color :#b00202;
    --sec-color:#ebe7e7; 
}


.footer {
  background: var(--font-color);
  color: var(--sec-color);
  padding: 40px 20px 20px;
  margin-top: 50px;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 30px;
  max-width: 1200px;
  margin: auto;
}

.footer h3, .footer h4 {
  color: var(--button-color);
  margin-bottom: 15px;
}

.footer p, .footer a {
  font-size: 14px;
  color: var(--sec-color);
  line-height: 1.6;
}

.footer a {
  text-decoration: none;
  transition: color 0.3s;
}

.footer a:hover {
  color: var(--button-color);
}

.footer-links ul {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 8px;
}

.footer-bottom {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid var(--sec-color);
  margin-top: 20px;
  font-size: 13px;
}

</style>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-about">
      <h3>ShoeStore</h3>
      <p>Your trusted sneaker shop for quality and style. Step into comfort with us!</p>
    </div>
    
    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    
    <div class="footer-contact">
      <h4>Contact Info</h4>
      <p>Email: info@shoestore.com</p>
      <p>Phone: +1 234 567 890</p>
      <p>Address: Berlin, Germany</p>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 ShoeStore. All rights reserved.</p>
  </div>
</footer>
