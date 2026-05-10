
<!DOCTYPE html>
<html>

<head>
    <title> About page</title>
    <link rel="icon" type="image/x-icon" href="images/img1.jpg">
    <link rel="stylesheet" href="homestyle.css">
    <style>
        
        .About-header{
            display:flex;
            flex-direction:row;
            gap:20px;
            padding:20px;
            background-color:rgba(28, 45, 50, 0.43);
            border-radius:10px;
            margin: 0 auto; 
            width:100%;
        }
        .About-title{
            font-size:30px;
            font-weight:bold;
            /* margin-right: 50%; */
        }
        .divider{
            width:2px;
            background-color:rgba(4, 12, 14, 0.8);
            margin-left: 60px;
        }
        .header-txt{
            font-size:18px;
            line-height:1.5;
        }
        .about-section{
            width:80%;
            margin:20px 20px;
            display:flex;
            align-items:flex-start;
            gap:20px;
        }
        .about-content p{
            margin-bottom:20px;
            line-height:2;
        }
        .about-content h2{
            font-size:24px;
            margin:20px;
        }
    </style>
</head>
    <body>
        <div class = "Navbarpage">
            <?php include 'header.php'; ?>
        </div>
        <div class= "main-container">
            <div class="About-header">
                <div class = "About-title"> About Me</div>
                <div class = "divider"> </div>
                <div class="header-txt" >
                    I completed B.Sc Mathematics.
                    Currently learning PHP, JavaScript, Html.
                </div>
            </div>
            <div class= "about-content">
                <h2>My Journey in Web Development</h2>
                <div class = "about-section"> 
                    <div class="about-image">
                        <img src="images/img2.jpg" alt="My Image" style="width:200px; height:200px; border-radius:50%; margin-bottom:20px;">
                    </div>
                    <div class="about-text">
                        <p>
                            I started my journey in web development with a passion for creating interactive and user-friendly websites. 
                            Over the years, I have honed my skills in various programming languages and frameworks, allowing me to build dynamic and responsive web applications.
                        </p>
                        <p>
                            My experience includes working on projects that range from simple static websites to complex web applications. 
                            I am constantly learning and staying updated with the latest trends and technologies in the web development industry to ensure that I can deliver high-quality solutions to my clients.
                        </p>
                    </div>
                </div>
                <div class = "about-section"> 
                    <div class="about-image">
                        <img src="images/img3.jpg" alt="My Image" style="width:200px; height:200px; border-radius:50%; margin-bottom:20px;">
                    </div>
                    <div class="about-text">
                        <p>
                            I have a strong foundation in web development principles and best practices. 
                            My goal is to create engaging and efficient web experiences that meet the needs of both users and businesses.
                        </p>
                        <p>
                            I am excited to continue my journey in web development and look forward to taking on new challenges and opportunities in this ever-evolving field.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php  include 'footer.php' ?>
    </body>
</html>