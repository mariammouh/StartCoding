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

$query1 = "SELECT Score FROM level_score where ID='$ID' AND Language='html' and level='3' ";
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
        'question' => '1. Are the HTML tags and elements the same thing?',
        'options' => array(
            'Yes',
            'No',
        ),
        'correct_answers' => array('No'),
    ),
    array(
        'question' => '2. What are tags and attributes in HTML?',
        'options' => array(
            'Tags define the characteristics of an element, while attributes define how the content will be structured',
            'Tags define how the content will be structured, while attributes define the characteristics of an element',
            'Tags and attributes are the same thing in HTML',
            'Tags and attributes are not used in HTML',
        ),
        'correct_answers' => array('Tags define how the content will be structured, while attributes define the characteristics of an element'),
    ),
    array(
        'question' => '3. What are void elements in HTML?',
        'options' => array(
            'Elements that don\'t have a closing tag',
            'Elements that can be used without any attributes',
            'Elements that are used for creating interactive user interfaces',
            'Elements that are used for server-side computations',
        ),
        'correct_answers' => array('Elements that don\'t have a closing tag'),
    ),
    array(
        'question' => '4. What is the advantage of collapsing white space in HTML?',
        'options' => array(
            'Improves performance',
            'Reduces the file size of HTML documents',
            'Maintains readability and understandability of HTML codes',
            'Allows for more efficient server-side computations',
        ),
        'correct_answers' => array('Maintains readability and understandability of HTML codes'),
    ),
    array(
        'question' => '5. What are HTML Entities used for?',
        'options' => array(
            'To style web pages',
            'To create interactive user interfaces',
            'To represent reserved characters like <, >, & in HTML',
            'To structure and present content on the web',
        ),
        'correct_answers' => array('To represent reserved characters like <, >, & in HTML'),
    ),
    array(
        'question' => '6. What are the different types of lists in HTML?',
        'options' => array(
            'Ordered lists, unordered lists, and description lists',
            'Numbered lists, bullet lists, and checkbox lists',
            'Single-level lists and multi-level lists',
            'Primary lists and secondary lists',
        ),
        'correct_answers' => array('Ordered lists, unordered lists, and description lists'),
    ),
    array(
        'question' => '7. What is the purpose of the "class" attribute in HTML?',
        'options' => array(
            'To define the style of an element using CSS',
            'To add JavaScript functionality to an element',
            'To specify a unique identifier for an element',
            'To associate the element with a class of elements for styling or scripting purposes',
        ),
        'correct_answers' => array('To associate the element with a class of elements for styling or scripting purposes'),
    ),
    array(
        'question' => '8. What is the difference between the "id" attribute and the "class" attribute in HTML?',
        'options' => array(
            'The "id" attribute is used for inline styling, while the "class" attribute is used for external CSS',
            'The "id" attribute can only be used once on a page, while the "class" attribute can be used multiple times',
            'The "id" attribute is used for JavaScript functionality, while the "class" attribute is used for CSS styling',
            'The "id" attribute is a unique identifier, while the "class" attribute can be shared among multiple elements',
        ),
        'correct_answers' => array('The "id" attribute is a unique identifier, while the "class" attribute can be shared among multiple elements'),
    ),
    array(
        'question' => '9. What is multipart form data used for?',
        'options' => array(
            'To send binary data like files through an HTML form',
            'To send form data in a human-readable format',
            'To send data to a server using AJAX',
            'To encrypt sensitive data before sending it to a server',
        ),
        'correct_answers' => array('To send binary data like files through an HTML form'),
    ),
    array(
        'question' => '10. What is the HTML layout structure?',
        'options' => array(
            'Header, footer, navigation, content, sidebar',
            'Header, main, footer',
            'Section, article, aside, footer',
            'Header, body, footer',
        ),
        'correct_answers' => array('Header, main, footer'),
    ),
    array(
        'question' => '11. How can website asset loading be optimized?',
        'options' => array(
            'Using a content delivery network (CDN)',
            'Compressing files and minimizing HTTP requests',
            'Using lazy loading and parallel downloads',
            'All of the above',
        ),
        'correct_answers' => array('All of the above'),
    ),
    array(
        'question' => '12. What are the different formatting tags in HTML?',
        'options' => array(
            '&lt;b&gt;, &lt;i&gt;, &lt;em&gt;, &lt;strong&gt;, &lt;mark&gt;',
            '&lt;h1&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;h4&gt;, &lt;h5&gt;, &lt;h6&gt;',
            '&lt;sub&gt;, &lt;sup&gt;, &lt;del&gt;, &lt;ins&gt;',
            '&lt;p&gt;, &lt;span&gt;, &lt;div&gt;, &lt;br&gt;, &lt;hr&gt;',
        ),
        'correct_answers' => array('<b>, <i>, <em>, <strong>, <mark>'),
    ),
    array(
        'question' => '13. What are the different kinds of Doctypes available in HTML?',
        'options' => array(
            'HTML4 Doctype, HTML5 Doctype',
            'Transitional Doctype, Strict Doctype, Frameset Doctype',
            'Loose Doctype, Strict Doctype',
            'Public Doctype, System Doctype',
        ),
        'correct_answers' => array('Transitional Doctype, Strict Doctype, Frameset Doctype'),
    ),
    array(
        'question' => '14. How is the character set specified in an HTML document?',
        'options' => array(
            'Using the <code>&lt;character-set&gt;</code> tag',
            'Using the <code>&lt;encoding&gt;</code> tag',
            'Using the <code>&lt;meta charset="&lt;character-set&gt;"&gt;</code> tag',
            'Using the <code>&lt;head&gt;&lt;/head&gt;</code> tag',
        ),
        'correct_answers' => array('Using the <code>&lt;meta charset="&lt;character-set&gt;"&gt;</code> tag'),
    ),
    array(
        'question' => '15. What is the difference between <code>&lt;strong&gt;</code>, <code>&lt;b&gt;</code>, <code>&lt;em&gt;</code>, and <code>&lt;i&gt;</code> tags?',
        'options' => array(
            '&lt;strong&gt; and &lt;em&gt; have semantic meaning, while &lt;b&gt;and &lt;i&gt; are used for font styling',
            '<code>&lt;b&gt;</code> and <code>&lt;i&gt;</code> have semantic meaning, while <code>&lt;strong&gt;</code> and <code>&lt;em&gt;</code> are used for font styling',
            '<code>&lt;strong&gt;</code> and <code>&lt;b&gt;</code> are used for font styling, while <code>&lt;em&gt;</code> and <code>&lt;i&gt;</code> have semantic meaning',
            'There is no difference; they can be used interchangeably',
        ),
        'correct_answers' => array('<strong> and <em> have semantic meaning, while <b> and <i> are used for font styling'),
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
        VALUES (?, ?, ?, 'html', '3')
        ON DUPLICATE KEY UPDATE question = VALUES(question), answer = VALUES(answer)");
        $sql->bind_param("iss", $questionIndex, $selected_options_str, $ID);
        $sql->execute();
        $sql3 = $conn->prepare("INSERT INTO level_score (ID, Language, Level, Score) VALUES (?, 'html', '3', ?) ON DUPLICATE KEY UPDATE score = ?");
        $sql3->bind_param("sii", $ID, $score, $score);
        $sql3->execute();
        $score=12;

    }
    if ($score >= 7.5) {
        $query2 = "select * from level_score where ID='$ID' and Language='html' and level='1'";
        $result2 = mysqli_query($conn, $query2);
        if ($result2 && mysqli_num_rows($result2) > 0) {
            $data = mysqli_fetch_assoc($result2);
            $score1 = $data['Score'];

            $query3 = "select * from level_score where ID='$ID' and Language='html' and level='2'";
            $result3 = mysqli_query($conn, $query3);
            if ($result3 && mysqli_num_rows($result3) > 0) {
                $data1 = mysqli_fetch_assoc($result3);
                $score2 = $data1['Score'];
                $html_score = ($score + $score1 + $score2) / 3;
                $sql3 = $conn->prepare("INSERT INTO Language_score (ID, Language, Score) VALUES (?, 'html', ?) ON DUPLICATE KEY UPDATE score = ?");
                $sql3->bind_param("sdd", $ID, $html_score, $html_score);
                $sql3->execute();
//CHECK AND CALCULATE THE OTHER LANGUAGES
                $query4 = "select * from language_score where ID='$ID' and Language='css'";
                $result4 = mysqli_query($conn, $query4);
                $query5 = "select * from language_score where ID='$ID' and Language='js'";
                $result5 = mysqli_query($conn, $query5);
                if (($result4 && mysqli_num_rows($result4)) > 0 && ( $result5 && mysqli_num_rows($result5) > 0)) {
                    $datac = mysqli_fetch_assoc($result4);
                    $css_score = $datac['Score'];
                        $dataj= mysqli_fetch_assoc($result5);
                        $js_score = $dataj['Score'];
                   
                $grade=($html_score+$css_score+$js_score)/3;
                $sqlg = $conn->prepare("UPDATE info set grade ='$grade'where ID='$ID' ");
                $sqlg->execute();
            $message="Congratulation !! you passed the quizes of all the languages in our 
            site, Are you  ready to take your degree from StartCoding ? click the button down hereto see and download your degree .";
            $btn="<button  class='buttonn' onclick='window.location.href=`degree.php`'>Degree</button>";      

            }else {
             $message="Now you must take the quizes of  other languages to be able to gratuate with a degree from StartCoding.";
             $btn="<button  class='buttonn' onclick='window.location.href=`datshbord.php`'>Other languages</button>";      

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
    <title>HTML quiz : level 3 </title>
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
z-index: 99;
    }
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
    <br><br><br><br><br><br><br><br><br>
    <h1>Results</h1>
   <div class="results" >
   <p class="res"> <?PHP echo "<br><br>Your past score is : " . $init_score . " out of " . $total_questions; ?>.</p>
   <p class="res">You scored  <?php echo $score; ?> out of <?php echo $total_questions; ?>.</p>
<p class="res">
   <?PHP if ($score >= 7.5) {
    echo "Congratulation!! <a class='name'>" . $name . "</a> you passed the quiz.";
    echo"<br>And your score in HTML is ".$html_score;
    echo "<br> You can redo the quiz if you are not satisfied with your score .<br>";
   echo"<br>";
    echo $message;
    echo"<br>";

    echo '<button  class="buttonn" onclick="window.location.href=`jslevels.php`">Repeat The Quiz</button>';
    echo $btn;

} else {echo ' Sorry !! You didnt pass the quiz .<br> You have to redo the quiz to move to the next level  or go back to choose another language ?
    <br> <br><button  class="buttonn" onclick="window.location.href=`htmllevel3.php`">RETRY</button>';
    echo '<button  class="buttonn" onclick="window.location.href=`language.php`">Other languages</button>';}
?></p>
</div>
<?php else: ?>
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