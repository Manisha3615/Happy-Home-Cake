<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
     <link rel="stylesheet" href="index.css?v=1.0">
<title>Happy Home Cakes</title>
<link rel="icon" href="/happyhomecake/favicon.ico">
<style>
#product-item {
    background-color: white;
    border: 1px solid #ddd;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    max-width: 300px; /* Max width for individual product card */
    margin: auto;
}

#product-item img {
    width: 100%;
    height: auto;
    max-height: 200px;
    object-fit: cover;
}

.product-name {
    font-size: 1.2em;
    margin: 10px 0;
}

.price {
    color: grey;
    font-size: 1.1em;
    margin-bottom: 15px;
}

.add-to-cart {
    background-color: #000;
    color: white;
    padding: 15px 15px;
    border: none;
    cursor: pointer;
    width: 50%;
    font-size: 1em;
    border-radius: 10px;
}

.add-to-cart:hover {
    opacity: 0.7;
}

</style>
</head>
<body>
        <?php include 'headers.php'; ?>
     <div>
          <div style="background-color: #f9f3e5ff; padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Our Best seller</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Butterscotch Pastry" data-price="110.00">
                         <img src="./images/ButterscotchPastry.jpg" alt="Butterscotch Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Butterscotch Pastry</h2><br>
                         <pre class="price">₹<span>110.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Choco Chip Brownie" data-price="60.00">
                         <img src="./images/Choco Chip Brownie.jpg" alt="Choco Chip Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Choco Chip Brownie</h2><br>
                         <pre class="price">₹<span>60.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Banoffee Tart" data-price="250.00">
                         <img src="./images/BanoffeeTart.jpeg" alt="Banoffee Tart">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Banoffee Tart</h2><br>
                         <pre class="price">₹<span>250.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Blueberry Cheesecake" data-price="190.00">
                         <img src="./images/Blueberry Cheesecake.jpg" alt="Blueberry Cheesecake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Blueberry Cheesecake</h2><br>
                         <pre class="price">₹<span>190.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Blueberry Crumble Muffin" data-price="200.00">
                         <img src="./images/BlueberryCrumbleMuffin.jpeg" alt="Blueberry Crumble Muffin">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Blueberry Crumble Muffin</h2><br>
                         <pre class="price">₹<span>200.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Dutch Truffle Cake" data-price="550.00">
                         <img src="./images/Dutch Truffle Cake.jpeg" alt="Dutch Truffle Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Dutch Truffle Cake</h2><br>
                         <pre class="price">₹<span>550.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
          <div style="padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">New Year Special</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Bundt Cake" data-price="360.00">
                         <img src="./images/Bundt Cake.jpeg" alt="Bundt Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Bundt Cake</h2><br>
                         <pre class="price">₹<span>360.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Tiramisu Jar" data-price="160.00">
                         <img src="./images/Tiramisu Jar.jpg" alt="Tiramisu Jar">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Tiramisu Jar</h2><br>
                         <pre class="price">₹<span>160.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Toffee Pudding" data-price="150.00">
                         <img src="./images/Toffee Pudding.jpeg" alt="Toffee Pudding">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Toffee Pudding</h2><br>
                         <pre class="price">₹<span>150.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Plum Cake" data-price="190.00">
                         <img src="./images/Plum Cake.jpeg" alt="Plum Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Plum Cake</h2><br>
                         <pre class="price">₹<span>190.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Chocolate Orange Stollen" data-price="290.00">
                         <img src="./images/Chocolate Orange Stollen.jpeg" alt="Chocolate Orange Stollen">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Chocolate Orange Stollen</h2><br>
                         <pre class="price">₹<span>290.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Butter Croissant" data-price="150.00">
                         <img src="./images/Butter Croissant.jpeg" alt="Butter Croissant">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Butter Croissant</h2><br>
                         <pre class="price">₹<span>150.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
          <div style="background-color: #f9f3e5ff; padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Gift Hampers</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Gift Hamper 6 pcs" data-price="750.00">
                         <img src="./images/ButterscotchPastry.jpg" alt="Gift Hamper 6 pcs">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Gift Hamper 6 pcs</h2><br>
                         <pre class="price">₹<span>750.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Gift Hamper 12 pcs" data-price="1100.00">
                         <img src="./images/Choco Chip Brownie.jpg" alt="Gift Hamper 12 pcs">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Gift Hamper 12 pcs</h2><br>
                         <pre class="price">₹<span>1100.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Gift Hamper 15 pcs" data-price="2150.00">
                         <img src="./images/BanoffeeTart.jpeg" alt="Gift Hamper 15 pcs">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Gift Hamper 15 pcs</h2><br>
                         <pre class="price">₹<span>2150.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
          <div style="padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Cakes</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Bundt Cake" data-price="360.00">
                         <img src="./images/Bundt Cake.jpeg" alt="Bundt Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Bundt Cake</h2><br>
                         <pre class="price">₹<span>360.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Fresh Cream Pineapple Cake" data-price="460.00">
                         <img src="./images/Fresh Cream Pineapple Cake.jpg" alt="Fresh Cream Pineapple Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Fresh Cream Pineapple Cake</h2><br>
                         <pre class="price">₹<span>460.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Plum Cake" data-price="190.00">
                         <img src="./images/Plum Cake.jpeg" alt="Plum Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Plum Cake</h2><br>
                         <pre class="price">₹<span>190.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Lotus Biscoff Cheesecake" data-price="690.00">
                         <img src="./images/Lotus Biscoff Cheesecake.jpeg" alt="Lotus Biscoff Cheesecake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Lotus Biscoff Cheesecake</h2><br>
                         <pre class="price">₹<span>690.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Red Velvet cake" data-price="380.00">
                         <img src="./images/Red Velvet cake.jpeg" alt="Red Velvet cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Red Velvet cake</h2><br>
                         <pre class="price">₹<span>380.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Fresh Fruit & Cream Cake" data-price="500.00">
                         <img src="./images/Fresh Fruit & Cream Cake.jpeg" alt="Fresh Fruit & Cream Cake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Fresh Fruit & Cream Cake</h2><br>
                         <pre class="price">₹<span>500.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
          <div style="background-color: #f9f3e5ff; padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Pasteries</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Butterscotch Pastry" data-price="110.00">
                         <img src="./images/ButterscotchPastry.jpg" alt="Butterscotch Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Butterscotch Pastry</h2><br>
                         <pre class="price">₹<span>110.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Fresh Cream Pineapple Pastry" data-price="160.00">
                         <img src="./images/Fresh Cream Pineapple Pastry.jpg" alt="Fresh Cream Pineapple Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Fresh Cream Pineapple Pastry</h2><br>
                         <pre class="price">₹<span>160.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Choco Vanila Oreo Pastry" data-price="220.00">
                         <img src="./images/Choco Vanila Oreo Pastry.jpeg" alt="Choco Vanila Oreo Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Choco Vanila Oreo Pastry</h2><br>
                         <pre class="price">₹<span>220.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Rich Chocolate Pastry" data-price="190.00">
                         <img src="./images/Rich Chocolate Pastry.jpg" alt="Rich Chocolate Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Rich Chocolate Pastry</h2><br>
                         <pre class="price">₹<span>190.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Hazelnut Mousse Pastry" data-price="280.00">
                         <img src="./images/Hazelnut Mousse Pastry.jpeg" alt="Hazelnut Mousse Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Hazelnut Mousse Pastry</h2><br>
                         <pre class="price">₹<span>280.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Dark Chocolate Mousse Pastry" data-price="250.00">
                         <img src="./images/Dark Chocolate Mousse Pastry.jpeg" alt="Dark Chocolate Mousse Pastry">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Dark Chocolate Mousse Pastry</h2><br>
                         <pre class="price">₹<span>250.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
          <div style="padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Brownies</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Outrageous Chocolate Brownie" data-price="270.00">
                         <img src="./images/Outrageous Chocolate Brownie.jpg" alt="Outrageous Chocolate Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Outrageous Chocolate Brownie</h2><br>
                         <pre class="price">₹<span>270.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Walnut Brownie" data-price="160.00">
                         <img src="./images/Walnut Brownie.jpg" alt="Walnut Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Walnut Brownie</h2><br>
                         <pre class="price">₹<span>160.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Millionaire Brownie" data-price="290.00">
                         <img src="./images/Millionaire Brownie.jpg" alt="Millionaire Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Millionaire Brownie</h2><br>
                         <pre class="price">₹<span>290.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Cookie Brownie" data-price="320.00">
                         <img src="./images/Cookie Brownie.jpg" alt="Cookie Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Cookie Brownie</h2><br>
                         <pre class="price">₹<span>320.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Choco Chip Brownie" data-price="180.00">
                         <img src="./images/Choco Chip Brownie.jpg" alt="Choco Chip Brownie">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Choco Chip Brownie</h2><br>
                         <pre class="price">₹<span>180.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4"></div>
               </div>
           </div>
          </div>
          <div style="background-color: #f9f3e5ff; padding-bottom: 50px; text-align: justify;">
           <div class="container-fluid">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; font-size: 30px; font-weight: 500; text-align: center; padding-top: 35px; padding-bottom: 35px;">Desserts & Cupcakes</h2>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Butter Croissant" data-price="110.00">
                         <img src="./images/Butter Croissant.jpeg" alt="Butter Croissant">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Butter Croissant</h2><br>
                         <pre class="price">₹<span>110.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Blueberry Cupcake" data-price="60.00">
                         <img src="./images/Blueberry Cupcake.jpg" alt="Blueberry Cupcake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Blueberry Cupcake</h2><br>
                         <pre class="price">₹<span>60.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Choco Chip Muffin" data-price="120.00">
                         <img src="./images/Choco Chip Muffin.jpeg" alt="Choco Chip Muffin">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Choco Chip Muffin</h2><br>
                         <pre class="price">₹<span>120.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div><br><br><br>
               <div class="row">
                     <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Chocolate Cupcake" data-price="90.00">
                         <img src="./images/Chocolate Cupcake.jpg" alt="Chocolate Cupcake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Chocolate Cupcake</h2><br>
                         <pre class="price">₹<span>90.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Red Velvet Cupcake" data-price="80.00">
                         <img src="./images/Red Velvet Cupcake.jpg" alt="Red Velvet Cupcake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Red Velvet Cupcake</h2><br>
                         <pre class="price">₹<span>80.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-4" id="product-item" data-name="Strawberry Cupcake" data-price="50.00">
                         <img src="./images/Strawberry Cupcake.jpeg" alt="Strawberry Cupcake">
                         <h2 class="product-name" style="font-family: poppins; color: #c0863aff;">Strawberry Cupcake</h2><br>
                         <pre class="price">₹<span>50.00</span>    <button class="add-to-cart" style="padding:5px;">Add to Cart</button></pre> 
                    </div>
               </div>
           </div>
          </div>
     </div>
  <?php include 'footer.php'; ?>

</body>
</html>
  <script>
document.addEventListener('DOMContentLoaded', () => {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            const productItem = event.target.closest('#product-item');
            const productName = productItem.getAttribute('data-name');
            const productPrice = productItem.getAttribute('data-price');
            
            // In a real application, you would add logic to manage the cart state
            console.log(`Added to cart: ${productName} for $${productPrice}`);
            alert(`${productName} has been added to your cart!`);

            // Example of how to add to session storage (requires more complex handling for quantity/duplicates)
            let cart = JSON.parse(sessionStorage.getItem('shopping-cart')) || [];
            cart.push({ name: productName, price: productPrice, quantity: 1 });
            sessionStorage.setItem('shopping-cart', JSON.stringify(cart));
        });
    });
});
</script>