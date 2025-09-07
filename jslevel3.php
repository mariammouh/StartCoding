<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "start_coding";
session_start();
$ID = $_SESSION['ID'];
$name = $_SESSION['Name'];
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='js' and level='3' ";
$result1 = $conn->query($query1);
$init_score = false;
if ($result1) {
    if ($result1->num_rows > 0) {
        $row1 = $result1->fetch_row();
        $init_score = $row1[0];
        $result1->close();
    }
} else {
    echo "Query past score failed: " . $conn->error;
}
$questions = array(
    array(
        'question' => '1. How would you explain functional programming?',
        'options' => array(
            'A programming paradigm that treats computation as the evaluation of mathematical functions and avoids changing state and mutable data',
            'A programming paradigm that focuses on objects and their interactions to design applications',
            'A programming paradigm that emphasizes procedural step-by-step execution of code',
            'A programming paradigm that combines object-oriented and procedural programming concepts',
        ),
        'correct_answers' => array('A programming paradigm that treats computation as the evaluation of mathematical functions and avoids changing state and mutable data'),
    ),
    array(
        'question' => '2. Explain the JavaScript event delegation model.',
        'options' => array(
            'A model that allows events to be handled by a single parent element instead of each individual child element',
            'A model that ensures events are delegated to the correct DOM element based on their target',
            'A model that delegates event handling to the browser\'s default behavior',
            'A model that delegates event handling to an external library or framework',
        ),
        'correct_answers' => array('A model that allows events to be handled by a single parent element instead of each individual child element'),
    ),
    array(
        'question' => '3. Explain arrow functions.',
        'options' => array(
            'A concise syntax for writing function expressions in JavaScript',
            'Functions that are defined using an arrow symbol (=>) and provide a shorter syntax compared to regular functions',
            'Arrow functions automatically bind the context of "this" to the surrounding scope',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '4. Explain NaN and its role.',
        'options' => array(
            'NaN stands for "Not a Number" and represents an invalid or undefined mathematical operation',
            'NaN is a special value in JavaScript used for network-related operations',
            'NaN is used to indicate a successful operation or valid result',
            'NaN is an acronym for "Null and None"',
        ),
        'correct_answers' => array('NaN stands for "Not a Number" and represents an invalid or undefined mathematical operation'),
    ),
    array(
        'question' => '5. What are the primitive data types in JavaScript?',
        'options' => array(
            'Number, String, Boolean, Null, Undefined',
            'Object, Array, Function',
            'Symbol, Date, Error',
            'All of the above',
        ),
        'correct_answers' => array('Number, String, Boolean, Null, Undefined'),
    ),
    array(
        'question' => '6. How do you calculate Fibonacci numbers in JavaScript?',
        'options' => array(
            'Using recursion and dynamic programming',
            'By iterating through a loop and updating variables',
            'Using the built-in Math functions',
            'None of the above',
        ),
        'correct_answers' => array('Using recursion and dynamic programming'),
    ),
    array(
        'question' => '7. How to add and remove object properties dynamically in JavaScript?',
        'options' => array(
            'Using the dot notation for adding and the delete keyword for removing properties',
            'By assigning values to non-existent properties for adding and setting them to null for removal',
            'By using the Object.assign() method for adding and the Object.delete() method for removal',
            'Both A and B',
        ),
        'correct_answers' => array('Using the dot notation for adding and the delete keyword for removing properties'),
    ),
    array(
        'question' => '8. Explain the difference between Object.freeze() vs const.',
        'options' => array(
            'Object.freeze() is used to freeze the entire object, preventing any changes to its properties, while const is used to declare a variable with a constant value',
            'const is used to freeze the entire object, preventing any changes to its properties, while Object.freeze() is used to declare a variable with a constant value',
            'Object.freeze() is used to make the object immutable, while const is used to prevent reassignment of a variable',
            'const is used to make the object immutable, while Object.freeze() is used to prevent reassignment of a variable',
        ),
        'correct_answers' => array('Object.freeze() is used to freeze the entire object, preventing any changes to its properties, while const is used to declare a variable with a constant value'),
    ),
    array(
        'question' => '9. Explain JavaScript cookies.',
        'options' => array(
            'JavaScript cookies are small pieces of data stored on the user\'s computer by the browser',
            'JavaScript cookies are used for authentication and session management',
            'Cookies can be read and modified by JavaScript',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '10. Explain the role of deferred scripts in JavaScript.',
        'options' => array(
            'Deferred scripts are executed after the document has finished parsing',
            'Deferred scripts are used to load external JavaScript files',
            'Deferred scripts are used to control the execution order of scripts',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '11. What is the use of break and continue statements in JavaScript?',
        'options' => array(
            'break is used to terminate a loop or switch statement, while continue is used to skip the current iteration of a loop',
            'continue is used to terminate a loop or switch statement, while break is used to skip the current iteration of a loop',
            'break and continue are used interchangeably to control loop execution',
            'None of the above',
        ),
        'correct_answers' => array('break is used to terminate a loop or switch statement, while continue is used to skip the current iteration of a loop'),
    ),
    array(
        'question' => '12. Why wrap the content of a JS source file in a function block?',
        'options' => array(
            'To avoid variable conflicts and create a private scope for the code',
            'To improve code organization and readability',
            'To modularize the code and allow for better code reuse',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '13. What are the advantages and disadvantages of monolithic and microservice architectures?',
        'options' => array(
            'Monolithic architectures offer simplicity and ease of development, while microservice architectures provide scalability and flexibility',
            'Monolithic architectures can become complex and difficult to maintain, while microservice architectures introduce overhead and complexity',
            'Monolithic architectures have better performance, while microservice architectures are more resource-efficient',
            'Both A and B',
        ),
        'correct_answers' => array('Both A and B'),
    ),
        array(
            'question' => '14. What is the purpose of the "this" keyword in JavaScript?',
            'options' => array(
                'It refers to the current object or context in which the code is being executed',
                'It is used to declare a new variable',
                'It is a reserved keyword and has no specific purpose',
                'It is used for mathematical operations',
            ),
            'correct_answers' => array('It refers to the current object or context in which the code is being executed'),
        ),
        array(
            'question' => '15. What does the "use strict" directive do in JavaScript?',
            'options' => array(
                'Enforces stricter syntax rules and error handling',
                'Enables strict mode for enhanced performance',
                'Specifies the use of ECMAScript 6 features',
                'Disables strict mode and enables lenient behavior',
            ),
            'correct_answers' => array('Enforces stricter syntax rules and error handling'),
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
        VALUES (?, ?, ?, 'js', '3')
        ON DUPLICATE KEY UPDATE question = VALUES(question), answer = VALUES(answer)");
        $sql->bind_param("iss", $questionIndex, $selected_options_str, $ID);
        $sql->execute();
        $sql3 = $conn->prepare("INSERT INTO level_score (ID, Language, Level, Score) VALUES (?, 'js', '3', ?) ON DUPLICATE KEY UPDATE score = ?");
        $sql3->bind_param("sii", $ID, $score, $score);
        $sql3->execute();
    }
    if ($score >=7.5) {
        $query2 = "select * from level_score where ID='$ID' and Language='js' and level='1'";
        $result2 = mysqli_query($conn, $query2);
        if ($result2 && mysqli_num_rows($result2) > 0) {
            $data = mysqli_fetch_assoc($result2);
            $score1 = $data['Score'];

            $query3 = "select * from level_score where ID='$ID' and Language='js' and level='2'";
            $result3 = mysqli_query($conn, $query3);
            if ($result3 && mysqli_num_rows($result3) > 0) {
                $data1 = mysqli_fetch_assoc($result3);
                $score2 = $data1['Score'];
                $js_score = ($score + $score1 + $score2) / 3;
                $sql3 = $conn->prepare("INSERT INTO Language_score (ID, Language, Score) VALUES (?, 'js', ?) ON DUPLICATE KEY UPDATE score = ?");
                $sql3->bind_param("sdd", $ID, $js_score, $js_score);
                $sql3->execute();
//CHECK AND CALCULATE THE OTHER LANGUAGES
                $query4 = "select * from language_score where ID='$ID' and Language='css'";
                $result4 = mysqli_query($conn, $query4);
        
                if (($result4 && mysqli_num_rows($result4)) > 0 ) {
                    $datac = mysqli_fetch_assoc($result4);
                    $css_score = $datac['Score'];
                    $query5 = "select * from language_score where ID='$ID' and Language='html'";
                    $result5 = mysqli_query($conn, $query5);
                    if( $result5 && mysqli_num_rows($result5) > 0){
                    $datah= mysqli_fetch_assoc($result5);
                    $html_score = $datah['Score'];}else echo"problem in css score";                   
                $grade=($html_score+$css_score+$js_score)/3;
                $sqlg = $conn->prepare("UPDATE  info set grade ='$grade'where ID='$ID' ");
                $sqlg->execute();
            $message="Congratulation <a class='name'>" . $name . "</a> !! you passed the quizes of all the languages in our 
            site . Are you  ready to take your degree from StartCoding ? click the button down hereto see and download your degree .";
            $btn="<br><button  class='buttonn' onclick='window.location.href=`degree.php`'>Degree</button>";      

            }else {
                $message="<br><br><br><br>Now you must take the quizzes of other languages to be able to gratuate with a degree from StartCoding.<br> You can redo the quiz if you are not satisfied with your score .<br>";
             $btn="<button  class='buttonn' onclick='window.location.href=`language.php`'>Other languages</button>";      

            }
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
    <title>JavaScript quiz : level 3 </title>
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
	height: content;
	justify-content: center;
	align-items: center;
	transition: 0.5s;
    margin: 50px;
    border-radius: 30px;
   /* background: rgba(255, 72, 225, 0.2);*/
   border: 20px;
   box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.1);
   background-image:url("back4.jpeg");
background-size:cover;
opacity: 0.75;
backdrop-filter: blur(2px);
padding: 20px;
background-color: plum;
}

button[type="submit"] {
margin-bottom: 40px;
padding: 10px 20px;
background-color: plum;
color: black;
border: none;
cursor: pointer;
font-size: 20px;
width:150px;
height:50px;
border-radius: 5px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

}

button[type="submit"]:hover {
    background-color: rgb(211, 66, 199);
}

p {
margin-bottom: 10px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.result {
font-weight: bold;
margin-top: 10px;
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
  margin-top: 5%;
    border-radius: 15px;
    box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
   height: 100px;
   width: 200px;
padding-top: 40px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
position: relative;
}


.buttonn::before {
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

.buttonn:hover {
  background-color: plum;
  color: #fff;
  transform: scale(1.3);
}

.buttonn:hover::before {
  transform: translateX(100%);
}

.buttonn::after {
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

.buttonn:hover::after {
  width: 200px;
  height: 200px;
}

.buttonn:active::after {
  background-color: rgba(255, 255, 255, 0.7);
}
.name{
    color: purple;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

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
   height: fit-content;
   width: 190px;
padding:20px;
text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
position: relative;

text-align: center;
}
.results{  margin-bottom: 10px;
border-radius: 10px;
position: relative;
	width: 550px;
	height: fit-content;
	justify-content: center;
	align-items: center;
	transition: 0.5s;
    margin: 50px;
    margin-top:10px;
    font: size 2em;
    border-radius: 30px;
    background-image:url("back4.jpeg");
background-size:cover;
   border: 20px;
   box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.1);
opacity: 0.75;
backdrop-filter: blur(2px);
padding: 5px;
line-height: 1.7;
font-size: 20;}
.res{
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);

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
    <div class="text">
        <div> <h6><span class="first">Start</span><span class="second">Coding</span><span class="third">.</span></h6></div>
    </div>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <br><br><br><br><br><br><br>
    <h1>Results</h1>
   <div class="results" >
    <p> <?PHP echo "You past score is : " . $init_score . " out of " . $total_questions; ?>.</p>
    <p>You scored  <?php echo $score; ?> out of <?php echo $total_questions; ?>.</p>
<p>
   <?PHP if ($score >=7.5) {
     echo "Congratulation <a class='name'>" . $name . "</a> !! You passed the quiz.";
     echo"<br>And your score in Java Script is <a class='name'>" . $js_score . "</a> ";
      echo $message;
      echo"<br>";
      echo $btn;
      echo '<button  class="buttonn" onclick="window.location.href=`jslevels.php`">Repeat The Quiz</button>';
      
  }else { 
      echo " Sorry <a class='name'>" . $name . "</a> !! You didn't pass the quiz . You have to redo the quiz to complet the quizzes of this languages";
      echo " or go back to choose another language ?<br> ";
  echo '<button  class="buttonn" onclick="window.location.href=`jslevel3.php`">Retry</button>';
  echo '<button  class="buttonn" onclick="window.location.href=`language.php`">Other languages</button>';
  }
?></p>
</div>
<?php else: ?>
    <br><br><br><br><br><br><br><br><br>
    <h1 class="title">Quiz: Level 3</h1>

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