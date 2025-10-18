<?php require_once 'db_connect.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact — Joseph</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
<div class="container">
<h1>Joseph</h1>
<p class="tagline">Web Developer &amp; IT Specialist</p>
<nav>
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="projects.php">Projects</a>
<a href="contact.php">Contact</a>
</nav>
</div>
</header>
<main class="container">
<section class="content">
<h2>Contact Me</h2>
<p>If you'd like to get in touch, send me a message below.</p>


<?php if (!empty($_GET['success']) && $_GET['success'] == '1'): ?>
<div class="notice success">Message sent. Thank you!</div>
<?php endif; ?>


<form action="send_message.php" method="post">
<label for="name">Name</label>
<input type="text" id="name" name="name" required>


<label for="email">Email</label>
<input type="email" id="email" name="email" required>


<label for="message">Message</label>
<textarea id="message" name="message" rows="6" required></textarea>


<button type="submit">Send Message</button>
</form>
</section>
</main>
<footer>
<div class="container">
<p>© <?php echo date('Y'); ?> Joseph</p>
</div>
</footer>
</body>
</html>