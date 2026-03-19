<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Local Work Service Finder</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>

<div class="logo">
Local Service Finder
</div>

<nav>
<a href="login.php">Login</a>
<a href="register.php" class="register">Register</a>
</nav>

</header>


<section class="hero">

<h1>Find Trusted Local Workers</h1>
<p>Plumber, Electrician, Carpenter and more near you</p>

<div class="search-box">

<form action="search.php" method="GET">

<input type="text" name="service" placeholder="What service do you need?">

<select name="location">
<option value="">Select Location</option>
<option value="Colombo">Colombo</option>
<option value="Jaffna">Jaffna</option>
<option value="Kandy">Kandy</option>
<option value="Batticaloa">Batticaloa</option>
<option value="Kilinochchi">Kilinochchi</option>
<option value="Galle">Galle</option>
</select>

<button type="submit">Search</button>

</form>

</div>

</section>


<section class="categories">

<h2>Popular Services</h2>

<div class="category-grid">

<div class="card">🔧 Plumber</div>
<div class="card">💡 Electrician</div>
<div class="card">🪚 Carpenter</div>
<div class="card">🎨 Painter</div>
<div class="card">🧹 Cleaner</div>
<div class="card">🚚 Moving Help</div>

</div>

</section>


</body>
</html>