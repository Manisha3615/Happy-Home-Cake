<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
<title>Happy Home Cakes</title>
<link rel="icon" href="/happyhomecake/favicon.ico">
<style> 
body { font-family: 'Abril Fatface', serif;
margin: 0; 
padding: 20px; 
background: #ffffffff; 
} 
.container { display: 
     flex; flex-wrap: wrap; 
     gap: 40px; 
     justify-content: space-between; 
} 
form { flex: 1; min-width: 300px; 
     background: #fff; 
     padding: 20px; 
     border-radius: 8px; 
     box-shadow: 0 0 10px rgba(0,0,0,0.1);
 } 
.form-group { margin-bottom: 15px; }
label { display: block; 
     font-weight: bold; 
     margin-bottom: 5px; 
} 
input, select { width: 100%; 
     padding: 8px; 
     border: 1px solid #ccc; 
     border-radius: 4px; 
} 
.buttons { display: flex; 
     gap: 10px; 
} 
button { padding: 10px 20px; 
     border: none; 
     border-radius: 8px; 
     cursor: pointer; 
} 
.submit-btn { background-color: #4CAF50; 
     color: white;
     border-radius: 8px;
 } 
 .reset-btn { background-color: #f44336; 
     color: white; 
     border-radius: 8px;
} 
.info { flex: 1; 
     min-width: 300px; 
     background: #fff; 
     padding: 20px; 
     border-radius: 8px; 
     box-shadow: 0 0 10px rgba(0,0,0,0.1);  
     font-family: 'Abril Fatface', serif; 
} 
.info h2 { margin-top: 0; } 
#thankYou { 
     display: none; 
     text-align: center; 
     font-size: 1.5em; 
     font-weight: bold; 
     color: #155724; 
     background: #d4edda; 
     padding: 30px; 
     border-radius: 8px; 
     box-shadow: 0 0 10px rgba(0,0,0,0.1); 
     animation: fadeIn 0.6s ease-in-out; 
     } 
     @keyframes fadeIn { 
          from { opacity: 0; }
           to { opacity: 1; } 
     }

@media (max-width: 992px) {
  body {
    padding: 3px;
  }

  .container {
    gap: 8px;
    padding: 8px !important;
  }

  #mainContent.container {
    flex-direction: column;
  }

  form,
  .info {
    min-width: 100%;
  }

  .buttons {
    flex-direction: column;
  }

  .buttons button {
    width: 100%;
  }

  #thankYou {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
}

@media (max-width: 576px) {
  h2 {
    font-size: 30px;
  }

  label {
    font-size: 18px;
  }

  input,
  select {
    font-size: 19px;
    padding: 10px;
  }

  .form-group select {
    margin-bottom: 8px;
  }

  .info h2 {
    font-size: 30px;
  }

  .info p {
    font-size: 22px;
  }

  #thankYou {
    font-size: 1.2em;
    padding: 20px;
  }
}

</style>
</head>
<body>
        <?php include 'headers.php'; ?>
     <div class="container" style="background-color: #f9f3e5ff; margin-top: 20px; padding: 40px; border-radius: 10px;">
          <div id="mainContent" class="container">
               <form id="contactForm">
                    <h2 style="color: #c0863aff; font-family: 'Abril Fatface', serif; text-align: center; padding: 20px;">Contact Form</h2>
                    <div class="form-group">
                         <label for="fname"> First Name * </label>
                         <input type="text" id="fname" name="fname" required>
                    </div>
                    <div class="form-group">
                         <label for="lname"> Last Name * </label>
                         <input type="text" id="lname" name="lname" required>
                    </div>
                    <div class="form-group">
                         <label for="mobile"> Mobile * </label>
                         <input type="tel" id="mobile" name="mobile" required>
                    </div>
                    <div class="form-group">
                         <label for="email"> Email * </label>
                         <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                         <label>Requirement Date & Time</label>
                         <input type="date" id="req-date" name="req-date">
                         <select id="hour" name="hour">
                              <option value=" ">Hour</option>
                              <option>01</option>           <option>02</option>                <option>03</option>                <option>04</option>
                              <option>05</option>           <option>06</option>                <option>07</option>                <option>08</option>
                              <option>09</option>           <option>10</option>                <option>11</option>                <option>12</option>
                         </select>
                         <select id="minute" name="minute">
                              <option value=" ">Minute</option>
                              <option>00</option>           <option>01</option>                <option>02</option>                <option>03</option>
                              <option>04</option>           <option>05</option>                <option>06</option>                <option>07</option>
                              <option>08</option>           <option>09</option>                <option>10</option>                <option>11</option>
                              <option>12</option>           <option>13</option>                <option>14</option>                <option>15</option>
                              <option>16</option>           <option>17</option>                <option>18</option>                <option>19</option>
                              <option>20</option>           <option>21</option>                <option>22</option>                <option>23</option>
                              <option>24</option>           <option>25</option>                <option>26</option>                <option>27</option>
                              <option>28</option>           <option>29</option>                <option>30</option>                <option>31</option>
                              <option>32</option>           <option>33</option>                <option>34</option>                <option>35</option>
                              <option>36</option>           <option>37</option>                <option>38</option>                <option>39</option>
                              <option>40</option>           <option>41</option>                <option>42</option>                <option>43</option>
                              <option>44</option>           <option>45</option>                <option>46</option>                <option>47</option>
                              <option>48</option>           <option>49</option>                <option>50</option>                <option>51</option>
                              <option>52</option>           <option>53</option>                <option>54</option>                <option>55</option>
                              <option>56</option>           <option>57</option>                <option>58</option>                <option>59</option>
                         </select>
                         <select id="ampm" name="ampm">
                              <option value="am">AM</option>
                              <option value="pm">PM</option>
                         </select>
                    </div>
                    <div class="form-group">
                         <label for="city"> City * </label>
                         <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                         <label for="state"> State * </label>
                         <input type="text" id="state" name="state" required>
                    </div>
                    <div class="form-group">
                         <label for="zipcode"> Zip Code * </label>
                         <input type="text" id="zipcode" name="zipcode" required>
                    </div>
                    <div class="buttons">
                         <button type="submit" class="submit-btn">Submit</button>
                         <button type="reset" class="reset-btn">Reset</button>
                    </div>
               </form>
               <div class="info">
                    <h2 style="color: #c0863aff; padding: 20px; text-align: center;">Contact Information</h2>
                    <p><strong>Address:</strong> City Police, Jodhpur</p>
                    <p><strong>Phone:</strong> +91 12345-67890</p>
                    <p><strong>Email:</strong> happyhomecakes@gmail.com</p>
                    <h3>Working Hours</h3>
                    <p>Monday to Saturday: 9:00 AM - 8:00 PM</p>
                    <p>Sunday: Closed</p>
               </div>
          </div>
          <div id="thankYou" style=" margin-left: 300px; margin-right: 300px;">✅ Thank you! Your inquiry has been submitted.</div>
     </div>
     

     <script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("contactForm");
    const mainContent = document.getElementById("mainContent");
    const thankYou = document.getElementById("thankYou");

    function validateEmail(email) {
        return /^\S+@\S+\.\S+$/.test(email);
    }

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const fname = document.getElementById("fname").value.trim();
        const lname = document.getElementById("lname").value.trim();
        const mobile = document.getElementById("mobile").value.trim();
        const email = document.getElementById("email").value.trim();
        const city = document.getElementById("city").value.trim();
        const state = document.getElementById("state").value.trim();
        const zipcode = document.getElementById("zipcode").value.trim();

        if (!fname || !lname || !mobile || !email || !city || !state || !zipcode) {
            alert("Please fill in all required fields.");
            return;
        }

        if (mobile.length != 10 || isNaN(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            return;
        }

        if (!validateEmail(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        if (isNaN(zipcode) || zipcode.length != 6) {
            alert("Please enter a valid 6-digit zipcode.");
            return;
        }

        mainContent.style.display = "none";
        thankYou.style.display = "block";
    });
});
</script>


</body>
</html>
  <?php include 'footer.php'; ?>