<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing page</title>
</head>
<body>
    <!-- Header -->
    <header>
        <h1>Bet-el Creativa</h1>
        <p>Transformamos tus eventos en momentos inolvidables</p>
    </header>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#galeria">Galería</a></li>
            <li><a href="#testimonios">Testimonios</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main>
        <!-- Sección de bienvenida -->
        <section id="inicio">
            <h2>Bienvenidos a Bet-el Creativa</h2>
            <p>Somos especialistas en decoración de eventos. Creamos ambientes mágicos para tus celebraciones especiales.</p>
        </section>

        <!-- Carrusel de imágenes (básico) -->
        <section id="galeria">
            <h2>Nuestras Decoraciones</h2>
            <div>
                <img src="" alt="Decoración para bodas" width="800" height="400">
                <p>Decoración elegante para bodas</p>
            </div>
            <div>
                <img src="" alt="Decoración para cumpleaños" width="800" height="400">
                <p>Fiestas de cumpleaños temáticas</p>
            </div>
            <div>
                <img src="" alt="Decoración para baby shower" width="800" height="400">
                <p>Baby showers con diseños únicos</p>
            </div>
        </section>

        <!-- Servicios -->
        <section id="servicios">
            <h2>Nuestros Servicios</h2>
            <article>
                <h3>Bodas</h3>
                <p>Decoración elegante y romántica para el día más especial de tu vida.</p>
            </article>
            <article>
                <h3>Cumpleaños</h3>
                <p>Temáticas creativas para todas las edades, desde niños hasta adultos.</p>
            </article>
            <article>
                <h3>Baby Showers</h3>
                <p>Ambientes tiernos y divertidos para celebrar la llegada del bebé.</p>
            </article>
            <article>
                <h3>Eventos Corporativos</h3>
                <p>Decoración profesional para reuniones, lanzamientos y celebraciones empresariales.</p>
            </article>
        </section>

        <!-- Formulario de contacto -->
        <section id="contacto">
            <h2>Solicita tu Presupuesto</h2>
            <form>
                <fieldset>
                    <legend>Información de contacto</legend>
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                    
                    <label for="email">Correo electrónico:</label>
                    <input type="email" id="email" name="email" required>
                    
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono">
                </fieldset>
                
                <fieldset>
                    <legend>Detalles del evento</legend>
                    <label for="evento">Tipo de evento:</label>
                    <select id="evento" name="evento">
                        <option value="boda">Boda</option>
                        <option value="cumpleanos">Cumpleaños</option>
                        <option value="baby-shower">Baby Shower</option>
                        <option value="corporativo">Evento Corporativo</option>
                        <option value="otro">Otro</option>
                    </select>
                    
                    <label for="fecha">Fecha del evento:</label>
                    <input type="date" id="fecha" name="fecha">
                    
                    <label for="personas">Número de invitados:</label>
                    <input type="number" id="personas" name="personas" min="1">
                    
                    <label for="mensaje">Detalles adicionales:</label>
                    <textarea id="mensaje" name="mensaje" rows="4" cols="50"></textarea>
                </fieldset>
                
                <button type="submit">Solicitar Presupuesto</button>
            </form>
        </section>
    </main>

    <!-- Sidebar -->
    <aside>
        <h3>Testimonios de Clientes</h3>
        <blockquote>
            <p>"La decoración de mi boda fue exactamente como soñé. El equipo de Betel Creativa captó perfectamente nuestra visión y creó un ambiente mágico."</p>
            <cite>- Laura M.</cite>
        </blockquote>
        
        <blockquote>
            <p>"Contraté sus servicios para el cumpleaños de mi hija y quedé encantada. Los detalles fueron perfectos y la atención al cliente excepcional."</p>
            <cite>- Carmen R.</cite>
        </blockquote>
        
        <blockquote>
            <p>"Para nuestro evento corporativo, necesitábamos algo profesional pero con un toque festivo. Superaron nuestras expectativas completamente."</p>
            <cite>- Roberto S.</cite>
        </blockquote>
        
        <section>
            <h3>Oferta Especial</h3>
            <p>Reserva con 2 meses de anticipación y obtén un 15% de descuento en la decoración completa.</p>
            <p>Válido hasta que la vinotinto entre al mundial.</p>
        </section>
    </aside>

    <!-- Footer -->
    <footer>
        <div>
            <h3>Contacto</h3>
            <address>
                <p> Teléfono: +58 416-89-50</p>
                <p> Email: info@betelcrea.com</p>
                <p> Dirección: Calle el Vivero, 123, Valencia</p>
                <p> Horario: Lun-Sab: 9:00am-5:00pm</p>
            </address>
        </div>
        
        <div>
            <h3>Síguenos</h3>
            <ul>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Pinterest</a></li>
            </ul>
        </div>
        
        <div>
            <p>&copy; 2030 bet-el Creativa - Decoraciones para Eventos. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>