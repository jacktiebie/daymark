<nav> 
    <div>
<a href="./index.php"><img src="./assets/images/logo.png" alt="Daymark logo" class="logo"></a>
</div>
<div>
<ul>
<li>
<a href="./index.php">Home</a></li>
<li>
<a href="./index.php#features">Features</a>
</li>
<li>
<a href="./index.php#how-it-works">How it works</a>
</li>
</ul>
</div>
<div class="button">
    <?php if (isset($_SESSION['user_id'])) {
        
    ?> 
    <a href="./dashboard.php" class="navLogin">Dashboard</a>
    <a href="./logout.php" class="navRegister">Log out</a> <?php
    } else { ?>
    <a href="./login.php" class="navLogin">Log in</a>
    <a href="./register.php" class="navRegister">Sign up</a>
    <?php } ?>
</div>


</nav>
