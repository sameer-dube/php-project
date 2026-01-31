<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>RentMyRide | 3D Animated</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/2d3e5e0d6a.js" crossorigin="anonymous"></script>

  <!-- three.js CDN -->
  <script src="https://unpkg.com/three@0.159.0/build/three.min.js"></script>

  <style>
    :root{
      --accent:#00d084;
      --gold:#f9c842;
      --bg:#0f1720;
      --panel:#ffffff;
      --muted:#9aa4af;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%}
    body{
      font-family:"Poppins",sans-serif;
      background:var(--bg);
      color:#0f1720;
      overflow-x:hidden;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* ---------- WEBGL CANVAS ---------- */
    #bg-canvas{
      position:fixed;
      inset:0;
      width:100%;
      height:100%;
      z-index:0;
      display:block;
      background:linear-gradient(180deg,#071021 0%, #0c1a26 60%, #071021 100%);
    }

    /* ---------- PAGE LAYOUT ---------- */
    .page {
      position:relative;
      z-index:10;
      min-height:100vh;
      display:flex;
      flex-direction:column;
      align-items:center;
      color:#fff;
      pointer-events:auto;
    }

    header{
      width:100%;
      padding:18px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      position:sticky;
      top:0;
      z-index:20;
      background:linear-gradient(180deg, rgba(10,12,16,0.6), rgba(10,12,16,0.25));
      backdrop-filter: blur(6px) saturate(1.05);
    }
    .logo{font-weight:700;font-size:1.25rem;color:#fff}
    .nav-links{display:flex;gap:18px;align-items:center}
    .nav-links a{color:#fff;text-decoration:none;font-weight:600;opacity:.95}
    .menu-toggle{display:none}

    /* hero overlay */
    .hero {
      width:100%;
      max-width:1200px;
      margin:60px auto 40px;
      display:flex;
      gap:28px;
      align-items:center;
      padding:28px;
      border-radius:16px;
      background:linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
      box-shadow:0 8px 40px rgba(2,6,23,0.6);
      color:#fff;
    }

    .hero-left{
      flex:1;
      padding:6px 6px;
    }
    .hero h1{
      font-size:2.35rem;
      line-height:1.05;
      margin-bottom:12px;
      letter-spacing: -0.5px;
    }
    .hero p{color:rgba(255,255,255,0.8);margin-bottom:18px;font-size:1.05rem}

    .hero .btn{
      display:inline-block;
      background:var(--gold);
      color:#170f0fff;
      padding:10px 20px;
      border-radius:999px;
      font-weight:700;
      margin-right:10px;
      box-shadow:0 6px 18px rgba(249,200,66,0.14);
      transition:transform .18s ease;
    }
    .hero .btn:hover{transform:translateY(-4px)}

    /* right panel: floating cards */
    .hero-right{
      width:420px;
      display:grid;
      grid-template-columns:1fr;
      gap:16px;
    }

    .card {
      perspective:1100px;
      transform-style:preserve-3d;
    }

    .card .inner {
      background:linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
      padding:14px;
      border-radius:12px;
      display:flex;
      gap:12px;
      align-items:center;
      transition:transform .18s cubic-bezier(.15,.8,.25,1), box-shadow .18s;
      will-change:transform;
      box-shadow:0 6px 18px rgba(2,6,23,0.5);
      transform-origin:center;
    }
    .vehicle-thumb{
      width:92px;height:64px;border-radius:8px;flex-shrink:0;
      display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f1720,#12212b);
      color:var(--gold);font-weight:700;font-size:.9rem;box-shadow:inset 0 -8px 30px rgba(0,0,0,0.35);
    }
    .card h4{margin-bottom:6px;color:#fff;font-size:1rem}
    .card p{margin:0;color:rgba(255,255,255,0.75);font-size:.92rem}

    /* vehicles section grid */
    .vehicles {
      width:100%;
      max-width:1200px;
      margin:34px auto;
      padding:28px;
      border-radius:12px;
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      box-shadow:0 10px 40px rgba(0,0,0,0.45);
    }
    .vehicle-cards{
      display:grid;
      gap:18px;
      grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    }

    .vehicle-card{
      background:linear-gradient(180deg,#ffffff05,#ffffff02);
      padding:14px;border-radius:12px;overflow:hidden;
      transform-style:preserve-3d;
      transition:transform .18s, box-shadow .18s;
      box-shadow: 0 6px 18px rgba(1,6,10,0.4);
      cursor:pointer;
    }
    .vehicle-card:hover{box-shadow:0 14px 36px rgba(0,0,0,0.55)}
    .vehicle-card .img{
      height:140px;border-radius:10px;background:linear-gradient(180deg,#0b1220,#111827);
      display:flex;align-items:center;justify-content:center;margin-bottom:12px;color:var(--gold);
      font-weight:700;font-size:1.1rem;
    }
    .vehicle-card h4{color:#fff;margin-bottom:6px}
    .vehicle-card p{color:var(--muted);margin-bottom:10px}

    footer{
      width:100%;
      padding:18px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      color:rgba(255,255,255,0.6);
      margin-top:48px;
    }

    /* Responsive */
    @media (max-width:980px){
      .hero{flex-direction:column;align-items:stretch;padding:22px}
      .hero-right{width:100%}
      header{padding:12px 18px}
    }
    @media (max-width:640px){
      .hero h1{font-size:1.6rem}
      .menu-toggle{display:block}
      .nav-links{display:none}
      .vehicle-card .img{height:110px}
    }

    /* Respect reduced motion */
    @media (prefers-reduced-motion: reduce) {
      #bg-canvas, .inner, .vehicle-card { transition: none !important; animation: none !important; }
    }
  </style>
</head>
<body>
  <canvas id="bg-canvas" aria-hidden="true"></canvas>

  <div class="page" role="document">
    <?php
      if(isset($_GET['loged'])){
        $msg = ($_GET['loged']=="yes") ? "Logged in successfully!" : "Login failed!";
        $js = json_encode($msg);
        echo "<script>if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches) alert($js);</script>";
      }
    ?>

    <header>
      <div class="logo">RentMyRide</div>
      <nav class="nav-links" role="navigation" aria-label="Main navigation">
        <a href="#hero">Home</a>
        <a href="#vehicles">Vehicles</a>
        <a href="#services">Services</a>
        <a href="booking.php">Book Now</a>
        <?php if (isset($_SESSION['user'])): ?>
          <a href="my_booking.php">My Bookings</a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
        <?php endif; ?>
      </nav>
    </header>

    <main style="width:100%;">
      <section class="hero" id="hero" aria-labelledby="hero-heading">
        <div class="hero-left">
          <h1 id="hero-heading">Rent the Ride — Elevated.</h1>
          <p>Immersive 3D experience, hand-picked vehicles, and easy booking. Move your mouse to explore the scene.</p>
          <a class="btn" href="#vehicles">Explore Vehicles</a>
          <a class="btn" href="booking.php" style="background:transparent;border:1px solid rgba(255,255,255,0.08);color:#fff">Book Now</a>
        </div>

        <div class="hero-right" aria-hidden="false">
          <div class="card" data-tilt>
            <div class="inner">
              <div class="vehicle-thumb">COOPER</div>
              <div>
                <h4>Mini Cooper</h4>
                <p>₹1500/day · Smooth city ride</p>
              </div>
            </div>
          </div>

          <div class="card" data-tilt>
            <div class="inner">
              <div class="vehicle-thumb">FZ5</div>
              <div>
                <h4>Yamaha FZ5</h4>
                <p>₹700/day · Agile & fun</p>
              </div>
            </div>
          </div>

          <div class="card" data-tilt>
            <div class="inner">
              <div class="vehicle-thumb">BOLERO</div>
              <div>
                <h4>Mahindra Bolero</h4>
                <p>₹1000/day · Robust & spacious</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="vehicles" class="vehicles" aria-labelledby="vehicles-heading">
        <h2 id="vehicles-heading" style="color:#fff;margin-bottom:14px">Available Vehicles</h2>

        <div class="vehicle-cards" id="vehicleCards">
          <div class="vehicle-card" data-tilt>
            <div class="img">Mini Cooper</div>
            <h4>Mini Cooper</h4>
            <p>₹1500/day</p>
            <a class="btn" href="booking.php">Book Now</a>
          </div>

          <div class="vehicle-card" data-tilt>
            <div class="img">Yamaha FZ5</div>
            <h4>Yamaha FZ5</h4>
            <p>₹700/day</p>
            <a class="btn" href="booking.php">Book Now</a>
          </div>

          <div class="vehicle-card" data-tilt>
            <div class="img">Bolero</div>
            <h4>Mahindra Bolero</h4>
            <p>₹1000/day</p>
            <a class="btn" href="booking.php">Book Now</a>
          </div>

          <div class="vehicle-card" data-tilt>
            <div class="img">Royal Enfield</div>
            <h4>Royal Enfield</h4>
            <p>₹2000/day</p>
            <a class="btn" href="booking.php">Book Now</a>
          </div>
        </div>
      </section>

      <footer>
        <div>&copy; 2025 RentMyRide</div>
        <div style="opacity:.85">
          <a href="#" style="color:rgba(255,255,255,0.7);margin-right:10px"><i class="fab fa-facebook-f"></i></a>
          <a href="#" style="color:rgba(255,255,255,0.7);margin-right:10px"><i class="fab fa-instagram"></i></a>
          <a href="#" style="color:rgba(255,255,255,0.7)"><i class="fab fa-twitter"></i></a>
        </div>
      </footer>
    </main>
  </div>

  <!-- ---------- SCRIPTS: THREE.JS SCENE + TILT EFFECT ---------- -->
  <script>
  // Respect reduced motion preference: disable complex animations if user requests reduced motion
  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // THREE.JS: Basic floating vehicle scene
  (function(){
    if (reducedMotion) return; // skip heavy animation for users who prefer reduced motion

    const canvas = document.getElementById('bg-canvas');
    const renderer = new THREE.WebGLRenderer({canvas, antialias:true, alpha:true});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(window.innerWidth, window.innerHeight);

    const scene = new THREE.Scene();

    // Camera
    const camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 2000);
    camera.position.set(0, 6, 28);

    // Lights
    const hemi = new THREE.HemisphereLight(0xffffff, 0x222233, 0.55);
    scene.add(hemi);
    const dir = new THREE.DirectionalLight(0xffffff, 0.9);
    dir.position.set(5, 10, 7);
    scene.add(dir);

    // subtle fog for depth
    scene.fog = new THREE.FogExp2(0x071021, 0.012);

    // Group to hold vehicle-like objects
    const group = new THREE.Group();
    scene.add(group);

    // Materials
    const metallicMat = new THREE.MeshStandardMaterial({ color:0x00d084, metalness:0.6, roughness:0.35 });
    const accentMat = new THREE.MeshStandardMaterial({ color:0xf9c842, metalness:0.3, roughness:0.3 });
    const darkMat = new THREE.MeshStandardMaterial({ color:0x0b1220, metalness:0.4, roughness:0.5 });

    // Function to create stylized "vehicle" (body + roof + wheels)
    function createVehicle(scale=1, colorMat=metallicMat){
      const veh = new THREE.Group();

      // body
      const bodyGeo = new THREE.BoxGeometry(4*scale, 1.1*scale, 2.1*scale);
      const body = new THREE.Mesh(bodyGeo, colorMat);
      body.position.y = 0.6*scale;
      body.castShadow = true;
      veh.add(body);

      // roof
      const roofGeo = new THREE.BoxGeometry(2.2*scale, 0.65*scale, 1.8*scale);
      const roof = new THREE.Mesh(roofGeo, darkMat);
      roof.position.set(-0.2*scale, 1.2*scale, 0);
      roof.castShadow = true;
      veh.add(roof);

      // wheels (simple cylinders)
      const wheelGeo = new THREE.CylinderGeometry(0.36*scale,0.36*scale,0.4*scale,16);
      const wheelMat = new THREE.MeshStandardMaterial({color:0x111111, metalness:0.2, roughness:0.6});
      const positions = [
        [1.5*scale, 0.25*scale, 0.9*scale],
        [-1.5*scale, 0.25*scale, 0.9*scale],
        [1.5*scale, 0.25*scale, -0.9*scale],
        [-1.5*scale, 0.25*scale, -0.9*scale],
      ];
      positions.forEach(p=>{
        const wheel = new THREE.Mesh(wheelGeo, wheelMat);
        wheel.rotation.z = Math.PI/2;
        wheel.position.set(p[0], p[1], p[2]);
        veh.add(wheel);
      });

      return veh;
    }

    // create several vehicles with different sizes & positions
    const vehicles = [];
    for(let i=0;i<8;i++){
      const s = 0.9 + Math.random()*1.1;
      const mat = (i % 3 === 0) ? accentMat : metallicMat;
      const veh = createVehicle(s, mat);
      veh.position.x = (Math.random()-0.5) * 28;
      veh.position.y = (Math.random()-0.2) * 6;
      veh.position.z = (Math.random()-0.5) * 14;
      veh.rotation.y = Math.random()*Math.PI*2;
      veh.userData = { speed: 0.2 + Math.random()*0.8, baseY: veh.position.y, phase: Math.random()*Math.PI*2 };
      group.add(veh);
      vehicles.push(veh);
    }

    // subtle ambient particle field (points)
    const pointsGeo = new THREE.BufferGeometry();
    const count = 600;
    const positions = new Float32Array(count * 3);
    for(let i=0;i<count;i++){
      positions[i*3+0] = (Math.random()-0.5) * 120;
      positions[i*3+1] = (Math.random()-0.5) * 40;
      positions[i*3+2] = (Math.random()-0.5) * 120;
    }
    pointsGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const pointsMat = new THREE.PointsMaterial({ color:0xffffff, size:0.9, opacity:0.09, transparent:true });
    const points = new THREE.Points(pointsGeo, pointsMat);
    scene.add(points);

    // mouse-based parallax
    const mouse = { x:0, y:0 };
    window.addEventListener('mousemove', (e)=>{
      mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
      mouse.y = (e.clientY / window.innerHeight) * 2 - 1;
    }, {passive:true});

    // handle resize
    function onResize(){
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    }
    window.addEventListener('resize', onResize, { passive:true });

    // animation loop
    const clock = new THREE.Clock();
    function animate(){
      const t = clock.getElapsedTime();

      // group gentle rotation following mouse for parallax
      group.rotation.y += (mouse.x * 0.25 - group.rotation.y) * 0.02;
      group.rotation.x += (-mouse.y * 0.1 - group.rotation.x) * 0.02;

      // vehicles bobbing and slight forward motion
      vehicles.forEach((v, idx)=>{
        v.position.y = v.userData.baseY + Math.sin(t * v.userData.speed + v.userData.phase) * 0.7;
        v.rotation.z = Math.sin(t * 0.5 + idx) * 0.03;
        v.position.x += Math.sin(t * 0.1 + idx) * 0.002;
      });

      // camera subtle orbit
      camera.position.x += (mouse.x * 10 - camera.position.x) * 0.02;
      camera.position.y += (mouse.y * 6 + 5 - camera.position.y) * 0.02;
      camera.lookAt(0, 1.5, 0);

      renderer.render(scene, camera);
      requestAnimationFrame(animate);
    }

    requestAnimationFrame(animate);

  })();

  // ---------- 3D TILT EFFECT FOR CARDS ----------
  (function(){
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const tiltEls = document.querySelectorAll('[data-tilt]');
    tiltEls.forEach(el => {
      const inner = el.querySelector('.inner') || el;
      const rect = () => el.getBoundingClientRect();
      let pointerDown = false;

      function onMove(e){
        const r = rect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        const px = (clientX - (r.left + r.width/2)) / (r.width/2);
        const py = (clientY - (r.top + r.height/2)) / (r.height/2);

        const rotateX = (py * 8);
        const rotateY = (px * -10);
        const translateZ = Math.min(18, Math.hypot(px,py) * 22);

        inner.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(${translateZ}px)`;
        inner.style.boxShadow = `${-px*12}px ${-py*10}px 30px rgba(0,0,0,0.45)`;
      }

      function onEnter(){ inner.style.transition = 'transform .08s ease'; }
      function onLeave(){ inner.style.transition = 'transform .5s cubic-bezier(.2,.8,.2,1)'; inner.style.transform = ''; inner.style.boxShadow = ''; }

      el.addEventListener('mousemove', onMove);
      el.addEventListener('touchmove', onMove, {passive:true});
      el.addEventListener('mouseenter', onEnter);
      el.addEventListener('mouseleave', onLeave);
      el.addEventListener('touchstart', onEnter, {passive:true});
      el.addEventListener('touchend', onLeave);
    });
  })();
  </script>
</body>
</html>
