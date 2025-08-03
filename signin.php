<!DOCTYPE html>
<html lang="en">	
<head>
    <meta charset="UTF-8">
    <style> body {
                height: 100%;
                overflow: hidden; /* Prevent scrolling */
                 }
    </style>
    <title>Sign in</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
        <!-- Header Section -->
        <div id="header">
            <div id="logos">
                <img src="img\logo1.png" alt="Metor Logo" class="logo">
                <img src="img\imamLogo.png" alt="Imamuni Logo" class="logo2">
            </div>
            <div id="contact">
                <p>Email: <a href="mailto:customercare@riyadhbus.sa">customercare@riyadhbus.sa</a></p>
                <p>
                <a href="https://x.com/RiyadhTransport?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"><img src="img/x.png" alt="Twitter" class="icon"></a>
                <a href="https://www.tiktok.com/@riyadh_transport?_t=8rf2t6afdUl&_r=1"><img src="img/tiktok.png" alt="tiktok" class="icon"></a>
                <a href="https://www.instagram.com/riyadhtransport/?hl=ar"><img src="img/insta.png" alt="Instagram" class="icon"></a>
                <a href="https://www.linkedin.com/company/riyadhtransport/"><img src="img\linkedin.png" alt="Linkedin" class="icon"></a>
                </p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav id = "menu">
            <a href="welcome.php">Welcome</a> --
            <a href="join.php">Join Us</a> --
            <a href="signin.php">Sign In</a> --
            <a href="sabic.php">SABIC Station</a>
            <div class="animation start-sign"></div>
        </nav>


        <!-- Main Content -->
        <div id="singin-content">
            <form id="sign-in-form" action="loginchecker.php" method="post">     
            <h2>Sign In</h2>

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <button type="button" id="toggle-password" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">Show Password</button>
                <br><br>
                
                <button type="submit">Sign In</button>
            </form>
            
        </div>

        <!-- Footer Section -->
        <div id="footer">
            <p>&copy; 2024-25 / IMSIU / CCIS <sup>TM</sup></p>
            <a href="#header" class="back-to-top">Back to Top</a>
        </div>
        <script src="script.js"></script>

</body>
</html>
