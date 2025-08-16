 <html>
 <head>
     <style type="text/css">
         #feature{
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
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
#feature .fea-box{
    width: 500px;
    height: 200px;
    margin-bottom: 0px;
    align-items: center;
}
#feature .fea-box h6{
    display: inline-block;
    padding: 9px 8px 6px 8px;
    line-height: 1;
    border-radius: 4px;
    color: black;
    background-color: wheat;
}
     </style>
 </head>
 <body>
    <div id="feature" class="p1">
        <div class="fea-box">
            <a href="adminlogin.php"><h2>ADMIN</h2></a>
        </div>

        <div class="fea-box">
            <a href="login.php"><h2>USER</h2></a>
        </div>
    </div>