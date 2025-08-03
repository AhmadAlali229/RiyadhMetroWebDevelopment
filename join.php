<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <style> body {
                height: 100%;
                overflow: hidden; /* Prevent scrolling */
                 }
    </style>
    <title>Join us</title>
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
            <div class="animation start-join"></div>
        </nav>


        <!-- Main Content -->
        <div id="joinform">
            <form action="join_DB.php" method="post" id="join-form" enctype="multipart/form-data">      
                <h2>Register your account</h2>

                <h3 id="success-message">Your account has Registerd successfully.</h3>


                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="year">Year of Study:</label>
                <input type="number" id="year" name="year" min="0" required>
                
                <label for="major">Major:</label>
                <input type="text" id="major" name="major" required>
                
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" min="0" required>
                
                <label for="photo">ID Photo:</label>
                <input type="file" id="photo" name="photo" accept="image/*">

                <label for="Password">Password:</label>
                <input type="password" id="password" name="password" required>
                <button type="button" id="toggle-password" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">Show Password</button>
                <br><br>
                
                <button type="submit">Register</button>
            </form>
            
        </div>

        <!-- Footer Section -->
        <div id="footer">

        <script>
            // checks url in parameter
            const urlParams = new URLSearchParams(window.location.search);
            const message = urlParams.get('msg');

            // if "msg" is there edit style to show the sucess message
            if (message) {
                document.getElementById('success-message').style.display = 'block';
            }
        </script>
            
            <p>&copy; 2024-25 / IMSIU / CCIS <sup>TM</sup></p>
            
        </div>
        <script src="script.js"></script>

</body>
</html>
