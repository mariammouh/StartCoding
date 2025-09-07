<?php
session_start();
$ID = $_SESSION['ID'];
$Name=$_SESSION['Name'];
$conn = new mysqli('localhost', 'root', '', "start_coding");
if ($conn) {
  $query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='html' and level='1' ";
  $query2 = "SELECT Score FROM level_score where ID='$ID' AND Language='html' and level='2' ";
  $query3 = "SELECT Score FROM level_score where ID='$ID' AND Language='html' and level='3' ";

  $result1 = $conn->query($query1);
  $result2 = $conn->query($query2);
  $result3 = $conn->query($query3);

  $init_score1 = 0;
  $init_score2 = 0;
  $init_score3 = 0;

  if ($result1->num_rows > 0) {
    $row1 = $result1->fetch_assoc();
    $init_score1 = $row1['Score'];
    
  if ($result2->num_rows > 0) {
    $row2 = $result2->fetch_assoc();
    $init_score2 = $row2['Score'];
    if ($result3->num_rows > 0) {
      $row3 = $result3->fetch_assoc();
      $init_score3 = $row3['Score'];
      }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML levels</title>
<style>

*{ 
 margin: 0;
padding: 0;
 box-sizing: border-box;
 font-family: 'Poppins', sans-serif;
}
body{
    display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
display: flex;
flex-direction: column;
display: flex;
flex-direction: column;
text-align: center;
justify-content: center;
align-items: center;
min-height: 100vh;
background-color:white;

}


header {
height: 40;
background:transparent;
height: 80px;
/*animation: header 10s linear infinite;*/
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
}
body {
font-family: Arial, sans-serif;
margin: 20px;
}
h1 {
text-align: center;
margin: 50px;
margin-top: 100px;
font-size: 60px;
font-weight: 100px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
color: plum;
}

        #L1 {
        background-color: <?php echo ($init_score1>7.5) ? "PURPLE" : "PLUM"; ?>;
    }
    #L2 {
        background-color: <?php echo ($init_score2>7.5) ? "PURPLE" : "PLUM"; ?>;
    }
    #L3 {
        background-color: <?php echo ($init_score3>7.5) ? "PURPLE" : "PLUM"; ?>;
    }
    .button {
  display: inline-block;
  padding: 30px 20px;
  background-color: plum;
  color: white;
  font-size: 16px;
  border: none;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: background-color 0.3s, color 0.3s, transform 0.3s;
  margin: 10px;
  margin-top: 5%;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
   height: 100px;
   width: 200px;
padding-top: 40px;

}

.button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background-color: rgba(255, 255, 255, 0.3);
  transition: transform 0.3s cubic-bezier(0.5, 0, 0, 1);
  z-index: 1;
}

.button:hover {
  background-color: plum;
  color: #fff;
  transform: scale(1.3);
}

.button:hover::before {
  transform: translateX(100%);
}

.button::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  background-color: rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  transition: width 0.3s ease-out, height 0.3s ease-out;
  z-index: 2;
}

.button:hover::after {
  width: 200px;
  height: 200px;
}

.button:active::after {
  background-color: rgba(255, 255, 255, 0.7);
}

</style>
    <script src="https://unpkg.com/typed.js@2.0.16/dist/typed.umd.js"></script>
</head>
<body>
    <header class="header">
    <div class="logo">
      <img src="https://cdn-icons-png.flaticon.com/512/187/187861.png?w=740&t=st=1687267480~exp=1687268080~hmac=07da9325ccff811b2e9002b8a2685225f96dc1c0a54823341870f80a28e15f4c">

 </div>
    <div class="navigation">
       <div class="hh"> <button type="button" onclick="window.location.href='home.html'" class="btnLogin-popup "  > Home</button></div>
       <div class="hh" > <button type="button" onclick="window.location.href='contact.html'" class="btnLogin-popup">Contact</button></div>
       <div class="hh" > <button type="button" onclick="window.location.href='aboutus.html'" class="btnLogin-popup">About Us</button></div>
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
    <h1>HTML</h1>
    <p ><?php echo "Hello " . $Name;?></p>

<button id="L1" class="button" onclick="window.location.href='htmllevel1.php'">LEVEL 1 :Easy</button>
<?php if(  $init_score1 >=7.5) {
  echo'<button  id="L2" class="button" onclick="window.location.href=`htmllevel2.php`">LEVEL 2 : Middle</button>';
  if(  $init_score2 >=7.5) {
    echo'<button id="L3" class="button" onclick="window.location.href=`htmllevel3.php`">LEVEL 3 : Hard</button>';
}else{
  echo'<div id="L3" class="button">LEVEL 3 : Hard</div>  ';
}
}else {
  echo'<div id="L2" class="button">LEVEL 2 : Middle</div>  ';
  echo'<div id="L3" class="button">LEVEL 3 : Hard</div>  ';
}
?>


</body>
</html>