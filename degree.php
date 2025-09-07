<!DOCTYPE html>
<html>
<head>
    <title>Congratulation</title>
    <style>
        /* CSS Styles */
        body {
            
justify-content: center;
align-items: center;
min-height:140vh;

flex-direction: column;
text-align: center;
background: #002;
background-repeat:no-repeat;
background-image:url("imm.PNG");
background-size: 1350px 900px;
        }
       
        .first{
    font-size: 20px;
    font-weight: 200;
    text-shadow: 20px;
    color: rgb(103, 112, 245);
    font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
}  
.second{
        font-size: 30px;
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

.third{font-size: 40px;
    font-weight: 200;
    text-shadow: 20px;
    color: rgb(103, 112, 245);
    font-family:Georgia, 'Times New Roman', Times, serif;}
  
        
        .print-button {
            text-align: center;
            
        }
        
        .print-button button {
            background-color: #4CAF50;
            color: white;
            border: none;
           
            padding: 10px 20px;
        
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
        }
        .print-button button:hover {
  background-color: plum;
  color: #fff;
  transform: scale(1.3);
}

.print-button button:hover::before {
  transform: translateX(100%);
}

.print-button button::after {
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

.print-button button:hover::after {
  width: 200px;
  height: 200px;
}

.print-button button:active::after {
  background-color: rgba(255, 255, 255, 0.7);
}
.print-button button{ display: inline-block;
  padding: 30px 20px;
  background-color: plum;
  color: white;
  font-size: 19px;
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
        @media print {
            .print-button {
                display: none;
            }
    



        }
        .info{
            line-height: 1;
            font-family: Brush Script MT ;
            color:rgb(81,98,144);
            font-size:60px;
            
        }
        .info3{
            
            line-height: 1;
            font-family:Georgia;
            color:rgb(127,127,127);
            font-size:1.2em;
        }
        .info4{
            
            line-height: 1;
            font-family:Georgia;
            color: rgb(235, 87, 136);
            font-size:35px;
        }
    </style>
</head>
<body class="degree-container">
   
  
        
        <br> <br> <br> <br> <br> <br> <br> <br> <br> <br><br><br>
        <div >
        <?php
        
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "start_coding";
session_start();
$ID = $_SESSION['ID'];
$conn = new mysqli($servername, $username, $password, $dbname);
//info
$query = "select * from info where ID='$ID' limit 1 ";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    $name = $data['Name'];
    $grade = $data['Grade'];
    }
 else {
    echo "Query information failed: " . $conn->error;
}
$currentDate = date('Y-m-d'); 

        echo "<div class='info' ><br><br>$name </div>";
        echo "<div class='info3'><br>For participating in the 2023 edition of  <span class='first'> Start</span><span class='second'>Coding</span><span class='third'>.</span><br>The candidate has achieved an<span class='second'> $grade </span> grade in development web<br> languages (<span class='first'> HTML,CSS, JavaScript</span>) on <span class='info4'> $currentDate </span> . </div>";
        
      

        ?>
        

    </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="print-button">
            <button onclick="window.print()">Print</button>
        </div>
    <script>
        function printCertificate() {
            var originalBackground = document.body.style.backgroundImage;

            // Temporarily enable background printing
            document.body.style.backgroundImage = "url('imm.PNG')";
            document.body.style.backgroundRepeat = "no-repeat";
            document.body.style.backgroundSize = "cover";

            // Print the certificate
            window.print();

            // Reset the background style
            document.body.style.backgroundImage = originalBackground;
        }
    </script>
</body>
</html>