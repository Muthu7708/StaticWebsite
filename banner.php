
<style>
    .banner-container{
            width:80%;
            height:200px;
            margin:4px auto;
            overflow:hidden;
            border-radius:20px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.3);
            position:relative;
        }
        .banner-container img{
            width:100%;
            height:100%;
            object-fit:cover;
            position:absolute;
            opacity:0;
            transition:opacity 1s ease-in-out;
        }
        .banner-container img.active{
            opacity:1;
        }
        .next-btn{
            text-align:center;
            color:black;
            position: absolute;
            top: 50%;
            left: 90%;
        }
         .prev-btn{
            text-align:left;
            color:black;
            position: absolute;
            top: 50%;
            right: 90%;
        }
        .buttons button{
            /* background-color:rgba(238, 230, 230, 0.7); */
            background-color: #f0f0f0;
            font-family: monospace;
            border:line;
            padding:10px;
            border-radius:50%;
            cursor:pointer;
        }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<body>
    <div class="banner-container">
        <div>
            <img src="images/img1.jpg" alt="Banner Image 1" class="active">

            <img src="images/img2.jpg" alt="Banner Image 2"  >

            <img src="images/img3.jpg" alt="Banner Image 3"> 
        </div>
        <div class="buttons">
            <button class="next-btn">&gt;</button>
        </div>
        <div class="buttons">
            <button class="prev-btn">&lt;</button>
        </div>

    </div>
    <div class = "button-container">
        
    </div>
    
</body>

    <script>
        $(document).ready(function(){
            $(".next-btn").click(function(){
                changeSlide();
            });
            $(".prev-btn").click(function(){
                changeSlide();
            });
        });
        let slides = document.querySelectorAll(".banner-container img");
        console.log(slides);
        let index = 0;
        function changeSlide(){
            slides[index].classList.remove("active");
            index++;
            if(index >= slides.length){
                index = 0;
            }
            slides[index].classList.add("active");
        }

        /* Change every 5 seconds */
        setInterval(changeSlide, 5000);
    </script>