<?php
require_once 'db_connect.php';
// Fetch all projects
$stmt = $mysqli->prepare("SELECT id, title, description, link FROM projects ORDER BY id DESC");
$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Projects — Joseph</title>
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
<section>
<h2>Projects</h2>
<div class="grid">
<?php foreach ($projects as $p): ?>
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
<p>© <?php echo date('Y'); ?> Joseph</p>
</div>
</footer>
</body>
</html>