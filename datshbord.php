<?php
session_start();
$ID = $_SESSION['ID'];
$Name=$_SESSION['Name']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome <?php echo $Name;?>
       </title>
<style>
    *{ margin: 0;
    padding: 0;
     box-sizing: border-box;
     font-family: 'Poppins', sans-serif;
    } 
body{
  display:flex;
    flex-direction: column;
    text-align: center;
justify-content: center;
align-items: center;
min-height: 100vh;
background-color:white;}

.container{
width: 100%;
height: 100vh;
background-image: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)), url(https://img.freepik.com/vecteurs-libre/contexte-technologique_23-2148141167.jpg?w=740&t=st=1687522898~exp=1687523498~hmac=5b73457077b7214ef13346a286e9f72635285ffb6faf99015aee84cd1b1640c8);
background-position: center;
background-size: cover;


}


header {
    height: 40;
    background:transparent;
    height: 80px;
    
    position: absolute;
     top: 0;
      left: 0;
       width: 100%;
        padding: 20px 100px;
          display:flex; 
          justify-content: space-between;
          align-items: center;
           z-index: 99;} 
.logo{
            font-size: 65px;
            height: 30%;
            position: left 20;
            margin-top: -6%;
            width: 20%; 
           
}

@keyframes header {
  0% { background-position: 0% 0%; }
  100% { background-position: 100% 0%; }
} 
        
    
.logo img{
    width: 50px;
    height: 50px;
}
.im2{
    width: 100px;
}

 .hh{
    display: inline-block;
 }
   .navigation .btnLogin{
    text-decoration: none; 
    position:relative;
     width: 130px;
     display: block;
     height: 50px;
   
     opacity:0,5;
     border: 2px solid;
     border-color: transparent;
     outline: none;
     border-radius: 120px;
     cursor: pointer;
     font-size: 1.1em;
     color: #fff;
     background: rgb(238,174,202);
     background: radial-gradient(circle,white , rgba(238,174,202,1) 0%, rgb(168, 201, 240) ,white 100%);
     font-weight: 560;
     margin-left: 30px; 
     transition: .5s;
   }  
 .navigation .btnLogin-popup {
    text-decoration: none; 
    position:relative;
     width: 130px;
     display: block;
     height: 50px;
     background:transparent;
     opacity:0,5;
     border: 2px solid;
     border-color: transparent;
     outline: none;
     border-radius: 120px;
     cursor: pointer;
     font-size: 1.3em;
     color: white;
     font-weight: 540;
     margin-top: 5%;
     margin-left: 35px; 
     transition: .5s;

   
 }
 .navigation .btnLogin-popup:hover {
     color:  #ee27b2;
     color: #fff;
     text-align: center;
     animation: second .5s ease-in-out infinite alternate;
   }
   

 .log{
  cursor: pointer;
  width: 30px;
  margin-left: 30px;
  margin-top: 10%;
 }
 
 .text{
    position: absolute ;
    height: 600px;
    width: 200px;
  left: 11%;
 top:5%
  
 }
 .first{
    font-size: 30px;
    font-weight: 200;
    text-shadow: 20px;
    color: rgb(103, 112, 245);
    font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
}  
.second{
        font-size: 40px;
        color: rgb(235, 87, 136);
        text-align: center;
     /*   animation: second 1s ease-in-out infinite alternate;
      }
      
      @-webkit-keyframes second {
        from {
          text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #e60073, 0 0 40px #95b8f8, 0 0 50px #cc6cf1, 0 0 60px #e60073, 0 0 70px #e60073;
        }
        
        to {
          text-shadow: 0 0 20px #fff, 0 0 30px #ff4da6, 0 0 40px #f00e7f, 0 0 50px #8346f5, 0 0 60px #7354fc, 0 0 70px #ff4da6, 0 0 80px #ff4da6;
        }*/
      }

.third{font-size: 60px;
    font-weight: 200;
    text-shadow: 20px;
    color: rgb(103, 112, 245);
    font-family:Georgia, 'Times New Roman', Times, serif;}

    .section1{
        position: relative;
        width: 100%;
        height: 100vh;
        justify-content: space-between;
        background-position: center;
        background-size: cover;
        align-items: center;
        display: flex;
        padding: 30px 10% 0; 
        background-image: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)), url(https://img.freepik.com/vecteurs-libre/contexte-technologique_23-2148141167.jpg?w=740&t=st=1687522898~exp=1687523498~hmac=5b73457077b7214ef13346a286e9f72635285ffb6faf99015aee84cd1b1640c8);
        background-position: center;
        background-size: cover;
        
    }
 .text h2{
    color:rgb(103, 112, 245);
 }

.row{
    display: flex;
    height: 88%;
    align-items: center;
}

.col{
    flex-basis: 50%;
    left:20% ;
    top: 400px;
}

h1{
    color: #fff;
    font-size: 50px;
}
p{
    color: #fff;
    font-size: 11px;
    line-height: 15px;
}
.col h2{
    color:rgb(103, 112, 245);
 }
 .TEST{
    color: rgb(235, 87, 136);
 }
 .logo img{
    cursor: pointer;
    width: 50px;
    height: 50px;
    margin-left: 50px;
 }
 .choose{
    background:linear-gradient(rgba(243, 44, 167, 0.7),rgba(0,0,0,0.7));
    width: 300px;
    height: 70px;
    border-radius: -5%;
  left:500px;
    text-align: center;
 }
 .choose h1{
    color: white;
    font-size:20px ;
    text-align: center;
    top:50%;
 }
button{
    width: 400px;
    height: 100px;
    background-color: #fff;
    color: purple;
    font-size: 40px;
    font-weight: 400;
    font-family: 'Poppins', sans-serif;
    text-align: center;
    border-radius: 30px;
    border: none;
    margin-top: 50px;
    box-shadow: #000 -45deg;
    transition: transform 0.3s ease;
      }
      
     
.txt{
    font-size:20px ;
    font-weight: 500;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.card1{
    position: absolute;
    top: 20% ;
    margin-left: 45%;
    font-family: 'Times New Roman', Times, serif ;
}
.card1:hover {
  transform: translateY(-10px);
}
.card2:hover {
  transform: translateY(-10px);
}
.card3:hover {
  transform: translateY(-10px);
}

.card2{
    position: absolute;
    top: 40% ;
    margin-left: 45%;
    font-family: 'Times New Roman', Times, serif ;
}
.card3{
    position: absolute;
    top: 60% ;
    margin-left: 45%;
    font-family: 'Times New Roman', Times, serif ;

}

.every1{
    background: linear-gradient(-45deg, #f375f3, #93a5f7);
    background-size: 100%;
    width: 100%;
    text-align: center;
    padding-top: 100px;
 }
.every1 h1{
    font-family: Bookman, URW Bookman L, serif;
    color: rgb(34, 27, 97);
    font-size: em;
    text-decoration:underline;

}


 



.footer {
  background-color: #333;
  background-image: url(back1.jpeg);
  color: white;
  text-align: center;
  padding: 22px;
  width: 100%;
  height: 100px;

}

.footer p {
  padding: 20px;
  font-size: 22px;
  text-shadow: 4px 4px 5px rgba(83, 82, 82, 0.5);
}
</style>
    </head>
<body>
    <header class="header">
        <div class="logo">
          <img src="https://cdn-icons-png.flaticon.com/512/187/187861.png?w=740&t=st=1687267480~exp=1687268080~hmac=07da9325ccff811b2e9002b8a2685225f96dc1c0a54823341870f80a28e15f4c">  
          
     </div>
        <div class="navigation">
           <div class="hh"> <button type="button" onclick="window.location.href='home.html';" class="btnLogin-popup " > Home</button></div>
           <div class="hh" > <button type="button" onclick="window.location.href='contact.html';"class="btnLogin-popup">Contact</button></div>
           <div class="hh" > <button type="button" onclick="window.location.href='aboutus.html';" class="btnLogin-popup">About Us</button></div>
        </div>
        <div >
          <a href="signup.html"><img class="log"
            src="https://cdn-icons-png.flaticon.com/512/1053/1053209.png?w=740&t=st=1687202426~exp=1687203026~hmac=b1708159934c2d6e1a2c9d2fc48351b0e97297b66b6ed2753d46e326dfdb00f4"
            alt="LogIn"></a>
        <a href="signup.html"><img class="log"
            src="https://cdn-icons-png.flaticon.com/512/1179/1179403.png?w=740&t=st=1687203216~exp=1687203816~hmac=8c339e6e66dea72a31aa528dbc3669cbe2fbd9ae438623e2bb3b7ff7ccc9bfff"
            alt="SignUp"></a>
           </div>
        </header>
           
 <section class="section1" >
    <div class="text">
        <div> <h6><span class="first">Start</span><span class="second">Coding</span><span class="third">.</span></h6></div>
    </div>  
<div class="container">
<div class="row">
    <div class="col">
    <br><br><br><br><h1>Welcome <?php echo $Name;?> </h1>
    <h2><br><br>The next step is <span class="TEST"> Coding</span> .<br>Now , Take your time & <span class="TEST">Test Yourself</span></h2>
    <br><br>
    <button class="choose"><h1>Please choose your programming language </h1></button>
</div>

       <button type="button" class="card1" onclick="window.location.href='htmllevels.php'" >HTML</i> <br> <span class="txt">HyperTextMarkupLanguage</span> </button>

    
        <button type="button" class="card2" onclick="window.location.href='csslevels.php'">CSS</i> <br> <span class="txt">CascadingStyleSheets</span></button>

        <button type="button" class="card3" onclick="window.location.href='jslevels.php'" >JS </i><br> <span class="txt">JavaScript</span></button>
    
</div>
</div>


 </section>



<footer class="footer">
  <p >&copy; 2023 Hajar Oularbi & Mariam Mouh / SmartSolus / EST-Agadir.</p>
</footer>
</body>
<script>
    function hey1(){
      window.location.href="home.html";
    }</script><script>
    function hey2(){
      window.location.href="contact.html";
    }</script><script>
    function hey3(){
      window.location.href="aboutus.html";
    }</script>
    <script>
      function hey4(){
        window.location.href="levels.php";
      }</script>
</html>