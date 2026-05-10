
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
                <div class = "edu-title"> Educational Qualification</div>
                <div class="edu-container">
                    <div class="table-container">
                        <table class="Studies-data">
                            <thead class = "">
                                <th>Cource</th>
                                <th>Year</th>
                                <th>Percentage</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>SSLC</td>
                                    <td>2011</td>
                                    <td>82%</td>
                                </tr>
                                <tr>
                                    <td>SSLC</td>
                                    <td>2013</td>
                                    <td>75%</td>
                                </tr> <tr>
                                    <td>SSLC</td>
                                    <td>2016</td>
                                    <td>64%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="education-section">
                <div class = "edu-title"> Skills</div>
                <div class="edu-container">
                    <div class="table-container">
                        <table class="Studies-data">
                            <thead>
                                <th>Programming Languages</th>
                                <th>Frameworks</th>
                                <th>Tools</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Python</td>
                                    <td>React</td>
                                    <td>Git</td>
                                </tr>
                                <tr>
                                    <td>Javascript</td>
                                    <td>Laravel</td>
                                    <td>Selinium</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            
            </div>
        </div>
        <?php  include 'footer.php' ?>
    </body>
</html>