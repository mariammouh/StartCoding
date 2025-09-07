<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <title>signin-signup</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    background: #444;
}
header {
    height: 40;
    background: none;
    animation: header 5s linear infinite;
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
            font-size: 60px;
            height: 30%;
            position: left 20;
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
.container {
    position: absolute;
    width: 70vw;
    height: 80vh;
    margin-top: 8%;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
    overflow: hidden;
}
.container::before {
    content: "";
    position: absolute;
    top: 0;
    left: -50%;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #cc37cc, #93a5f7);
    z-index: 6;
    transform: translateX(100%);
    transition: 1s ease-in-out;
}
.signin-signup {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-around;
    z-index: 5;
}
form {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    width: 40%;
    min-width: 238px;
    padding: 0 10px;
}
form.sign-in-form {
    opacity: 1;
    transition: 0.5s ease-in-out;
    transition-delay: 1s;
}
form.sign-up-form {
    opacity: 0;
    transition: 0.5s ease-in-out;
    transition-delay: 1s;
}
.title {
    font-size: 35px;
    color: #df4adf;
    margin-bottom: 10px;
}
.input-field {
    width: 100%;
    height: 50px;
    background: #f0f0f0;
    margin: 10px 0;
    border: 2px solid #f15ff1;
    border-radius: 50px;
    display: flex;
    align-items: center;
}
.input-field i {
    flex: 1;
    text-align: center;
    color: #666;
    font-size: 18px;
}
.input-field input {
    flex: 5;
    background: none;
    border: none;
    outline: none;
    width: 100%;
    font-size: 18px;
    font-weight: 600;
    color: #444;
}
.btn {
    width: 150px;
    height: 50px;
    border: none;
    border-radius: 50px;
    background: #df4adf;
    color: #fff;
    font-weight: 600;
    margin: 10px 0;
    text-transform: uppercase;
    cursor: pointer;
}
.btn:hover {
    background:  #93a5f7;
}
.social-text {
    margin: 10px 0;
    font-size: 16px;
}
.social-media {
    display: flex;
    justify-content: center;
}
.social-icon {
    height: 45px;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #444;
    border: 1px solid #444;
    border-radius: 50px;
    margin: 0 5px;
}
a {
    text-decoration: none;
}
.social-icon:hover {
    color: #df4adf;
    border-color: #df4adf;
}
.panels-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-around;
}
.panel {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-around;
    width: 35%;
    min-width: 238px;
    padding: 0 10px;
    text-align: center;
    z-index: 6;
}
.left-panel {
    pointer-events: none;
}
.content {
    color: #fff;
    transition: 1.1s ease-in-out;
    transition-delay: 0.5s;
}
.panel h3 {
    font-size: 24px;
    font-weight: 600;
}
.panel p {
    font-size: 15px;
    padding: 10px 0;
}
.image {
    width: 100%;
    transition: 1.1s ease-in-out;
    transition-delay: 0.4s;
}
.left-panel .image,
.left-panel .content {
    transform: translateX(-200%);
}
.right-panel .image,
.right-panel .content {
    transform: translateX(0);
}
.account-text {
    display: none;
}
/*Animation*/
.container.sign-up-mode::before {
    transform: translateX(0);
}
.container.sign-up-mode .right-panel .image,
.container.sign-up-mode .right-panel .content {
    transform: translateX(200%);
}
.container.sign-up-mode .left-panel .image,
.container.sign-up-mode .left-panel .content {
    transform: translateX(0);
}
.container.sign-up-mode form.sign-in-form {
    opacity: 0;
}
.container.sign-up-mode form.sign-up-form {
    opacity: 1;
}
.container.sign-up-mode .right-panel {
    pointer-events: none;
}
.container.sign-up-mode .left-panel {
    pointer-events: all;
}
/*Responsive*/
@media (max-width:779px) {
    .container {
        width: 100vw;
        height: 100vh;
    }
}
@media (max-width:635px) {
    .container::before {
        display: none;
    }
    form {
        width: 80%;
    }
    form.sign-up-form {
        display: none;
    }
    .container.sign-up-mode2 form.sign-up-form {
        display: flex;
        opacity: 1;
    }
    .container.sign-up-mode2 form.sign-in-form {
        display: none;
    }
    .panels-container {
        display: none;
    }
    .account-text {
        display: initial;
        margin-top: 30px;
    }
}
@media (max-width:320px) {
    form {
        width: 90%;
    }
}
    </style>
</head>
<body><header class="header">
    <div class="logo">
      <img src="https://cdn-icons-png.flaticon.com/512/187/187861.png?w=740&t=st=1687267480~exp=1687268080~hmac=07da9325ccff811b2e9002b8a2685225f96dc1c0a54823341870f80a28e15f4c">

 </div>
    <div class="navigation">
       <div class="hh"> <button type="button" onclick="window.location.href='home.html'" class="btnLogin-popup " > Home</button></div>
       <div class="hh" > <button type="button" onclick="window.location.href='contact.html'" class="btnLogin-popup">Contact</button></div>
       <div class="hh" > <button type="button" onclick="window.location.href='aboutus.html'" class="btnLogin-popup">About Us</button></div>
    </div>
    <div >
    <a href="contact.html" ><img class="log"  src="https://cdn-icons-png.flaticon.com/512/1053/1053209.png?w=740&t=st=1687202426~exp=1687203026~hmac=b1708159934c2d6e1a2c9d2fc48351b0e97297b66b6ed2753d46e326dfdb00f4" alt="LogIn"></a>
    <a href="signup.html" ><img class="log"  src="https://cdn-icons-png.flaticon.com/512/1179/1179403.png?w=740&t=st=1687203216~exp=1687203816~hmac=8c339e6e66dea72a31aa528dbc3669cbe2fbd9ae438623e2bb3b7ff7ccc9bfff" alt="SignUp"></a>
    </div>
    </header>

    <div class="container">
        <div class="signin-signup">

            <form method="POST" action="login.php" class="sign-in-form">
                <h2 class="title">LogIn</h2>
                <div class="input-field">
                    <i class="fas fa-id-card"></i>
                    <input type="text" placeholder="ID" name="ID">
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                        <input type="password" placeholder="Password" name="Password" >
                </div>
                <input type="submit" value="Login" class="btn">
                <p class="social-text">Or Log in with social platform</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
                <p class="account-text">Don't have an account? <a href="#" id="sign-up-btn2">Sign up</a></p>
            </form>
            <form method="POST" action="signup.php" class="sign-up-form">
                <h2 class="title">Sign up</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Name" name="Name">
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="text" placeholder="Email" name="Email">
                </div>
                <div class="input-field">
                    <i class="fas fa-id-card"></i>
                    <input type="text" placeholder="ID" name="ID">
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Password" Name="Password">
                </div>
                <input type="submit" value="Sign up" class="btn">
                <p class="social-text">Or Log in with social platform</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
                <p class="account-text">Already have an account? <a href="#" id="sign-in-btn2">Log in</a></p>
            </form>
        </div>
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Member of the Starter Coding ?</h3>
                    <p>Level up your coding skills With interactive quizzes tailored to your favorite<br> programming languages.</p>
                    <button class="btn" id="sign-in-btn">Sign in</button>
                </div>
                <img src="signin.svg" alt="" class="image">
            </div>
            <div class="panel right-panel">
                <div class="content">
                    <h3>New Starter Coding?</h3>
                    <p>Welcome! <br> Prepare to be inspired as you explore the wonders of our website </p>
                    <button class="btn" id="sign-up-btn">Sign up</button>
                </div>
                <img src="TOPH.svg" alt="" class="image">
            </div>
        </div>
    </div>
    <script src="loogin.js"></script>
</body>
</html>