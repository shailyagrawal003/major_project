
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Mini YouTube - Contact Us</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="contact.css"/>


</head>
<body>
  <header>  
    <nav>
      <div class="logo">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdEjIsQcn8NwYWhwISL74xXLGtRHeW1Mn67g&s" height="20px" width="20px" class="logo">
        Mini <span>YouTube</span>
      </div>
      <div class="theme">
        <img src="https://media.istockphoto.com/id/2168774111/vector/avatar-or-person-sign-profile-picture-portrait-icon-user-profile-symbol.jpg?s=612x612&w=0&k=20&c=6qw1LRG53z00RXJnVKQC58W7XnW2gdQfGBIR43E97Oc=" height="20px" width="20px" style="border-radius: 50%;">
      </div>
    </nav>
  </header>
  
<aside class="sidebar">
    <a href="index.php"><i class="fa fa-home"></i> Home</a>
  
  
        <a href="shorts.php">Shorts</a>
        <a href="tmkoc.php">Serial tmkoc</a>
        <a href="register.php">Registeration form</a>
          <a href="contact.php">Contact</a>
            
        <a href="aboutus.php">About Us</a>
        

  </aside>
  <main class="content-area">
    <section class="contact-container">
     
    
      
      <form action="process_contact.php" method="POST" class="contact-form">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" placeholder="Enter your name" required>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
          <label>Message</label>
          <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>
        </div>

        <button type="submit" class="btn-submit">Send Message</button>
      </form>
    </section>
  </main>

  <footer>
    <p>© 2025 Mini YouTube | Designed for Video Management System</p>
  </footer>
</body>
</html>