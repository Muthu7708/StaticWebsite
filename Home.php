
<!DOCTYPE html>
<html>

<head>
    <title> Personal information</title>
    <link rel="stylesheet" href="homestyle.css">
    <link rel="icon" type="image/x-icon" href="images/img1.jpg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        .banner{
            width:100%;
            margin: auto;
        }
        .homepage-container{
            display:flex;
            flex-direction:row;
            gap:20px;
            padding:20px;
        }
        .text-box{
            background-color:white;
            border-radius:10px;
            padding:20px;
            flex:1;
            height:300px;
            overflow:scroll;
        }
        .text-title{
            font-size:20px;
            font-weight:bold;
            margin-bottom:10px;
        }
        .project-banner{
            width:100%;
            height :250px;
            position: relative;
        }

        .project-banner img{
            width:100%;
            height:90%;
            border-radius:10px;
            object-fit:cover;
            opacity:0;
            transition:opacity 1s ease-in-out;
            position:absolute;
            top:0;
            left:0;
        }
        .project-banner img.active{
            opacity:1;
        }
        .rotators{
            width:100%;
            overflow:hidden;
            background:#ddd;
            padding:20px 0;
        }
        .img-rotators{
            display:flex;
            gap:20px;
            width:max-content;
            /* animation: continuousScroll 1s linear infinite; */
            /* animation: scroll 15s linear infinite alternate; */
        }
        .img-rotators img{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:10px;
            background:white;
            padding:10px;
            /* flex-shrink:0; */
        }
        .img-rotators:hover{
            animation-play-state: paused;
        }
        @keyframes continuousScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-140px); }
        }

        
        /* @keyframes rotateMove{
            from{
                transform: translateX(-500px);
                
            }
            to{
                transform: translateX(500px);
            }
        } */

    </style>
</head>
    <body>
        <div class = "Navbarpage">
            <?php include 'header.php'; ?>
        </div>
        <div class= "main-container">
            <div class= 'dcontainer'>
                <div class = "banner">
                    <?php include 'banner.php'; ?>
                </div>
                <div class="homepage-container">
                    <div class="text-box">
                        <div class = "text-title"> Web designing</div>
                        <div class="text-value" >Experience a Powerful Online Presence - Are you looking for attractive and effective web design? Yamee Cluster as a leading Web Designing Company in Chennai, India, offers Web Development, e-Commerce Website Design and Development, Website Maintenance and SEO for clients all over the world. With a team of highly skilled professionals, we have catered to various Corporate and Small Business Enterprises for their Website Design and SEO requirements with a customized attitude.</div>
                    </div>
                    <div class="text-box">
                        <div class = "text-title"> Web development</div>
                        <div class="text-value" >We at Yamee Cluster go to great lengths to understand the needs of our clients and the importance of doing business through a website. As a creative and talented web designing company in Chennai, we provide value-added services with the right information in the right places. Weaving in stunning concept, design and development in artful proportions, our team goes into in-depth analysis of the website to determine customers’ needs...</div>
                    </div>
                    <div class="text-box">
                        <div class = "text-title"> Web Portfolio</div>
                        <div class="text-value" >
                            <div class = "project-banner">
                                <img src="images/img1.jpg" alt="Banner Image 1" class="active">

                                <img src="images/img2.jpg" alt="Banner Image 2"  >

                                <img src="images/img3.jpg" alt="Banner Image 3"> 
                            </div>
                        </div>
                    </div>
                </div>
                <div class = "rotators">
                    <div class = "img-rotators">
                        
                            <img src="images/img1.jpg" alt="Banner Image 1"> 
                            <img src="images/img2.jpg" alt="Banner Image 2">
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                            <img src="images/img3.jpg" alt="Banner Image 3">    
                        
                    </div>
                </div>
            </div>
        </div>
    <?php  include 'footer.php' ?>
    </body>
</html>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    let index = 0;
    let Images = document.querySelectorAll('.project-banner img');
    function showNextImage(){
        Images[index].classList.remove('active');
        index++;
        if(index >= Images.length) {
            index = 0;
        }
        Images[index].classList.add('active');
    }
    setInterval(showNextImage, 3000);
    // const slider = document.querySelector('.img-rotators');
    // function autoSlide(){
    //     slider.style.transition = 'linear 1s';
    //     slider.style.transform = 'translateX(-140px)';
    // slider.addEventListener('transitionend', () => {
    //     slider.appendChild(slider.firstElementChild);
    //     slider.style.transition = 'none';
    //     slider.style.transform = 'translateX(0)';
    //     slider.offsetHeight;
    // });
    // }
    // setInterval(autoSlide, 1000);




const slider = document.querySelector('.img-rotators');
function autoSlide() {
    // 1. Start moving smoothly
    slider.style.transition = 'transform 1s linear'; 
    slider.style.transform = 'translateX(-140px)';
}

slider.addEventListener('transitionend', () => {
    slider.appendChild(slider.firstElementChild);
    slider.style.transition = 'none';
    slider.style.transform = 'translateX(0)';

    
});

setInterval(autoSlide);
   
});
</script>