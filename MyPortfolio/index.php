<?php
require_once 'db_connect.php';
// Fetch 3 latest projects for showcase
$stmt = $mysqli->prepare("SELECT id, title, description, link FROM projects ORDER BY id DESC LIMIT 3");
$stmt->execute();
$result = $stmt->get_result();
$featured = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Joseph — Web Developer & IT Specialist</title>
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
<section class="hero">
<h2>Hi — I build practical web apps and clean websites.</h2>
<p>I'm an IT professional who specializes in PHP, web development and problem solving.</p>
</section>


<section>
<h3>Featured Projects</h3>
<div class="grid">
<?php foreach ($featured as $p): ?>
<article class="card">
<h4><?php echo esc($p['title']); ?></h4>
<p><?php echo esc($p['description']); ?></p>
<?php if (!empty($p['link'])): ?>
<p><a href="<?php echo esc($p['link']); ?>" target="_blank">View project</a></p>
<?php endif; ?>
</article>
<?php endforeach; ?>
</div>
</section>
</main>
<footer>
<div class="container">
<p>© <?php echo date('Y'); ?> Joseph — Web Developer &amp; IT Specialist</p>
</div>
</footer>
</body>
</html>