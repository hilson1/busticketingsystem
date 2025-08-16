<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>about</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<style type="text/css">
			* {
		  box-sizing: border-box;
		}

		body {
		  margin: 0;
		  font-family: Arial;
		}

		/* The grid: Four equal columns that floats next to each other */
		.column {
		  float: left;
		  width: 25%;
		  padding: 10px;
		}

		/* Style the images inside the grid */
		.column img {
		  opacity: 0.8; 
		  cursor: pointer; 
		}

		.column img:hover {
		  opacity: 1;
		}

		/* Clear floats after the columns */
		.row:after {
		  content: "";
		  display: table;
		  clear: both;
		}

		/* The expanding image container */
		.container {
		  position: relative;
		  display: none;
		}

		/* Expanding image text */
		#imgtext {
		  position: absolute;
		  bottom: 15px;
		  left: 15px;
		  color: white;
		  font-size: 20px;
		}

		/* Closable button inside the expanded image */
		.closebtn {
		  position: absolute;
		  top: 10px;
		  right: 15px;
		  color: white;
		  font-size: 35px;
		  cursor: pointer;
		}
        #active1{
            color: green;
        }
        #icon{
            color: black;
            margin-right: 20px;
        }
        #icon:hover{
             color: green;
        }
        #icon1{
            margin-right: 15px;
            color: black;
        }
        #icon1:hover{
             color: green;
        }
        .navbar-nav:hover{
          color: green;
        }

</style>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-light bg-light">
	  <div class="container-fluid">
     <a href="first.php"><img src="logo.jpg" class="logo" height="50" width="100"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0" id="navi">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page"  href="dashboard.php"><b>HOME</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" id="active1" href="about.php"><b>ABOUT</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="searchview.php"><b>RESERVE YOUR TICKET</b></a>
        </li>    
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="busrouteview.php"><b>ROUTE DETAILS</b></a>
        </li>       
      </ul>
    </div>
      <a href="viewp.php"><i class="fa-solid fa-user fa-2xl" id="icon"></i></a>
      <i  class="fa-solid fa-ticket fa-2xl" id="icon1" ></i></a>
  </div>
    
</nav>
<!-- The four columns -->
<div class="row">
  <div class="column">
    <img src="BUS10.jpg" alt="Nature" style="width:100% ; height:250px" onclick="myFunction(this);">
  </div>
  <div class="column">
    <img src="BUS11.jpg" alt="Snow" style="width:100%;height:250px" onclick="myFunction(this);">
  </div>
  <div class="column">
    <img src="BUS12.jpg" alt="Mountains" style="width:100%;height:250px" onclick="myFunction(this);">
  </div>
  <div class="column">
    <img src="BUS14.jpg" alt="Lights" style="width:100%;height:250px" onclick="myFunction(this);">
  </div>
</div>

<div class="container">
  <span onclick="this.parentElement.style.display='none'" class="closebtn">&times;</span>
  <img id="expandedImg" style="width:100%">
  <div id="imgtext"></div>
</div>
<br>

<div>
	<p><h1>HAMRO YATRA</h1><br>Nepal’s first online realtime bus ticket booking platform powered by AH Company. BusSewa nepal came into existence with a vision of innovating business processes of Travel Operators in Nepal to provide quality service to road passengers. BusSewa ensures the tickets booking accessible to passengers at transparent prices with no booking charges. Passengers can get the most accurate real time data of bus seat availability from among the list of operators.</p>
</div>
<br>
	</div>
    <?php
            include 'footer.php';
        ?>
   
    <script src="https://kit.fontawesome.com/71e90eb4d2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
<script type="text/javascript">
	function myFunction(imgs) {
  var expandImg = document.getElementById("expandedImg");
  var imgText = document.getElementById("imgtext");
  expandImg.src = imgs.src;
  imgText.innerHTML = imgs.alt;
  expandImg.parentElement.style.display = "block";
}
    </script>
</body>
</html>