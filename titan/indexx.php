<!DOCTYPE html>
<html>
<head>
<title>Simple E-Commerce</title>
<style>
body{
  font-family: Arial;
  text-align: center;
  background:#111;
  color:white;
}
form{
  margin:20px;
  padding:20px;
  background:#222;
  display:inline-block;
  border-radius:10px;
}
input{
  margin:5px;
  padding:8px;
  width:200px;
}
button{
  padding:8px 15px;
  background:gold;
  border:none;
  cursor:pointer;
}
.product{
  background:#222;
  margin:10px auto;
  padding:10px;
  width:200px;
  border-radius:10px;
}
</style>
</head>
<body>

<h1>Simple E-Commerce</h1>

<p id="msg"></p>

<!-- REGISTER -->
<form onsubmit="register(event)">
<h2>Register</h2>
<input type="text" id="rname" placeholder="Name" required><br>
<input type="email" id="remail" placeholder="Email" required><br>
<input type="password" id="rpass" placeholder="Password" required><br>
<button>Register</button>
</form>

<!-- LOGIN -->
<form onsubmit="login(event)">
<h2>Login</h2>
<input type="email" id="lemail" placeholder="Email" required><br>
<input type="password" id="lpass" placeholder="Password" required><br>
<button>Login</button>
</form>

<h2>Products</h2>
<div id="products"></div>

<script>
// LOCAL STORAGE DATABASE
let users = JSON.parse(localStorage.getItem("users")) || [];
let products = [
  {name:"Watch", price:1000},
  {name:"Bag", price:500},
  {name:"Shoes", price:1500}
];

// SHOW PRODUCTS
function showProducts(){
  let output = "";
  products.forEach(p=>{
    output += `<div class="product">${p.name} - ₹${p.price}</div>`;
  });
  document.getElementById("products").innerHTML = output;
}
showProducts();

// REGISTER
function register(e){
  e.preventDefault();
  let name = document.getElementById("rname").value;
  let email = document.getElementById("remail").value;
  let pass = document.getElementById("rpass").value;

  users.push({name,email,pass});
  localStorage.setItem("users", JSON.stringify(users));

  document.getElementById("msg").innerText = "Registered Successfully!";
}

// LOGIN
function login(e){
  e.preventDefault();
  let email = document.getElementById("lemail").value;
  let pass = document.getElementById("lpass").value;

  let user = users.find(u => u.email === email && u.pass === pass);

  if(user){
    document.getElementById("msg").innerText = "Welcome " + user.name;
  } else {
    document.getElementById("msg").innerText = "Invalid Login!";
  }
}
</script>

</body>
</html>