<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bitácora ficticia sobre los bocetos y las betas de PlugiT.">
    <title>flat-plugit · Del boceto a la puntada</title>
    <link rel="stylesheet" href="/bitacora.css">
    <script src="/bitacora.js" defer></script>
</head>
<body>
<header class="top">
    <div class="wrap nav">
        <a class="wordmark" href="#inicio"><span class="mark" aria-hidden="true">✳</span> flat-plugit</a>
        <nav aria-label="Principal"><a href="#bitacora">Bitácora</a><a href="#mesa">Mesa de pruebas</a></nav>
        <a class="original" href="https://plugit-eta.vercel.app/">PlugiT original ↗</a>
    </div>
</header>
<main id="inicio" class="wrap">
    <section class="hero" aria-labelledby="titulo">
        <div class="intro">
            <p class="mono kicker">BITÁCORA DE DISEÑO <span></span> HISTORIA FICTICIA</p>
            <h1 id="titulo">Del boceto<br>a la <em>puntada.</em></h1>
            <p class="lede">Una historia imaginada de cómo PlugiT pudo pasar del papel cuadriculado a un editor de trayectorias de bordado.</p>
            <a class="button" href="#bitacora">Explorar la bitácora <span aria-hidden="true">↓</span></a>
        </div>
        <figure class="blueprint">
            <figcaption><span>PLANO DE TRAYECTORIA</span><span>UNIDAD · MM</span></figcaption>
            <div class="drawing"><canvas id="hero-trace" role="img" aria-label="Trayectoria curva con puntos de anclaje sobre una cuadrícula"></canvas></div>
            <div class="figure-footer"><span><i></i> Trayectoria de prueba</span><span>X / Y</span></div>
        </figure>
    </section>

    <section id="bitacora" aria-labelledby="historia">
        <div class="section-head">
            <div><p class="mono kicker">BOCETOS Y BETAS</p><h2 id="historia">Cuatro etapas del diseño</h2></div>
            <p>En esta versión imaginada, cada iteración resolvió un problema distinto del trazado.</p>
        </div>
        <div class="chapters">
            <article>
                <p class="mono badge">Boceto 01</p>
                <h3>Primero, lápiz y papel</h3>
                <p>El primer boceto partió de un problema sencillo: repetir una puntada sin tener que medirla de nuevo. Sobre papel milimetrado se marcaba el origen y se anotaban las coordenadas X e Y al lado de cada punto.</p>
                <p class="decision">La cuadrícula se convirtió en la referencia para ubicar cada puntada.</p>
            </article>
            <article>
                <p class="mono badge">Boceto 02</p>
                <h3>La curva tiene su propio punto</h3>
                <p>Las rectas servían para probar medidas, pero con muchos segmentos una curva se volvía difícil de corregir. El segundo boceto dibujó tres marcas: el inicio, un punto de control y el final.</p>
                <p class="decision">El control daba forma a la curva y el punto final indicaba dónde terminaba.</p>
            </article>
            <article>
                <p class="mono badge">Beta 0.1</p>
                <h3>Del dibujo al plano editable</h3>
                <p>La primera beta imaginada permitía colocar puntos con el ratón y corregir sus milímetros en una tabla. En las pruebas, varios clics quedaban cerca de una línea de la cuadrícula sin coincidir con ella.</p>
                <p class="decision">Se añadió el ajuste a cuadrícula y la posibilidad de deshacer el último punto.</p>
            </article>
            <article>
                <p class="mono badge">Beta 0.2</p>
                <h3>Una prueba antes de exportar</h3>
                <p>El equipo imaginario preparó una muestra con rectas y curvas para revisar el recorrido antes de enviarlo al bordado. Así pudo discutir dónde arrancaba la puntada, en qué sentido avanzaba y cómo terminaba.</p>
                <p class="decision">La exportación ST y DST quedó junto a la lista de coordenadas para revisar el diseño antes de descargarlo.</p>
            </article>
        </div>
    </section>

    <section id="mesa" aria-labelledby="pruebas">
        <div class="section-head">
            <div><p class="mono kicker">DEMO INTERACTIVA</p><h2 id="pruebas">Mesa de pruebas</h2></div>
            <p>Compara tres versiones de una misma trayectoria.</p>
        </div>
        <div class="lab">
            <div class="controls" role="group" aria-label="Versión del trazado">
                <button type="button" data-stage="0" aria-pressed="true">Boceto en papel</button>
                <button type="button" data-stage="1" aria-pressed="false">Beta 0.1</button>
                <button type="button" data-stage="2" aria-pressed="false">Beta 0.2</button>
            </div>
            <div class="drawing lab-drawing"><canvas id="lab-trace" role="img" aria-label="Ejemplo de evolución de una trayectoria de puntada"></canvas></div>
            <p id="stage-note" aria-live="polite">Cuatro puntos y tres segmentos rectos para fijar el recorrido.</p>
        </div>
    </section>

    <section class="reference" aria-labelledby="referencia">
        <h2 id="referencia">Referencia visual</h2>
        <p>La interfaz de PlugiT reúne el plano, los tipos de trazado, las coordenadas y la exportación.</p>
        <details><summary>Ver la captura de PlugiT</summary><img src="/plugit-referencia.png" loading="lazy" width="1919" height="940" alt="Captura de PlugiT con el plano central, controles de trazado, tabla de coordenadas y opciones de exportación"></details>
    </section>
</main>
<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div class="footer-intro">
                <a class="wordmark" href="#inicio"><span class="mark" aria-hidden="true">✳</span> flat-plugit</a>
                <p>Una historia ficticia sobre cómo pudieron evolucionar los bocetos y las betas del diseñador de puntadas.</p>
            </div>
            <nav aria-labelledby="footer-explorar">
                <h2 id="footer-explorar">Explora la bitácora</h2>
                <ul>
                    <li><a href="#bitacora">Bocetos y betas</a></li>
                    <li><a href="#mesa">Mesa de pruebas</a></li>
                    <li><a href="#referencia">Captura de PlugiT</a></li>
                </ul>
            </nav>
            <div class="footer-project">
                <h2>PlugiT Studio</h2>
                <p>Editor de trayectorias de puntada con coordenadas en milímetros, trazos rectos y curvos y exportación en formatos ST y DST.</p>
                <a class="footer-cta" href="https://plugit-eta.vercel.app/">Abrir PlugiT <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="footer-bottom">
            <a href="#inicio">Volver al inicio <span aria-hidden="true">↑</span></a>
        </div>
    </div>
</footer>
</body>
</html>
