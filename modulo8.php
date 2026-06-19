
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modulo 8 - Containerización</title>

<style>
body{
margin:0;
font-family:Arial, sans-serif;
background:#0f172a;
color:white;
}

header{
padding:20px;
background:#111827;
border-bottom:3px solid #2563eb;
}

.container{
padding:20px;
max-width:1400px;
margin:auto;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.card{
background:#1e293b;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.4);
}

h1,h2,h3{
margin-top:0;
}

button{
padding:10px 15px;
background:#2563eb;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
margin:5px;
}

.server{
padding:10px;
margin:10px 0;
background:#334155;
border-radius:6px;
}

.log{
height:250px;
overflow:auto;
background:black;
padding:10px;
font-family:monospace;
border-radius:5px;
}

.success{color:#4ade80;}
.error{color:#f87171;}
.warning{color:#facc15;}

.progress{
height:20px;
background:#334155;
border-radius:10px;
overflow:hidden;
}

.bar{
height:100%;
width:10%;
background:#22c55e;
transition:.5s;
}
</style>
</head>
<body>

<header>
<h1>🐳 Simulador Profesional - Containerización</h1>
<p>Administra despliegues, registros, ciclo de vida y contenedores.</p>
</header>

<div class="container">

<div class="grid">

<div class="card">
<h2>📦 Registro de Imágenes</h2>

<button onclick="pushImage()">Push Imagen</button>
<button onclick="pullImage()">Pull Imagen</button>
<button onclick="scanImage()">Escanear Vulnerabilidades</button>

<h3>Imágenes disponibles:</h3>
<ul id="images">
<li>frontend:v1</li>
<li>api-auth:v2</li>
</ul>
</div>

<div class="card">
<h2>🚀 Ciclo de Vida del Contenedor</h2>

<button onclick="buildContainer()">Build</button>
<button onclick="deployContainer()">Deploy</button>
<button onclick="updateContainer()">Update</button>
<button onclick="removeContainer()">Remove</button>

<div class="progress">
<div class="bar" id="bar"></div>
</div>

</div>

<div class="card">
<h2>🖥️ Comparación VM vs Contenedor</h2>

<div class="server">
<h3>Virtual Machine</h3>
<p>RAM: 8GB</p>
<p>CPU: 4 Core</p>
<p>Tiempo inicio: 2 Min</p>
</div>

<div class="server">
<h3>Container</h3>
<p>RAM: 512MB</p>
<p>CPU: 1 Core</p>
<p>Tiempo inicio: 5 Seg</p>
</div>

</div>

<div class="card">
<h2>📊 Logs del Sistema</h2>
<div class="log" id="logs"></div>
</div>

</div>

</div>

<script>
let progress=10;

function log(message,type='success'){
const logs=document.getElementById('logs');
logs.innerHTML += `<div class="${type}">> ${message}</div>`;
logs.scrollTop=logs.scrollHeight;
}

function updateBar(){
document.getElementById('bar').style.width=progress+'%';
}

function buildContainer(){
progress=25;
updateBar();
log('Container build completado');
}

function deployContainer(){
progress=50;
updateBar();
log('Despliegue realizado en Kubernetes');
}

function updateContainer(){
progress=80;
updateBar();
log('Rolling update ejecutado');
}

function removeContainer(){
progress=10;
updateBar();
log('Contenedor eliminado','warning');
}

function pushImage(){
log('Imagen enviada al Registry');
}

function pullImage(){
log('Imagen descargada desde Docker Registry');
}

function scanImage(){
log('Vulnerabilidades detectadas: 0','success');
}
</script>

</body>
</html>
<hr>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modulo 9 - Orquestación</title>

<style>
body{
margin:0;
font-family:Arial;
background:#020617;
color:white;
}

header{
background:#111827;
padding:20px;
border-bottom:3px solid #0ea5e9;
}

.container{
padding:20px;
max-width:1400px;
margin:auto;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr 1fr;
gap:20px;
}

.card{
background:#1e293b;
padding:20px;
border-radius:10px;
}

.node{
padding:15px;
background:#334155;
margin:10px 0;
border-radius:8px;
}

button{
padding:10px 15px;
background:#0284c7;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
margin:5px;
}

.logs{
height:300px;
overflow:auto;
background:black;
padding:10px;
font-family:monospace;
border-radius:5px;
}

.good{color:#4ade80;}
.bad{color:#f87171;}
.warn{color:#facc15;}
</style>
</head>
<body>

<header>
<h1>☸️ Simulador Profesional Kubernetes</h1>
<p>Scheduling, placement, self-healing y auto-scaling.</p>
</header>

<div class="container">

<div class="grid">

<div class="card">
<h2>🖥️ Nodos del Cluster</h2>

<div class="node" id="n1">
Node-1 | CPU 70%
</div>

<div class="node" id="n2">
Node-2 | CPU 30%
</div>

<div class="node" id="n3">
Node-3 | CPU 20%
</div>

<button onclick="schedulePod()">Scheduling</button>
<button onclick="placementPolicy()">Placement</button>
</div>

<div class="card">
<h2>⚡ Auto Scaling</h2>

<p>Usuarios concurrentes:</p>
<h1 id="users">200</h1>

<button onclick="increaseTraffic()">Aumentar tráfico</button>
<button onclick="reduceTraffic()">Reducir tráfico</button>

<h3 id="pods">Pods Activos: 2</h3>

</div>

<div class="card">
<h2>🩺 Self-Healing</h2>

<button onclick="failPod()">Simular Falla</button>
<button onclick="recoverPod()">Recuperar Pod</button>

<div class="logs" id="logs"></div>

</div>

</div>

</div>

<script>
let users=200;
let pods=2;

function log(message,type='good'){
const logs=document.getElementById('logs');
logs.innerHTML += `<div class="${type}">> ${message}</div>`;
logs.scrollTop=logs.scrollHeight;
}

function schedulePod(){
log('Scheduler: Pod desplegado en Node-3 por menor consumo CPU');
}

function placementPolicy(){
log('Placement Policy: Base de datos asignada a nodo seguro','warn');
}

function increaseTraffic(){
users += 500;
pods += 2;
update();
log('Auto-Scaling activado: nuevos pods desplegados');
}

function reduceTraffic(){
users -= 200;
if(users<100) users=100;
if(pods>2) pods -=1;
update();
log('Escalamiento reducido automáticamente');
}

function update(){
document.getElementById('users').innerHTML=users;
document.getElementById('pods').innerHTML='Pods Activos: '+pods;
}

function failPod(){
log('ERROR: Pod authentication-service caído','bad');
}

function recoverPod(){
log('Self-Healing: Nuevo pod creado automáticamente','good');
}
</script>

</body>
</html>
<hr>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modulo 10 - IaC</title>

<style>
body{
margin:0;
font-family:Arial;
background:#111827;
color:white;
}

header{
padding:20px;
background:#0f172a;
border-bottom:3px solid #22c55e;
}

.container{
padding:20px;
max-width:1400px;
margin:auto;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.card{
background:#1e293b;
padding:20px;
border-radius:10px;
}

textarea{
width:100%;
height:250px;
background:black;
color:#4ade80;
padding:10px;
font-family:monospace;
border:none;
border-radius:5px;
}

button{
padding:10px 15px;
background:#16a34a;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
margin:5px;
}

.logs{
height:250px;
overflow:auto;
background:black;
padding:10px;
font-family:monospace;
border-radius:5px;
}

.ok{color:#4ade80;}
.error{color:#f87171;}
</style>
</head>
<body>

<header>
<h1>⚙️ Simulador Profesional Infrastructure as Code</h1>
<p>Declarativo, Imperativo y Versionamiento.</p>
</header>

<div class="container">

<div class="grid">

<div class="card">
<h2>📄 Configuración Declarativa</h2>

<textarea id="iac">
resource "server" "web" {
  cpu = 2
  ram = "4GB"
  replicas = 3
}
</textarea>

<button onclick="deployIaC()">Deploy IaC</button>
<button onclick="validateIaC()">Validar Configuración</button>
<button onclick="rollbackIaC()">Rollback</button>

</div>

<div class="card">
<h2>📚 Control de Versiones</h2>

<button onclick="commitVersion()">Commit</button>
<button onclick="newVersion()">Nueva Versión</button>
<button onclick="restoreVersion()">Restaurar</button>

<div class="logs" id="logs"></div>

</div>

<div class="card">
<h2>🧠 Comparación</h2>

<h3>Declarativo</h3>
<p>Define estado final deseado.</p>

<h3>Imperativo</h3>
<p>Define pasos manuales detallados.</p>

</div>

<div class="card">
<h2>📊 Estado Infraestructura</h2>

<p>Servidores: <span id="servers">3</span></p>
<p>Balanceadores: <span id="balancers">1</span></p>
<p>Estado: <span id="status">Activo</span></p>

</div>

</div>

</div>

<script>
function log(message,type='ok'){
const logs=document.getElementById('logs');
logs.innerHTML += `<div class="${type}">> ${message}</div>`;
logs.scrollTop=logs.scrollHeight;
}

function deployIaC(){
log('Infraestructura desplegada automáticamente');
}

function validateIaC(){
log('Validación completada: configuración válida');
}

function rollbackIaC(){
log('Rollback ejecutado a versión estable','error');
}

function commitVersion(){
log('Commit realizado en Git Repository');
}

function newVersion(){
log('Nueva versión IaC generada');
}

function restoreVersion(){
log('Versión restaurada exitosamente');
}
</script>

</body>
</html>
