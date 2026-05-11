<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"content="width=device-width, initial-scale=1.0">
        <title>NavbarSimple</title>
        <style>
            /* Reset */
            *{
                margjin: 0;
                padding: 0;
                box-sizing:border-box;
            }

            .card {
  width: 200px;
  border: 1px solid #ccc;
  box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
  text-align: center;
  padding: 10px;

  display: flex;
  flex-direction: column;
}

            body {

                font-family:Arial, sans-serif;
                background-color: #FF69B4;
                
            }
            /*navbar*/

            nav{
                background-color: #FFC0CB;
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:10px 20px;

            }


            .logo{
                color:PINK;
                font-size: 20px;
                font-weight: bold;
                text-decoration:none;

            }

            .nav-links a {
              color: white;
              text-decoration: none;
              margin-left: 20px;
              font-size: 16px;
              transition: color 0.3s;

            }

           .btn {
  display: inline-block;
  padding: 8px 16px;
  background-color: #2d4aa8;
  color: white;
  border-radius: 6px;
  text-decoration: none;
  font-weight: bold;
  margin-top: auto;  
}

            
            .nav-links a:hover {
                #00bcd4;

            }

            .image-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 card ke samping */
  gap: 30px;
  justify-items: center;
  margin: 30px;
}

            .menu-container {
  display: flex;
  gap: 30px;        /* jarak antar card */
  justify-content: center; /* agar berada di tengah */
  flex-wrap: wrap;  /* supaya turun ke bawah kalau layar sempit */
}

            </style>
            </head>
            <body>

<nav>
  <a href="#" class="logo">
    <img src="img/logo1.png" width="120">
    </a>
    <div class="nav-links">
      <a href="#home">home</a>
      <a href="#about">about</a>
      <a href="services">services</a>
      <a href="contact">contact</a>
    </div>
    </nav>
        <div class="container">
            <div clsdd="row mt-3">
                <div class="col">
                    <h1>MENU RESTORAN </h1>
           
        </div>
        </div>
        </div class="row">
            <div class="col-md-4"></div>
        </div>
        </div>
        </nav>

        <div class="menu-container">
        <div class="image-grid">
        <div class='card' style='background: #FFC0CB; color: black; text-align:center;'>
        <img src="img/buburayam.jpeg" width="160">
        <h3>bubur receh</h3>
        <p> rasane wenak tenan</p>
        <h3>Rp 10.000</h3>
        <a href="#" class="btn">buy</a>
    </div>

    <div class='card' style='background: #FFC0CB; color: black; text-align:center;'>
        <img src="img/sate.jpeg" width="160">
        <h3>sate</h3>
        <p>gurih dari daging yang dipanggang</p>
        <h3>Rp 20.000</h3>
        <a href="#" class="btn">buy</a>
    </div>


    <div class='card' style='background: #FFC0CB; color: black; text-align:center;'>
        <img src="img/esJeruk1.jpg" width="155">
        <h3>esJeruk</h3>
        <p>asam segar dan manis alami khas buah jeruk</p>
        <h3>Rp 3.000</h3>
        <a href="#" class="btn">buy</a>
    </div>


    <!-- Baris 2 (otomatis turun ke bawah) -->
    <div class='card' style='background: #FFC0CB; color: black; text-align:center;'>
        <img src="img/esPeler.jpeg" width="190">
        <h3>es teler</h3>
        <p>segar dan manis</p>
        <h3>Rp 7000</h3>
        <a href="#" class="btn">buy</a>
    </div>

    <div class='card' style='background: #FFC0CB; color: black; text-align:center;'>
        <img src="img/esTeh1.jpg" width="140">
        <h3>es teh</h3>
        <p>menyegarkan</p>
        <h3>Rp 2.500</h3>
        <a href="#" class="btn">buy</a>
    </div>

    <div class='card' style='background: #3008be; color: black; text-align:center;'>
        <img src="img/nasiUduk1.jpg" width="180">
        <h3>nasi uduk</h3>
        <p>gurih khas</p>
        <h3>Rp 6000</h3>
        <a href="#" class="btn">buy</a>
    </div>

    <div class='card' style='background: #8226be; color: black; text-align:center;'>
        <img src="img/gorengan.jpeg" width="145">
        <h3>gorengan</h3>
        <p>Renyah dan gurih</p>
        <h3>Rp 1000</h3>
        <a href="#" class="btn">buy</a>
    </div>

    <div class='card' style='background: #4d0814; color: black; text-align:center;'>
        <img src="img/buburayam.jpg" width="150">
        <h3>bubur ayam</h3>
        <p>gurih kaya dengan aroma rempah</p>
        <h3>Rp 15.000</h3>
        <a href="#" class="btn">buy</a>
    </div>
        </div>


        </div>
        </body>
        </html>



































































