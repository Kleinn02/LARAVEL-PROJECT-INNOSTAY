<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="Login.css">
    <title>Innostay</title>
</head>
<body>
 <div class="wrapper">

<!----------------------------- Form box ----------------------------------->
    <!-- Modal -->
    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-5 p-4" 
         style="
           background: rgba(255, 255, 255, 0.15);
           backdrop-filter: blur(20px);
           -webkit-backdrop-filter: blur(20px);
           border: 1px solid rgba(255, 255, 255, 0.2);
           height: 550px;
           border-radius: 20px;
         ">

      
      <!-- Form box -->
      <div class="form-box">
        <!-- Custom close button in top-right -->
        <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close"></button>
        <!-- Login form -->
        <div class="login-container active" id="login">
          <div class="top text-center mb-4">
            <header class="fs-3 fw-bold" style="left: 20px";>Welcome to Innostay</header>
            <span>Don't have an account? <a href="#" onclick="register()">Sign Up</a></span>
          </div>
            <form method="POST" action="{{ route('login') }}">
              @csrf
              <div class="input-box">
                <input type="email" class="input-field" placeholder="Email" name="email" required>
                <i class="bx bx-user"></i>
              </div>
              <div class="input-box">
                <input type="password" class="input-field" placeholder="Password" name="password" required>
                <i class="bx bx-lock-alt"></i>
              </div>
              <div class="input-box">
                <input type="submit" class="submit" value="Sign In">
              </div>
            </form>
            <div class="two-col">
              <div class="one">
                <input type="checkbox" id="login-check">
                <label for="login-check"> Remember Me</label>
              </div>
              <div class="two">
                <label><a href="#">Forgot password?</a></label>
              </div>
            </div>
          </div>

          <!-- registration form -->
          <div class="register-container" id="register">
            <div class="top"><br>
              <span>Have an account? <a href="#" onclick="login()">Login</a></span>
              <header class="fs-3 fw-bold" style="left: 110px";>Register</header>
            </div>
            <form method="POST" action="{{ route('register') }}">
              @csrf
              <div class="two-forms">
                <div class="input-box">
                  <input type="text" class="input-field" placeholder="Firstname" name="first_name" required>                        
                  <i class="bx bx-user"></i>
                </div>
                <div class="input-box">
                  <input type="text" class="input-field" placeholder="Lastname" name="last_name" required>
                  <i class="bx bx-user"></i>
                </div>
              </div>
              <div class="input-box">
                <input type="email" class="input-field" placeholder="Email" name="email" required>
                <i class="bx bx-envelope"></i>
              </div>
              <div class="input-box">
                <input type="password" class="input-field" placeholder="Password" name="password" required>
                <i class="bx bx-lock-alt"></i>
              </div>
              <div class="input-box">
                <input type="password" class="input-field" placeholder="Confirm Password" name="password_confirmation" required>
                <i class="bx bx-lock-alt"></i>
              </div>
              <div class="input-box">
                <input type="submit" class="submit" value="Register">
              </div>
              <div class="two-col">
                <div class="one"></div>
                <div class="two">
                  <label><a href="#">Terms & conditions</a></label>
                </div>
              </div>
            </form>
          </div>

        </div>
        <!-- Your SignIn.blade.php content ends here -->

      </div>
    </div>
  </div>
</div>

</div>
</body>
</html>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
    /* POPPINS FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body{
    background: transparent;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    overflow: hidden;
}
.wrapper{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 110vh;
    background: rgba(39, 39, 39, 0.4);
}

.link:hover, .active{
    border-bottom: 2px solid #fff;
}

.btn:hover{
    background: rgba(255, 255, 255, 0.3);
}
#registerBtn{
    margin-left: 15px;
}
.btn.white-btn{
    background: rgba(255, 255, 255, 0.7);
}
.btn.btn.white-btn:hover{
    background: rgba(255, 255, 255, 0.5);
}
.nav-menu-btn{
    display: none;
}
.form-box {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    width: 490px;
    height: 550px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 400px;
    min-height: 420px;
}

.login-container {
    width: 400px;
    height: 420px;
    background: transparent;
    padding: 30px;
    display: flex;
    flex-direction: column;
    transition: .5s;
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.register-container {
    width: 400px;
    height: 580px;
    background: transparent;
    padding: 30px;
    display: flex;
    flex-direction: column;
    transition: .5s;
    position: absolute;
    opacity: 0;
    pointer-events: none;
}


.login-container.active,
.register-container.active {
    opacity: 1;
    pointer-events: auto;
    position: relative;
}


.top span{
    color: #fff;
    font-size: small;
    padding: 10px 0;
    display: flex;
    justify-content: center;
}
.top span a{
    font-weight: 500;
    color: #fff;
    margin-left: 5px;
}
header{
    color: #fff;
    font-size: 30px;
    text-align: center;
    padding: 10px 0 30px 0;
}
.two-forms{
    display: flex;
    gap: 10px;
}
.input-field{
    font-size: 15px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    height: 50px;
    width: 100%;
    padding: 0 10px 0 45px;
    border: none;
    border-radius: 30px;
    outline: none;
    transition: .2s ease;
}
.input-field:hover, .input-field:focus{
    background: rgba(255, 255, 255, 0.25);
}
::-webkit-input-placeholder{
    color: #fff;
}
.input-box i{
    position: relative;
    top: -35px;
    left: 17px;
    color: #fff;
}
.submit{
    font-size: 15px;
    font-weight: 500;
    color: black;
    height: 45px;
    width: 100%;
    border: none;
    border-radius: 30px;
    outline: none;
    background: rgba(255, 255, 255, 0.7);
    cursor: pointer;
    transition: .3s ease-in-out;
}
.submit:hover{
    background: rgba(255, 255, 255, 0.5);
    box-shadow: 1px 5px 7px 1px rgba(0, 0, 0, 0.2);
}
.two-col{
    display: flex;
    justify-content: space-between;
    color: #fff;
    font-size: small;
    margin-top: 10px;
}
.two-col .one{
    display: flex;
    gap: 5px;
}
.two label a{
    text-decoration: none;
    color: #fff;
}
.two label a:hover{
    text-decoration: underline;
}

@media only screen and (max-width: 786px){
    .nav-button{
        display: none;
    }
    .nav-menu.responsive{
        top: 100px;
    }
    .nav-menu{
        position: absolute;
        top: -800px;
        display: flex;
        justify-content: center;
        background: rgba(255, 255, 255, 0.2);
        width: 100%;
        height: 90vh;
        backdrop-filter: blur(20px);
        transition: .3s;
    }
    .nav-menu ul{
        flex-direction: column;
        text-align: center;
    }
    .nav-menu-btn{
        display: block;
    }
    .nav-menu-btn i{
        font-size: 25px;
        color: #fff;
        padding: 10px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        cursor: pointer;
        transition: .3s;
    }
    .nav-menu-btn i:hover{
        background: rgba(255, 255, 255, 0.15);
    }
}
@media only screen and (max-width: 540px) {
    .wrapper{
        min-height: 100vh;
    }
    .form-box{
        width: 100%;
        height: 500px;
    }
    .register-container, .login-container{
        width: 100%;
        padding: 0 20px;
    }
    .register-container .two-forms{
        flex-direction: column;
        gap: 0;
    }
}
</style>

<script>
    

   function myMenuFunction() {
    var i = document.getElementById("navMenu");

    if(i.className === "nav-menu") {
        i.className += " responsive";
    } else {
        i.className = "nav-menu";
    }
   }

    var a = document.getElementById("loginBtn");
    var b = document.getElementById("registerBtn");
    var x = document.getElementById("login");
    var y = document.getElementById("register");

    function login() {
        x.classList.add("active");
        y.classList.remove("active");
        a.className = "btn white-btn";
        b.className = "btn";
    }
    
    function register() {
        y.classList.add("active");
        x.classList.remove("active");
        a.className = "btn";
        b.className = "btn white-btn";
    }
    
    function handleLogin(event) {
    event.preventDefault(); // prevent form submission

    const username = document.getElementById("login-username").value.trim();
    const password = document.getElementById("login-password").value.trim();

    if (!username || !password) {
        alert("Please enter both username and password.");
        return;
    }

    // Simulate login (replace with real API call later)
    console.log("Logging in with:", { username, password });
    alert("Login successful (simulated)!");
}

function handleRegister(event) {
    event.preventDefault(); // prevent form submission

    const firstname = document.getElementById("register-firstname").value.trim();
    const lastname = document.getElementById("register-lastname").value.trim();
    const email = document.getElementById("register-email").value.trim();
    const password = document.getElementById("register-password").value.trim();

    if (!firstname || !lastname || !email || !password) {
        alert("Please fill in all fields.");
        return;
    }

    // Simulate registration (replace with real API call later)
    console.log("Registering with:", { firstname, lastname, email, password });
    alert("Registration successful (simulated)!");
}

</script>