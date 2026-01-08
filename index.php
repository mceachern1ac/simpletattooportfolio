<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Wowiezow - Tattoo Portfolio</title>
  <link rel="stylesheet" href="tattooportfolio/style.css">
</head>
<body>
  <div class="background"></div>
  <div class="logo-watermark">(INSERT NAME OF BUSINESS)</div> //this is a semitransparent watermark that sits behind the main text area
  <div class="content">
    <header>
      <h2><i>digital portfolio</i></h2>
      <h3>(your name))</h3>
      <h4>(more details)</h4>
      <p class="location">
        Located in (your areas)<br>
        <span>(location and shop address)</span>
      </p>
      <nav>
        <a href="(link to booking websites)" target="_blank">booking website</a> |
        <a href="mailto:(your email)">email</a> |
        <a href="(instagram link)" target="_blank">instagram</a> |
        <a href="(tiktok link)" target="_blank">tiktok</a> |
        <a href="(linkedin link)" target="_blank">linkedin</a>
        <a href="(shop website)" target="_blank">shop</a>
      </nav>
    </header>
    <main>
      <div class="grid">
        <?php include 'gallery.php'; ?>
      </div>
    </main>
  </div>
</body>
</html>
