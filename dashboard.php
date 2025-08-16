<html>
<head>
    <title>Documentation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>

        body, html {

  height: 100%;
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

* {
  box-sizing: border-box;
}

.bg-img {
  /* The image used */
  background-image: url("nep.jpg");

  /* Control the height of the image */
  min-height: 380px;

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
}

/* Add styles to the form container */
.container {
  position: absolute;
  right: 0;
  margin: 20px;
  max-width: 350px;
  padding: 16px;
  background-color: white;
  border-radius: 10px;

}

.select{
    background-color: transparent;
    padding: 10px 20px;
    border: 2px solid black;
    width: 100%;
    border-radius: 10px;
    cursor: pointer;

   
}


/* Set a style for the button */
.btn {
  background-color: #04AA6D;
  color: white;
  padding: 10px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
  background-color: gray;
}

#feature{
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}
#feature h2{
    font-size: xxx-large;
    color: black;
    text-align: center;
    border: 1px solid black;
    width: 100%;
}
#feature .fea-box{
    width: 200px;
    text-align: center;
    padding: 20px 10px;
    box-shadow: 20px 20px 34px rgba(0 ,0 ,0 ,0.3);
    border: 1px solid black;
    border-radius: 5px;
    margin: 15px 0;
}
#feature .fea-box:hover{
    box-shadow: 10px 10px 54px rgba(70,62,221,0.1);
}
#feature .fea-box img{
    width: 100%;
    margin-bottom: 0px;
}
#feature .fea-box h6{
    display: inline-block;
    padding: 9px 8px 6px 8px;
    line-height: 1;
    border-radius: 4px;
    color: black;
    background-color:wheat;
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
          <a class="nav-link active" aria-current="page" id="active1" href="dashboard.php"><b>HOME</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="about.php"><b>ABOUT</b></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="searchview.php"><b>RESERVE YOUR TICKET</b></a>
        </li>    
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="busrouteview.php"><b>ROUTE DETAILS</b></a>
        </li>       
      </ul>
    </div>
    <a href="searchview.php"><i class="fa-solid fa-magnifying-glass fa-2xl" id="icon"></i></a>
      <a href="viewp.php"><i class="fa-solid fa-user fa-2xl" id="icon"></i></a>
      <a href="ticketdetail.php"><i  class="fa-solid fa-ticket fa-2xl" id="icon1" ></i></a>
  </div>
    
</nav>

<div class="bg-img">
</div>

<div>
    <h1>Welcome to Online Bus Sewa</h1>
    <p>Nepal's first online realtime bus ticket booking platform powered by small heaven travel and tours Pvt. Ltd. BusSewa nepal came into existence with a vision of innovating business processes of Travel Operators in Nepal to provide quality service to road passengers. BusSewa ensures the tickets booking accessible to passengers at transparent prices with no booking charges. Passengers can get the most accurate real time data of bus seat availability from among the list of operators.</p>
</div>

  <div id="feature" class="p1">
        <h2>FEATURES VEHICLES</h2>
        <div class="fea-box">
            <a href="#"><img src="BUS2.jpg" alt="click me"  width="200" height="150">
                <h6>Super Delux (Bus)</h6></a>
        </div>

        <div class="fea-box">
            <a href="#"><img src="BUS3.jpg" alt="click me"  width="200" height="150">
                <h6>Sofa Seat Bus</h6></a>
        </div>

        <div class="fea-box">
            <a href="#"><img src="BUS7.jpg" alt="click me"  width="200" height="150">
                <h6>Mini Bus</h6></a>
        </div>

        <div class="fea-box">
            <a href="#"><img src="BUS5.jpg" alt="click me"  width="200" height="150"></a>
             <h6> Delux Bus</h6>
        </div>

        <div class="fea-box">
            <a href="#"><img src="BUS6.jpg" alt="click me"  width="200" height="150">
                <h6> Delux Bus</h6></a>
        </div>
    </div>

        <?php
            include 'footer.php';
        ?>
   
    <script src="https://kit.fontawesome.com/71e90eb4d2.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>
</html>