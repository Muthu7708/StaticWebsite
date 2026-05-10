
<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <link rel="stylesheet" href="homestyle.css">
    <style>
        
        .logo img{
            height:150px;
            width:150px;
            border-radius:50%;
            margin-top:10px;
        }
        .header-container{
            background-color:rgba(135, 185, 202, 0.8);
            display:flex;
            flex-direction: row;
            align-items:center;
            width: 100%;
            justify-content:space-between;
        }
        .container{
            display:flex;
            flex-direction:column;
            background-color:rgba(135, 185, 202, 0.8)

        }
        .title{
            margin-right:150px;
            margin-bottom:80px;
            
            }
        .logo {
            margin-left:150px;
        }
        .navbar{
            width:100%;
            background-color:rgb(64, 177, 206);
            padding: 10px;
        }
        
        .title h4{
            margin-bottom:10px;
            margin-top:10px;
        }
        .nav-links{
            display:flex;
            justify-content: center;
            gap:20px;
        }
        .nav-links a{
            color:white;
            text-decoration:none;
            font-size:18px;
        }

    </style>
</head>
    <body>
        <div class = "container">
            <div class="navbar">
                <div class="nav-links">
                    <a href="Home.php">Home</a>
                    <a href="About.php">About</a>
                    <a href="Details.php">Details</a>
                    <a href="Contact.php">Contact Us</a>
                </div>
            </div>
            <div class = "header-container">
                <div class = "logo" >
                    <img src = "images/background.jpg" alt="Logo"></img>
                </div>
                <div class = "title" >
                    <h4>CONTACT</h4>
                    <div>
                        <p>Contact: 1234567890</p>
                        <p>Email:muthu@gmail.com</p>
                        <p>Website: www.example.com</p>
                    </div>
                </div>
                <div class = "title" >
                    <h4>Address</h4>
                    <div>
                        <p>123 Main Street</p>
                        <p>City, State 12345</p>
                        <p>Chennai, Tamil Nadu 600001</p>
                    </div>
                </div>
                <div class = "title" >
                    <h4>Projects</h4>
                    <div>
                        <p>Project 1</p>
                        <p>Project 2</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
    
</html>