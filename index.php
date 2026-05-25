<!DOCTYPE html>
<html>
<head><title>reposteria comodiceelguicho </title>
 <link rel="stylesheet" href="/tienda_pro/assets/css/login.css">
</head>

<body>
<h1>Tienda comodiceelguicho</h1>
<a href="login.php">Login</a>
            <a href="registro.php">Registro</a>


<!-- SECCION I N I C I O -->
    <section id="inicio">
        <div class="contenido">
            <header>
                <div class="contenido-header">
                    <h1></h1>
                    <nav id="nav" class="">
                        <ul id="links">
                            <li><a href="#inicio" class="seleccionado" onclick="seleccionar(this)">INICIO</a></li>
                            <li><a href="#sobremi" onclick="seleccionar(this)">CONOCENOS</a></li>
                            <li><a href="#servicios" onclick="seleccionar(this)">PlANES</a></li>
                            <li><a href="#contacto" onclick="seleccionar(this)">CONTACTO</a></li>
                            <li><a href="login.html" onclick="seleccionar(this)">LOGIN</a></li>
                        </ul>
                    </nav>

                    <!-- Icono del menu responsive -->
                    <div id="icono-nav" onclick="responsiveMenu()">
                        <i class="fa-solid fa-bars"></i>
                    </div>


                    <div class="redes">
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram-square"></i></a>
                    </div>
                </div>
            </header>
                   <!--<div class=¨transalte">
                       <a href="#" id="idioma" class="idioma">
                     <img src=""  alt="icono bandera">
                     <img src="banderas/bottom.svg" alt="Icono bottom">
                       </a>
                       <ul id="idiomas" class="idiomas">
                        <li>
                            <a href="#">
                                <img src="banderas/latino.svg"  alt="icono bandera">
                                <span>Español</span>
                        </li>
                        <li>
                            <a href="#">
                                <img src="banderas/usa.svg"  alt="icono bandera">
                                <span>ingles</span>
                        </li>
                        </li>
                    </ul>-->

            <div class="presentacion">
                <p class="bienvenida">Bienvenidos a nuestro negocio</p>
                <h2>Somos <span>Power pastel six </span> </h2>
                <p class="descripcion"></p>
                <a href="#VerMas">Contactanos a nuestras redes sociales </a>
            </div>
        </div>
    </section>

    <!-- SECCION S O B R E M I -->
    <section id="sobremi">
        <div class="contenedor-foto">
            <img src="" alt="">
        </div>
        <div class="sobremi">
            <p class="titulo-seccion">Sobre juegos y su mejor postre </p>
            <h2>Hola, Somos tu mejor invercion <span>jovenes para que se distraigan en alguno de nuestros juegos de mesa </span> </h2>
            <h3>queremos que todos los jovenes pueden salir de las redes sociales.<em>Más que un dicho somos una comunidad que se apoya y se motiva día a día para despejar su mente un rato y mostrar cada habilidad 
                Únete a nuestro team y comienza tu transformación</em>.
            </h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3698.3879982486665!2d-100.74018869145577!3d22.034748679794408!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842ab1a38cd15c3b%3A0x11b211b9f9bf2de1!2sAquiles%20Serd%C3%A1n%2075%2C%20La%20Barranca%2C%2079543%20Villa%20de%20Zaragoza%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1752196475159!5m2!1ses-419!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p></p>
            <p></p>
        </div>
    </section>

    <!-- SECCION S E R V I C I O S -->
    <section id="servicios">
        <h3 class="titulo-seccion">Nuestros Pedidos</h3>
        <div class="fila">
            <div class="servicio">
                <span class="icono"> <i class="fa-solid fa-code"></i></span>
                <h4>Anualidad de:</h4>
                <h4>$3000</h4>
                <hr>
                <ul class="servicios-tag">
                    <li>Acceso ilimitado todo el año</li>
                    <li>Puedes venir en el horario que mejor te acomode y tengas disponible</li>
                    <li>Ambiente seguro y divercion y la mejor atención </li>
                    <li>Regalo especial una rebanada de pastel</li>
                    <li></li>
                </ul>
                
            </div>
            <div class="servicio">
                <span class="icono"> <i class="fa-solid fa-code"></i></span>
                <h4>Mensualidades de:</h4>
                <h4>$300</h4>
                <hr>
                <ul class="servicios-tag">
                    <li>Acceso ilimitado durante todo el mes</li>
                    <li>Puedes venir en el horario que mejor te acomode y tengas disponible</li>
                    <li>Ambiente para jovenes y divercion y la mejor atencion </li>
                    <li></li>
                </ul>
                
            </div>
            <div class="servicio">
                <span class="icono"><i class="fa-solid fa-file-code"></i></span>
                <h4>Visita Única</h4>
                <h4>$27</h4>
                <hr>
                <ul class="servicios-tag">
                    <li>Acceso por todos los dia completo</li>
                    <li>Puedes elegir el horario que prefieras 9/9 horas </li>
                    <li>Ideal para quienes vienen de paso o quieren probar el dicho</li>
                </ul>
                
            </div>
            
        </div>
    </section>


    <!-- SECCTION C O N T A C T O -->
    <section id="contacto">
        <h3 class="titulo-seccion">Contactanos ahora</h3>
        <div class="contenedor-form">
            <form action="">
                <div class="fila mitad">
                    <input type="text" placeholder="Nombre Completo *" class="input-mitad">
                    <input type="email" placeholder="Dirección de Email" class="input-mitad">
                </div>
                <div class="fila">
                    <input type="text" placeholder="Tema..." class="input-full">
                </div>
                <div class="fila">
                    <textarea name="" id="" cols="30" rows="10" placeholder="Tu Mensaje..." class="input-full"></textarea>
                </div>

                <input type="submit" value="Enviar Mensaje" class="btn-enviar">
            </form>
        </div>
    </section>

    <!-- SECCION FOOTER -->
    <footer>
        <p>Todos los derechos reservados al dicho - 2022</p>
        <div class="redes">
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram-square"></i></a>
            
        </div>

    </footer>

    <script src="script.js"></script>
</body>
</html>