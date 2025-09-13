<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Personnalisé</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
       
        footer {
            background-color:rgb(223, 219, 219);
            color: black;
            padding: 10px 5px;
            text-align: center;
        }
        .footer-element{
            display:flex;
        }

        .footer-top {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            padding-bottom: 10px;
            border-bottom: 2px solid #5A9BD5;
        }

        .footer-top div {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-top i {
            color: #5A9BD5;
            font-size: 14px; /* Taille réduite */
        }
        .footer-part{
            width: 35%; /* Largeur fixe */
    overflow: auto; /* Permet le défilement interne */
  
    #follow{
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-left:-200px;
    margin-bottom: 10px;
   }

        }
        .wrapper .button {
            display: inline-block;
            height: 40px;
            width: 40px;
            float: left;
            text-decoration: none;
            margin: 0 5px;
            overflow: hidden;
            background: #fff;
            border-radius: 20px;
            cursor: pointer;
            box-shadow: 0px 10px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .wrapper .button:hover {
            width: 200px;
            align-items: center; 
            display:flex;
        }

        .wrapper .button .icon {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 40px;
            width: 40px;
            color: #000;
            text-align: center;
            border-radius: 50%;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .wrapper .button:nth-child(1):hover .icon {
            background: #4267B2;
        }

        .wrapper .button:nth-child(2):hover .icon {
            background: #1DA1F2;
        }

        .wrapper .button:nth-child(3):hover .icon {
            background: #E1306C;
        }

        .wrapper .button:nth-child(4):hover .icon {
            background: #333;
        }

        .wrapper .button:nth-child(5):hover .icon {
            background: #ff0000;
        }

        .wrapper .button .icon i {
    font-size: 18px;
    line-height: 60px;
    transition: all 0.3s ease;
}

.wrapper .button:hover .icon i {
    color: #fff;
}

.wrapper .button span {
    font-size: 20px;
    font-weight: 500;
    line-height: 60px;
    margin-left: 20px;
    opacity: 0; 
    transition: all 0.3s ease;
}

.wrapper .button:hover span {
    opacity: 1;
}

.wrapper .button:nth-child(1) span {
    color: #4267B2;
}

.wrapper .button:nth-child(2) span {
    color: #1DA1F2;
}

.wrapper .button:nth-child(3) span {
    color: #E1306C;
}

.wrapper .button:nth-child(4) span {
    color: #333;
}

.wrapper .button:nth-child(5) span {
    color: #ff0000;
}


.copyright{
    padding-top:50px;
}
        @media (max-width: 768px) {
            .footer-top {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }




        .menu {
            width: 250px;
            
           padding-top:10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            cursor: pointer;
            
            font-size: 18px;
            border-bottom: 1px solid #ddd;
            transition: background 0.3s;
        }

        .menu-item:hover {
            background: #e0e0e0;
        }

        .menu-item span {
            margin-left: 10px;
        }

        .arrow {
            transition: transform 0.3s ease;
        }

        .submenu {
            list-style: none;
            padding-left: 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu a {
            display: block;
            padding: 4px 0;
            text-decoration: none;
            color: black;
            transition: color 0.3s;
        }

        .submenu a:hover {
            color: #5A9BD5;
            background:white;
            border-radius: 20px ;
           

        }        
    </style>
</head>
<body>

    <footer>
        <div class="footer-top">
            <div><i class="fas fa-map-marker-alt"></i> 3139 route du Houga, 40800 Aire sur l'Adour</div>
            <div><i class="fas fa-phone"></i> 05 58 71 99 30</div>
            <div><i class="fas fa-clock"></i> Lun - Ven: 9h - 18h</div>
            <div><i class="fas fa-envelope"></i> contact@sarrade-construction.com</div>
        </div>
       <div class="footer-element">
        <div class="footer-part">
            <p id="follow"><span><box-icon name='bell' type='solid' animation='tada' ></box-icon></span>
            Suivez-nous sur:</p>
            <div class="wrapper">
                <a href="#" class="button">
                    <div class="icon">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <span>Facebook</span>
                </a>
                <a href="#" class="button">
                    <div class="icon">
                        <i class="fab fa-twitter"></i>
                    </div>
                    <span>Twitter</span>
                </a>
                <a href="#" class="button">
                    <div class="icon">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <span>Instagram</span>
                </a>
                <a href="#" class="button">
                    <div class="icon">
                        <i class="fab fa-github"></i>
                    </div>
                    <span>Github</span>
                </a>
                <a href="#" class="button">
                    <div class="icon">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <span>YouTube</span>
                </a>
            </div>
            
            </div>
            




            <div class="menu">
                <p>
                <box-icon name='info-circle' animation='burst' ></box-icon>  
                Voir les détails</p>
    <div class="menu-item" onclick="toggleMenu('services', this)">
        <span class="arrow"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-bar-down" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M1 3.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13a.5.5 0 0 1-.5-.5M8 6a.5.5 0 0 1 .5.5v5.793l2.146-2.147a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 0 1 .708-.708L7.5 12.293V6.5A.5.5 0 0 1 8 6"/>
          </svg></span> <span>Services</span>
    </div>
    <ul id="services" class="submenu">
        <li><a href="#">Pharmacie</a></li>
        <li><a href="#">Médecine</a></li>
        <li><a href="#">Chirurgie</a></li>
    </ul>

    <div class="menu-item" onclick="toggleMenu('produits', this)">
         <span class="arrow"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-bar-down" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M1 3.5a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13a.5.5 0 0 1-.5-.5M8 6a.5.5 0 0 1 .5.5v5.793l2.146-2.147a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 0 1 .708-.708L7.5 12.293V6.5A.5.5 0 0 1 8 6"/>
          </svg></span> <span>Produits</span>
    </div>
    <ul id="produits" class="submenu">
        <li><a href="#">Aliments</a></li>
        <li><a href="#">Accessoires</a></li>
        <li><a href="#">Médicaments</a></li>
    </ul>
</div>







            <p class="copyright">&copy; 2025 Clinique Vétérinaire. Tous droits réservés.</p>
            </div>
    </footer>








    <script>
    function toggleMenu(id, element) {
        var submenu = document.getElementById(id);
        var arrow = element.querySelector('.arrow');

        if (submenu.style.maxHeight) {
            submenu.style.maxHeight = null;
            arrow.style.transform = "rotate(90deg)";
        } else {
            submenu.style.maxHeight = submenu.scrollHeight + "px";
            arrow.style.transform = "rotate(0deg)";
        }
    }
</script>
</body>
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>
