<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "start_coding";
session_start();
$ID = $_SESSION['ID'];
$name=$_SESSION['Name']; 
$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='css' and level='2' ";
$result1 = $conn->query($query1);
$init_score = false;
if ($result1) {
    if ($result1->num_rows > 0) {
        $row1 = $result1->fetch_row();
        $init_score = $row1[0];
        $result1->close();
    }
} else {
    echo "Query init_score failed: " . $conn->error;
}
$questions = array(
    array(
        'question' => '1. What is the purpose of CSS?',
        'options' => array(
            'To perform server-side computations',
            'To style web pages',
            'To create interactive user interfaces',
            'To structure and present content on the web',
        ),
        'correct_answers' => array('To style web pages'),
    ),

    array(
        'question' => '2. How do you add spacing between elements in CSS?',
        'options' => array('margin', 'padding', 'space', 'margin-left'),
        'correct_answers' => array('margin'),
    ),
    array(
        'question' => '3. What is the correct HTML for referring to an external style sheet?',
        'options' => array(
            '&lt;link "mystyle.css" glt;',
            '&lt;style src="mystyle.css"&gt;',
            '&lt;stylesheet&gt;mystyle.css&lt;/stylesheet&gt;',
            '&lt;link rel="stylesheet" type="text/css" href="mystyle.css"&gt;',
        ),
        'correct_answers' => array('<link rel="stylesheet" type="text/css" href="mystyle.css">'),
    ),
    array(
        'question' => '4. What is the default value of the position property?',
        'options' => array('absolute', 'static', 'relative', 'fixed'),
        'correct_answers' => array('static'),
    ),
    array(
        'question' => '5. How do you select elements with class name "test"?',
        'options' => array(
            '.test ',
            '*test ;',
            'test ',
            '#test ',
        ),
        'correct_answers' => array('.test '),
    ),
    array(
        'question' => '6. How do you make each word in a text start with a capital letter?',
        'options' => array(
            'text-transform:capitalize ',
            'text-style:capitalize',
            'transform:capitalize',
            'You can t do that with CSS',
        ),
        'correct_answers' => array('text-transform:capitalize '),
    ),
    array(
        'question' => '7. How do you insert a comment in a CSS file?',
        'options' => array(
            '// this is a comment',
            '//this is a comment//',
            '&lt;!-- comment --&gt;',
            '/* this is a comment */  ',
        ),
        'correct_answers' => array('/* this is a comment */ '),
    ),
    array(
        'question' => '9. What does "display:inline" do ?',
        'options' => array(
            'setting the distance between the borders of adjacent cells',
            'making an element an inline element',
            'maintaining inline behavior by respecting neighboring elements on the same line',
            'allowing it to have a width and height',
        ),
        'correct_answers' => array('making an element an inline element'),
    ),
    array(
        'question' => '9. What does "display:block" do ?',
        'options' => array(
            'setting the distance between the borders of adjacent cells',
            'making an element an inline element',
            'maintaining inline behavior by respecting neighboring elements on the same line',
            'allowing it to have a width and height',
        ),
        'correct_answers' => array('sets the distance between the borders of adjacent cells'),
    ),
    array(
        'question' => '10. How do you make the text bold?',
        'options' => array(
            'font:bold;',
            'text:bold;',
            'style:bold;',
            'font-weight:bold;',
        ),
        'correct_answers' => array('font-weight:bold;'),
    ),
    array(
        'question' => '11. How do you add a background color for all &lt;h1&gt; elements?',
        'options' => array(
            'all h1 {background-color:#FFFFFF;}',
            'h1.all {background-color:#FFFFFF;}',
            'h1 {background-color:#FFFFFF;}',
            'all.h1 {background-color:#FFFFFF;}',
        ),
        'correct_answers' => array('h1 {background-color:#FFFFFF;}'),
    ),
    array(
        'question' => '12. How do you select an element with id "demo"?',
        'options' => array(
            '#demo ',
            '.demo ',
            'demo ',
            '*demo ',
        ),
        'correct_answers' => array('#demo '),
    ),
    array(
        'question' => '13. Which is the correct CSS syntax?',
        'options' => array('{body;color:black;}', 'body {color: black;} ', '{body:color=black;}', 'body:color=black;'),
        'correct_answers' => array('body {color: black;} '),
    ),
    array(
        'question' => '14. What is the purpose of the CSS "opacity" property?',
        'options' => array(
            'To control the position of an element',
            'To control the color of an element border',
            'To control the transparency of an element',
            'Other answer',
        ),
        'correct_answers' => array('To control the transparency of an elemen'),
    ),
    array(
        'question' => '15. What is the correct CSS syntax for making all the &lt;p&gt; elements bold? ',
        'options' => array(
            'p {font-weight:bold;} ',
            '&lt;p style="text-size:bold;"&gt;',
            '&lt;p style="font-size:bold;"&gt;',
            'p {text-size:bold;}',
        ),
        'correct_answers' => array('p {font-weight:bold;}'),
    ),
);

// Initialize variables
$total_questions = count($questions);
$score = 0;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($questions as $index => $question) {
        $selected_options = isset($_POST['question-' . $index]) ? $_POST['question-' . $index] : array();
        $correct_answers = $question['correct_answers'];

        if (array_diff($selected_options, $correct_answers) === array() && array_diff($correct_answers, $selected_options) === array()) {
            $score++;
        }

        $selected_options_str = implode(', ', $selected_options);
        $questionIndex = array_search($question['question'], array_column($questions, 'question'));

        $sql = $conn->prepare("INSERT INTO answers (question, answer, ID, language, level)
        VALUES (?, ?, ?, 'css', '2')
        ON DUPLICATE KEY UPDATE question = VALUES(question), answer = VALUES(answer)");
        $sql->bind_param("iss", $questionIndex, $selected_options_str, $ID);
        $sql->execute();
        $sql3 = $conn->prepare("INSERT INTO level_score (ID, Language, Level, Score) VALUES (?, 'css', '2', ?) ON DUPLICATE KEY UPDATE score = ?");
        $sql3->bind_param("sii", $ID, $score, $score);
        $sql3->execute();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSS-QUIZ : Level 2 </title>
<style>


*{ margin: 0;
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
background: #002;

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
 
 .text{
    position: absolute ;
    height: 600px;
    width: 200px;
  left: 10%;
 top:6%
  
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


body {
font-family: Arial, sans-serif;
}

h1 {
text-align: center;
margin: 50px;
font-size: 60px;
font-weight: 100px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
color: plum;
}

h2 {
margin-top: 20px;
}
.title{
    text-align: center;
margin-top: 100px;
margin-bottom: 10px;
font-size: 60px;
font-weight: 100px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
color: plum;  
}
form {
margin-top: 20px;
padding-bottom: 20px;
}

.question h3 {
margin: 35px;
}

label {
display: block;

}

.question{
  margin-bottom: 10px;
border-radius: 10px;
position: relative;
	width: 550px;
	height: 300px;
	justify-content: center;
	align-items: center;
	transition: 0.5s;
    margin: 50px;
    border-radius: 30px;
    background:url("https://img.freepik.com/free-vector/abstract-watercolor-stains-background_23-2148086369.jpg?w=740&t=st=1688570522~exp=1688571122~hmac=fbdb4177d6f1cabc434c3f89934136c52771c5e4a83ad5121e68fa77d9bdde92");
background-size:cover;
   border: 20px;
   box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.1);
opacity: 0.75;
backdrop-filter: blur(2px);
padding: 20px;
}

button[type="submit"] {
margin-bottom: 40px;
padding: 10px 20px;
background-color: plum;
width:150px;
height:50px;
color: black;
border: none;
cursor: pointer;
font-size: 20px;
border-radius: 5px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

}

button[type="submit"]:hover {
    background-color:  rgb(211, 66, 199);
}

p {
margin-bottom: 10px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.result {
font-weight: bold;
margin-top: 10px;
}
.buttonn{ display: inline-block;
  padding: 30px 20px;
  background-color: plum;

  color: white;
  font-size: 18px;
  border: none;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: background-color 0.3s, color 0.3s, transform 0.3s;
  margin: 40px;
  margin-right:0;
  margin-top: 5%;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
   height: 50px;
   width: 190px;
padding-top:13px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
position: relative;
}
.button {
    display: inline-block;
  padding: 30px 20px;
  background-color: plum;

  color: white;
  font-size: 18px;
  border: none;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: background-color 0.3s, color 0.3s, transform 0.3s;
  margin: 40px;
  margin-right:0;
  margin-top: 5%;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
   height: 70px;
   width: 190px;
padding-top:13px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
position: relative;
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
.name{
    color: purple;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

}
.results{  margin-bottom: 10px;
border-radius: 10px;
position: relative;
	width: 550px;
	height: 300px;
	justify-content: center;
	align-items: center;
	transition: 0.5s;
    margin: 50px;
    margin-top:10px;
    font: size 2em;
    border-radius: 30px;
    background:url("https://img.freepik.com/free-vector/abstract-watercolor-stains-background_23-2148086369.jpg?w=740&t=st=1688570522~exp=1688571122~hmac=fbdb4177d6f1cabc434c3f89934136c52771c5e4a83ad5121e68fa77d9bdde92");
background-size:cover;
   border: 20px;
   box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.1);
opacity: 0.75;
backdrop-filter: blur(2px);
padding: 20px;}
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
    <div class="text">
        <div> <h6><span class="first">Start</span><span class="second">Coding</span><span class="third">.</span></h6></div>
    </div> 
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <br><br><br><br><br><br><br>
    <h1>Results</h1>
   <div class="results" >
   <b> <?PHP echo "<br><br>Your past score is : " . $init_score . " out of " . $total_questions; ?>.</p>
    <p>You scored  <?php echo $score; ?> out of <?php echo $total_questions; ?>.</p>

    <p>
   <?PHP if ($score >= 7.5) {
    echo "Congratulation!! <a class='name'>". $name ."</a> You passed the quiz.";
    echo"<br>";
    echo "<br> Would you like to move to the next level ";
    echo" or go back to choose another language ?<br> ";
    echo '<br><button class="buttonn" onclick="window.location.href=`csslevel3.php`">LEVEL 3 : Hard</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`language.php`">Other languages</button>';

} else {echo ' Sorry !! You didnt pass the quiz .<br> You have to redo the quiz to move to the next level  or go back to choose another language ?<br> <br><button  class="button" onclick="window.location.href=`csslevel2.php`">RETRY</button>';
    echo '<button  class="button" onclick="window.location.href=`language.php`">Other languages</button>';
 
}
?> </b>
</div>
<?php else: ?>
    <br><br><br><br><br><br><br><br<<br>
    <h1 class="title">Quiz: Level 2</h1>
   
    <form class="animation" method="POST" action="">
        <?php foreach ($questions as $index => $question): ?>
          <div class="question">
            <h3><?php echo $question['question']; ?></h3>
            <?php foreach ($question['options'] as $option): ?>
                <label>
                    <input  type="checkbox" name="question-<?php echo $index; ?>[]" value="<?php echo $option; ?>">
                    <?php echo $option; ?>
                </label><br>
            <?php endforeach;?>
            <br>       </div>
        <?php endforeach;?>
        <button type="submit">Submit</button>
    </form>
<?php endif;?>

<?php
$conn->close();
?>
</body>
</html>