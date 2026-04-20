<?php
  include 'db.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Sriracha&display=swap');

  
body{
  margin:0;
  padding:0;
  font-family:sans-serif;
  background: rgb(255, 255, 255);
  min-height: 100vh;
}
.center,.content{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);


}

.click-me{
  display:block;
  width:160px;
  height:50px;
  background: #dde1e7;

  text-align:center;
  font-size:22px;
  line-height:50px;
  cursor:pointer;
  box-shadow: -3px -3px 7px #fffdfdcc,
              3px 3px 5px rgba(94, 104, 121, 0.342);

}


#click{
  display:none;
}
.click-me:hover{
  color: #08adef;
  box-shadow: inset 2px 2px 5px #babecc,
              inset -5px -5px 10px #ffffff73;
}
.content{
  opacity:0;
  visibility:hidden;  

  width: 330px;
  height: auto;

  background: #dde1e7;
  padding: 30px 35px 40px;
  box-sizing: border-box;
  border-radius: 5px;
  box-shadow: -6px -6px 10px rgba(255, 255, 255, 0.8),
               6px 6px 10px rgba(0, 0, 0, 0.2);
}

#times{
  position:absolute;
  right:10px;
  top:20px;
  font-size:25px;
  background: #dde1e7;
  padding: 3px;
  padding-left: 11px;
  padding-right: 11px;
  border-radius: 50%;

  box-shadow: -4px -4px 7px #fffdfdb7,
              3px 3px 5px rgba(94, 104, 121, 0.24);
  cursor:pointer;
}


#click:checked~.content{
  opacity:1;
  visibility:visible;
}

.text{
  font-size: 30px;
  color: #000000;
  font-weight: 600;
  text-align: center;
  letter-spacing: 2px;
}
form{
  margin-top: 40px;

}

input{
    display: block;
    height: 43px;
    width: 100%;
    background-color: rgba(255,255,255,0.07);
    border-radius: 3px;
    border: none;

    box-shadow: inset 2px 2px 5px #babecc,
              inset -5px -5px 10px #ffffff73;
    margin-top: 8px;

    font-size: 14px;
    font-weight: 300;
}
::placeholder{
    color: #4b4e4d;
    padding-left: 10px;
}
button{
  width: 100%;
  margin-top: 35px;
  padding: 12px;
  background: #dde1e7;-bottom: 32px;
 box-shadow: -4px -4px 7px #fffdfdb7,
                3px 3px 5px rgba(94, 104, 121, 0.388);
}
button:hover{
	box-shadow: inset -3px -3px 7px #ffffffb0, inset 3px 3px 5px rgba(94, 104, 121, 0.692);
}
body {
  margin: 0;
  box-sizing: border-box;
}
a:hover{
  background-color: #9de3f0;
  border: 2px solid rgb(208, 214, 219);
  border-radius: 20px;
}
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: rgb(255, 255, 255);
}
 .tleft {
  position:absolute;
  top:-15px;
  bottom: 100px;
  left: 45px;
  font-size: 30px;
  text-indent:50px;
  font-family: 'Times New Roman', Times, serif;
 }
.header .logo {
 text-align: end;
 width: 60px;
 height: 60px;
 border-radius: 25%;
 margin-left: 25px; 
}
.nav-items {
  font-size: 20px;
  display: flex;
  justify-content: space-around;
  align-items: center;
  background-color: rgb(255, 255, 255);
  margin-right: 20px;
}
.nav-items a {
  text-decoration: none;
  padding: 25px 20px;
}

.intro {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 100%;
  height: 500px;
  background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.5) 100%), url("https://img.freepik.com/premium-photo/financial-growth-graph-hand-business-people-are-documenting-office-finance-financial-ideas-loan-investments_104677-78.jpg?size=626&ext=jpg&ga=GA1.1.1618148678.1695133656&semt=sph");
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}
.intro h1 {
  font-family: sans-serif;
  font-size: 60px;
  color: #fff;
  font-weight: bold;
  text-transform: uppercase;
  margin: 0;
}
.intro p {
  font-size:40px;
  color: #f7f4f4;
  text-transform: uppercase;
  font-family:'Times New Roman', Times, serif;
  margin: 20px 0;
  word-spacing:20px;
  line-height:1.8;
  display: block;
}
.intro button {
  background-color: #5edaf0;
  color: #000;
  padding: 10px 25px;
  border: none;
  border-radius: 5px;
  font-size: 20px;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0px 0px 20px rgba(255, 255, 255, 0.4)
}
.about-me {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 80px;
  border-top: 2px solid #eeeeee;
}
.char{
  color:rgb(193, 194, 186) ;
  font-size: 75px;
}
 .functionality{
  text-align: center;
  font-size: 50px;
 }
.about-me img {
  width: 500px;
  max-width: 100%;
  height: auto;
  border-radius: 10px;
}
.about-me-text h2 {
  font-size: 30px;
  color: #333333;
  text-transform: uppercase;
  margin: 0;
}
.about-me-text p {
  font-size: 15px;
  color: #585858;
  margin: 10px 0;
}

.footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #302f49;
  padding: 40px 80px;
}
.footer .copy {
  color: #fff;
}
.bottom-links {
  display: flex;
  justify-content: space-around;
  align-items: center;
  padding: 40px 0;
}
.bottom-links .links {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 0 40px;
}
.bottom-links .links span {
  font-size: 20px;
  color: #fff;
  text-transform: uppercase;
  margin: 10px 0;
}
.bottom-links .links a {
  text-decoration: none;
  color: #a1a1a1;
  padding: 10px 20px;
}
#button{
  font-size: 15px;
}
#why1{
 color:rgb(9, 9, 163) ;
 text-indent: 50px;
 font-size: 35px;
 font-family:Arial, Helvetica, sans-serif
}
.unique{
  font-size:20px ;
  font-family:Arial, Helvetica, sans-serif;
  text-indent:30px ;
  position: relative;
  top: -30px;
}
.big{
  color:rgb(9,9,163);
}
.img2{
  position:relative;
 width:50%;
 height:50%S;
 text-indent: 100px;
 padding-right:50px;
 margin-left: 5%;
 display:flex;
 align-items:center;
}
table{
  margin-left: -1%;
}
span{
  font-size: 30px;
  padding:10px;
}
 footer {
 display:flex;
 flex-direction: column;
 background-color: black;
 align-items: center;
 color:white;
}
.footer1 {
 display:flex;
 flex-direction: column;
 align-items: center;
 color:white;
 margin-top:15px;
}
.social-media {
 display:flex;
 justify-content: center;
 color:white;
 flex-wrap: wrap;
}
.social-media a {
 color:white;
 margin:20px;
 border-radius: 5px;
 margin-top:10px;
 color:white;
}
.social-media a ion-icon {
 color:white;
 background-color: black;
}
.social-media a:hover ion-icon {
 color:red;
 transform: translateY(5px);
}
.footer2 {
 display: flex;
 width:100%;
 justify-content:space-evenly;
 align-items: center;
 text-decoration: none;
 flex-wrap: wrap;
}
.footer0 {
 font-weight:1200;
 transition-duration: 1s;
}
.footer0:hover {
 color:rgb(243, 168, 7);
}
.footer2 .heading {
 font-weight: 900;
 font-size: 18px;    
}
.footer3 {
 margin-top:60px;
 margin-bottom: 20px;
 display:flex;
 flex-wrap: wrap;
 justify-content: center;    
}
.footer2 .heading:hover {
 color:rgb(243, 168, 7);
}
.footer2 .div:hover {
 transform: scale(1.05);
}
.footer3 h4 {
margin:0 10px;
}
.footer2 div {
 margin:10px;
}
.icon1 a{
max-width:50px;
color:"white ";
}
center.all1 a{
color:blue;
font-size: 3 rem;
text-indent: 40px;
justify-content: space-between;
}
</style>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple HTML HomePage</title>
  <script src="https://kit.fontawesome.com/a86e556d16.js" crossorigin="anonymous"></script>
  </head>
<body>
  <header class="header">
    <img src="https://tse1.mm.bing.net/th?id=OIP.-_WiKuv0S0G4Gnr3yNAIFQHaHa&pid=Api&P=0&h=180" class="logo">
    <div class="tleft"><h3>Budget Buddy</h3></div>
    <nav class="nav-items">
      <a href="#">Home</a>
      <a href="Login.html" name="login">Login</a>
      <a href="/Register.html" name="sigup" >Sign Up</a>
      <a href="#feat">Features</a>
      <a href="#abus">About us</a>
      <a href="#cont">Contact us</a>
    </nav>
  </header>
  <main>
    <div class="intro"><p><span class="char">&#8220;</span><h1>Managing money , made easy</h1><span class="char">&#8221;</span></div>
   <div>
      <div class="functionality" id="feat"><h1>Features</h1>
    <p><h4>Budget Buddy has easy and various features </h4></p>
   </div>
   </div>
    <div>
     <table>
      <tr class="unique">
      <td><span class="big">&#10004;</span>In-depth guides to improve finances</td>
      <td><span class="big">&#10004;</span>Tools and calculators to help keep track and plan ahead</td>
      <td><span class="big">&#10004;</span>Support over the phone and online</td>
      </tr>
   </table>
 <center><img src=" https://d1krbhyfejrtpz.cloudfront.net/blog/wp-content/uploads/2019/02/07164654/Mint.jpg"></center>
</div>
</div>
    <div class="about-me">
      <div class="about-me-text">
        <h2 id="abus">
        <span>“I now know how much money I'll have to live on when I retire”</span></h2>
        </div>
      <img src="https://www.moneyhelper.org.uk/content/dam/maps/en/home-page-only/three-men-laughing-together-840x420.png.pic.624.312.low.jpg" alt="me" class="img2">
    </div>
  </main>
  <footer id="cont">
    <div class="footer0"><h1>BudgetBuddy</h1></div>
    <div class="footer1">
        Connect with us at
        <div class="icon1 all1">
          <a href="https://facebook.com">
          <i class="fa-brands fa-facebook"></i>
        </a>
          <a href="https://google.com">
          <i class="fa-brands fa-google"></i>
        </a>
        <a href="https://twitter.com">
        <i class="fa-brands fa-square-twitter"></i>
      </a>
      </div>
    </div>

    <div class="footer2">
        <div class="product">
            <div class="heading">Products</div>
            <div class="div">Sell your Products</div>
            <div class="div">Advertise</div>
            <div class="div">Pricing</div>
            <div class="div">Product Business</div>
        </div>
        <div class="services">
            <div class="heading">Services</div>
            <div class="div">Return</div>
            <div class="div">Cash Back</div>
            <div class="div">Affiliate Marketing</div>
            <div class="div">Others</div>
        </div>
        <div class="Company">
            <div class="heading">Company</div>
            <div class="div">Complaint</div>
            <div class="div">Careers</div>
            <div class="div">Affiliate Marketing</div>
            <div class="div">Support</div>
        </div>
        <div class="Get Help">
            <div class="heading">Get Help</div>
            <div class="div">Help Center</div>
            <div class="div">Privacy Policy</div>
            <div class="div">Terms</div>
            <div class="div">Login</div>
        </div>
    </div>
    <div class="footer3">
        Copyright ©
        <h4>BudgetBuddy</h4>
        2021-2028
    </div>
</footer>
</body>
</html>