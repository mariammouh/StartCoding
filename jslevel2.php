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


$query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='js' and level='2' ";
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
        'question' => '1. What does JS stand for?',
        'options' => array(
            'Java Source Code',
            'Just Some Code',
            'JavaScript',
            'Jungle Script Code',
        ),
        'correct_answers' => array('JavaScript'),
    ),
    array(
        'question' => '2. What is the difference between var and let in JavaScript?',
        'options' => array(
            'var variables have function scope, while let variables have block scope',
            'var variables are hoisted, while let variables are not',
            'var variables can be redeclared within the same scope, while let variables cannot',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '3. What is the correct syntax to get the input of the user in JavaScript?',
        'options' => array(
            'input()',
            'prompt()',
            'readLine()',
            'getUserInput()',
        ),
        'correct_answers' => array('prompt()'),
    ),
    array(
        'question' => '4. Which method is used to add an element to the end of an array in JavaScript?',
        'options' => array(
            'push()',
            'pop()',
            'shift()',
            'unshift()',
        ),
        'correct_answers' => array('push()'),
    ),
    array(
        'question' => '5. What is the output of the following code?\n\nprompt("Enter your name ");',
        'options' => array(
            'It displays an input dialog box with the message "Enter your name "',
            'It throws an error due to incorrect syntax',
            'It prints "Enter your name " in the console',
            'It does nothing and returns undefined',
        ),
        'correct_answers' => array('It displays an input dialog box with the message "Enter your name "'),
    ),
    array(
        'question' => '6. What is the purpose of the "addEventListener()" method in JavaScript?',
        'options' => array(
            'To create a new HTML element',
            'To modify the style of an element',
            'To handle events like clicks and keypresses',
            'To fetch data from a server',
        ),
        'correct_answers' => array('To handle events like clicks and keypresses'),
    ),
    array(
        'question' => '7. What is the use of the "typeof" operator in JavaScript?',
        'options' => array(
            'It is used to check the type of a variable or expression',
            'It is used to declare a new variable',
            'It is used for arithmetic calculations',
            'It is used to compare values for equality',
        ),
        'correct_answers' => array('It is used to check the type of a variable or expression'),
    ),
    array(
        'question' => '8. Which function is used to parse a string and return an float in JavaScript?',
        'options' => array(
            'parseInt()',
            'parseFloat()',
            'String()',
            'Number()',
        ),
        'correct_answers' => array('parseFloat()'),
    ),
    array(
        'question' => '9. What does the "NaN" stand for in JavaScript?',
        'options' => array(
            'Not a Number',
            'Negative and Null',
            'No Available Number',
            'None of the above',
        ),
        'correct_answers' => array('Not a Number'),
    ),
    array(
        'question' => '10. What is the purpose of the "setTimeout()" function in JavaScript?',
        'options' => array(
            'To stop the execution of the script',
            'To delay the execution of a function',
            'To set the interval for a repeating function',
            'To handle errors and exceptions',
        ),
        'correct_answers' => array('To delay the execution of a function'),
    ),
    array(
        'question' => '11. What is the output of the following code?\n\nconsole.log(typeof typeof 1);',
        'options' => array(
            '"number"',
            '"string"',
            '"undefined"',
            '"boolean"',
        ),
        'correct_answers' => array('"string"'),
    ),
    array(
        'question' => '12. What is the purpose of the "querySelector()" method in JavaScript?',
        'options' => array(
            'To select elements based on a class name',
            'To select elements based on an ID',
            'To select elements based on a CSS selector',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '13. What is the output of the following code?\n\nconsole.log(typeof null);',
        'options' => array(
            '"object"',
            '"null"',
            '"undefined"',
            '"string"',
        ),
        'correct_answers' => array('"object"'),
    ),
    array(
        'question' => '14. How do you write HTML using JavaScript?',
        'options' => array(
            'document.write("HTML code")',
            'innerHTML = "HTML code"',
            'createElement("html")',
            'append("HTML code")',
        ),
        'correct_answers' => array('document.write("HTML code")'),
    ),
    array(
        'question' => '15. What is the purpose of the "return" statement in a JavaScript function?',
        'options' => array(
            'To stop the execution of the function',
            'To specify the output value of the function',
            'To delete a variable',
            'To declare a variable',
        ),
        'correct_answers' => array('To specify the output value of the function'),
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
        VALUES (?, ?, ?, 'js', '2')
        ON DUPLICATE KEY UPDATE question = VALUES(question), answer = VALUES(answer)");
        $sql->bind_param("iss", $questionIndex, $selected_options_str, $ID);
        $sql->execute();
        $sql3 = $conn->prepare("INSERT INTO level_score (ID, Language, Level, Score) VALUES (?, 'js', '2', ?) ON DUPLICATE KEY UPDATE score = ?");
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
    <title>JavaScript: Level 2 </title>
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
	height: fit-content;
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
position: relative;}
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
  margin-top: 5%;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
   height: 100px;
   width: 200px;
padding-top: 40px;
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
    echo "Congratulation!! <a class='name'>". $name ."</a> You passed the quizz.";
    echo"<br>";
    echo "<br> Would you like to move to the next level ";
    echo" or go back to choose another language ?<br> ";
    echo '<br><button class="buttonn" onclick="window.location.href=`jslevel3.php`">LEVEL 3 : Hard</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`datshbord.php`">Other languages</button>';

} else {echo ' Sorry , you didnt pass the quiz .<br> You have to redo the quiz to move to the next level  or go back to choose another language ?<br> <br><button  class="buttonn" onclick="window.location.href=`htmllevel2.php`">RETRY</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`datshbord.php`">Other languages</button>';
 
}
?> </b>
</div>
<?php else: ?>
    <br><br><br><br><br><br><br><br<<br>
    <h1 class="title">Quizz: Level 2</h1>
   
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
            <br>          </div>

        <?php endforeach;?>
        <button type="submit">Submit</button>
    </form>
<?php endif;?>

<?php
$conn->close();
?>
</body>
</html>