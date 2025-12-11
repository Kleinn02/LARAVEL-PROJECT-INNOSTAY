<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innostay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://fonts.googleapis.com/css?family=Maiden Orange' rel='stylesheet'>
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <link rel="stylesheet" href="{{ asset('hotel.blade.css') }}">
    <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="header"> 
        <div class="container-fluid">
            <div class="row">
                <div class="col-5 mt-2">
                    <h1 class="logo">Innostay</h1><br>
                    
                </div>
                <div class="col-4 mt-2">
                    <ul class="navbar">
                        <li class="inline"><a href="#">HOME</a></li>
                        <li class="inline"><a href="#">SERVICE</a></li>
                        <li class="inline"><a href="#">MENU</a></li>
                    </ul>
                </div>
                <div class="col-3 mb-2">
                    <button class="btn" id="loginbtn">Sign In</button>
                    <button class="btn" id="registerbtn">Register</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container" style="position: absolute; left: 8%; bottom: 55%; width: 100%; height: 200px; background-color: #D9D9D9; border-radius: 20px; overflow: hidden">
        <div class="border-box">
            <div class="row">
            <img src="{{ asset('images/backgroundd.png') }}" alt="" style="width: 19%; height: 90%; left: 1%; bottom: 5%; border-radius: 100%">
            <h2 style="position: absolute; left: 70%; bottom: 40%; overflow: hidden; transform: translateX(-50%);">Andrey Cyle Hermac</h2>
            </div>
        </div>
    </div>
    <div class="container-1" style="position: relative; top: 250px; width: 99.2%;">
        <div class="border-box">
            <div class="row">
            <div id="slider">
   <input type="radio" name="slider" id="slide1" checked>
   <input type="radio" name="slider" id="slide2">
   <input type="radio" name="slider" id="slide3">
   <input type="radio" name="slider" id="slide4">
   <div id="slides">
      <div id="overflow">
         <div class="inner">
            <div class="slide slide_1">
               <div class="slide-content">
                  <h2>Personal Details</h2>
                  <p>Content for Slide 1</p>
               </div>
            </div>
            <div class="slide slide_2">
               <div class="slide-content">
                  <h2>Password and Security</h2>
                  <p>Content for Slide 2</p>
               </div>
            </div>
            <div class="slide slide_3">
               <div class="slide-content">
                  <h2>My Bookings</h2>
                  <p>Content for Slide 3</p>
               </div>
            </div>
            <div class="slide slide_4">
               <div class="slide-content">
                  <h2>Ratings and Reviews</h2>
                  <p>Content for Slide 4</p>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div id="controls">
      <label for="slide1"></label>
      <label for="slide2"></label>
      <label for="slide3"></label>
      <label for="slide4"></label>
   </div>
</div>
            </div>
        </div>
    </div>
</body>
</html>