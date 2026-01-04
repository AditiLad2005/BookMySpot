
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking System</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <header>
        <h1 class="heading">BookMySpot</h1>
        <h3 class="title">
            Park Your Worries Away!<br>
            <h4>Sign Up to Secure Your Spot now</h4>
        </h3>
    </header>




    <!-- Container div -->
    <div class="container">
        <!-- Slider button section for login/signup switch -->
        <div class="slider"></div>
        <div class="btn">
            <button class="login">Login</button>
            <button class="signup">Signup</button>
           


        </div>




        <!-- Form section containing login and signup forms -->
        <div class="form-section">
            <!-- Login form -->
             <form method="POST" action="login_register.php">
            <div class="login-box">
                <input type="email" class="email ele" placeholder="youremail@email.com" name="email">
                <input type="password" class="password ele" placeholder="Enter password" name="password">  
               
       


                <button class="clkbtn login-btn" name="login">Login</button>
            </form>
            </div>




            <!-- Signup form -->
            <form method="POST" action="login_register.php">
            <div class="signup-box">
                <input type="text" class="name ele" placeholder="Enter your name" name="name">
                <input type="email" class="email ele" placeholder="youremail@email.com" name="email">
                <input type="type" class="vehicle-id ele" placeholder="Enter vehicle id" name="vehicle_id">


                <input type="password" class="password ele" placeholder="Enter password" name="password">
               
                <button class="clkbtn signup-btn" name="signup">Signup</button>
            </form>
            </div>
        </div>
    </div>
   
   
   
    <script src="login.js"></script>
    <a href="index.php"></a>
</body>
</html>