<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "start_coding";
session_start();
$ID = $_SESSION['ID'];
$Name=$_SESSION['Name']; 
$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='html' and level='1' ";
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
        'question' => '1. Which extention is for html files ?',
        'options' => array(
            '.php',
            '.html',
            '.css',
            '.js',
        ),
        'correct_answers' => array('.html'),
    ),
    array(
        'question' => '2. Which HTML tag is used to define an image?',
        'options' => array('&lt;img&gt;', '&lt;image&gt;', '&lt;picture&gt;', '&lt;src&gt;'),
        'correct_answers' => array('<img>'),
    ),
    array(
        'question' => '3. Which attribute is used to specify a source for an image?',
        'options' => array('src', 'alt', 'title', 'href'),
        'correct_answers' => array('alt'),
    ),
    array(
        'question' => '4. Which HTML tag is used to define a hyperlink?',
        'options' => array('&lt;link&gt;', '&lt;a&gt;', '&lt;href&gt;', '&lt;url&gt;'),
        'correct_answers' => array('<a>'),
    ),
    array(
        'question' => '5. Which tag is used to define a button in HTML?',
        'options' => array(
            '&lt;link&gt;',
            '&lt;a&gt;',
            '&lt;button&gt;',
            '&lt;btn&gt;',
        ),
        'correct_answers' => array('<button>'),
    ),
    array(
        'question' => '6. Which HTML tag is used to create a numbered list?',
        'options' => array('&lt;ol&gt;', '&lt;ul&gt;', '&lt;li&gt;', '&lt;dl&gt;'),
        'correct_answers' => array('<ol>'),
    ),
    array(
        'question' => '7. Which HTML tag is used to create a table row?',
        'options' => array('&lt;td&gt;', '&lt;th&gt;', '&lt;tr&gt;', '&lt;table-row&gt;'),
        'correct_answers' => array('<tr>'),
    ),
    array(
        'question' => '8. Which HTML tag is used to emphasize text without any special importance?',
        'options' => array('&lt;em&gt;', '&lt;strong&gt;', '&lt;i&gt;', '&lt;b&gt;'),
        'correct_answers' => array('<em>'),
    ),
    array(
        'question' => '9. Which HTML tag is used to define a horizontal line?',
        'options' => array('&lt;hr&gt;', '&lt;line&gt;', '&lt;br&gt;', '&lt;hl&gt;'),
        'correct_answers' => array('<hr>'),
    ),
    array(
        'question' => '10. Which attribute is used to specify an alternative text for an image?',
        'options' => array('src', 'alt', 'title', 'href'),
        'correct_answers' => array('alt'),
    ),
    array(
        'question' => '11. Which HTML tag is used to create a heading?',
        'options' => array('&lt;heading&gt;', '&lt;h&gt;', '&lt;head&gt;', '&lt;h1&gt;'),
        'correct_answers' => array('<h1>'),
    ),
    array(
        'question' => '12. Which HTML tag is used to define a paragraph?',
        'options' => array('&lt;p&gt;', '&lt;br&gt;', '&lt;para&gt;', '&lt;paragraph&gt;'),
        'correct_answers' => array('<p>'),
    ),
    array(
        'question' => '13. Which HTML tag is used to define a line break?',
        'options' => array('&lt;br&gt;', '&lt;lb&gt;', '&lt;break&gt;', '&lt;line-break&gt;'),
        'correct_answers' => array('<br>'),
    ),
    array(
        'question' => '14. Which HTML tag is used to define the document title?',
        'options' => array('&lt;title&gt;', '&lt;head&gt;', '&lt;h1&gt;', '&lt;meta&gt;'),
        'correct_answers' => array('<title>'),
    ),
    array(
        'question' => '15. Which HTML tag is used to define a form?',
        'options' => array('&lt;form&gt;', '&lt;input&gt;', '&lt;button&gt;', '&lt;submit&gt;'),
        'correct_answers' => array('<form>'),
    ),
);

$total_questions = count($questions);
$score = 0;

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
        VALUES (?, ?, ?, 'html', '1')
        ON DUPLICATE KEY UPDATE question = VALUES(question), answer = VALUES(answer)");
        $sql->bind_param("iss", $questionIndex, $selected_options_str, $ID);
        $sql->execute();
        $sql3 = $conn->prepare("INSERT INTO level_score (ID, Language, Level, Score) VALUES (?, 'html', '1', ?) ON DUPLICATE KEY UPDATE score = ?");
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
    <title>HTML-QUIZZ : Level 1 </title>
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
   /* background: rgba(255, 72, 225, 0.2);*/
   border: 20px;
   box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.1);
   background-image:url("back4.jpeg");
background-size:cover;
opacity: 0.75;
backdrop-filter: blur(2px);
padding: 20px;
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
    <p> <?PHP echo "<br><br>You past score is : " . $init_score . " out of " . $total_questions; ?>.</p>
    <p>You scored  <?php echo $score; ?> out of <?php echo $total_questions; ?>.</p>
<p>
   <?PHP if ($score > 7.5) {
    echo "Congratulation!! <a class='name'>". $Name ."</a> You passed the quizz.";
    echo"<br>";
    echo "<br> Would you like to move to the next level ";
    echo" or go back to choose another language ?<br> ";
    echo '<br><button class="buttonn" onclick="window.location.href=`htmllevel2.php`">LEVEL 2 : middle</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`language.php`">Other languages</button>';

} else {echo ' Sorry !! You didnt pass the quizz .<br> You have to redo the quizz to move to the next level  or go back to choose another language ?<br> <br><button  class="buttonn" onclick="window.location.href=`htmllevel1.php`">RETRY</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`language.php`">Other languages</button>'; }
?></p>
</div>
<?php else: ?>
    <br><br><br><br><br><br><br><br<<br>
    <h1 class="title">Quizz : Level 1</h1>

    <form class="animation" method="POST" action="">
        <?php foreach ($questions as $index => $question): ?>
          <div class="question">
            <h3><?php echo $question['question']; ?></h3>
            <?php foreach ($question['options'] as $option): ?>
                <label>
                    <input type="checkbox" name="question-<?php echo $index; ?>[]" value="<?php echo $option; ?>">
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