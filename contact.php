
<!DOCTYPE html>
<html>

<head>
    <title> Personal information</title>
    <link rel="stylesheet" href="homestyle.css">
    
</head>
    <body>
        <div class = "Navbarpage">
            <?php include 'header.php'; ?>
        </div>
        <div class= "main-container">
            <div class="education-section">
                <div class = "edu-title"> Contact Information</div>
                <div class="home-container">
                    <div class="contact-container">
                        <h4>Contact Details</h4>
                        <div class="data-box">
                            <div class="label">Email :</div>
                            <div class="value">muthu@gmail.com</div>
                        </div>
                        <div class="data-box">
                            <div class="label">Phone :</div>
                            <div class="value">9876543210</div>
                        </div>
                        <div class="data-box">
                            <div class="label">Location :</div>
                            <div class="value">Chennai</div>
                        </div>
                        <div class="data-box">
                            <div class="label">Location :</div>
                            <div class="value">Chennai</div>
                        </div>
                    </div>
                    <div class ="map-container">
                        <h4 class="subtitle">Location Map</h4>
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3910.1234567890123!2d80.2707183152605!3d13.082680000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5267c123456789%3A0xabcdef1234567890!2sChennai%2C%20Tamil%20Nadu%2C%20India!5e0!3m2!1sen!2sus!4v1234567890123"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
        <?php  include 'footer.php' ?>
    </body>
</html>