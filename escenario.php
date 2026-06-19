<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cyber Defense Simulator</title>

<style>
body{
margin:0;
font-family:Arial, sans-serif;
background:#020617;
color:white;
overflow-x:hidden;
}

header{
background:#111827;
padding:20px;
border-bottom:4px solid #ef4444;
}

.container{
max-width:1600px;
margin:auto;
padding:20px;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr 1fr;
gap:20px;
}

.card{
background:#1e293b;
padding:20px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,.5);
}

h1,h2,h3{
margin-top:0;
}

.server{
padding:15px;
margin:10px 0;
border-radius:8px;
background:#334155;
transition:.5s;
}

.online{
border-left:6px solid #22c55e;
}

.warning{
border-left:6px solid #facc15;
}

.danger{
border-left:6px solid #ef4444;
animation:blink .8s infinite;
}

@keyframes blink{
0%{opacity:1;}
50%{opacity:.5;}
100%{opacity:1;}
}

button{
padding:12px 16px;
margin:5px;
border:none;
border-radius:6px;
cursor:pointer;
font-weight:bold;
}

.primary{background:#2563eb;color:white;}
.success{background:#16a34a;color:white;}
.warningBtn{background:#eab308;color:black;}
.dangerBtn{background:#dc2626;color:white;}

.logs{
height:400px;
overflow:auto;
background:black;
padding:10px;
border-radius:8px;
font-family:monospace;
}

.good{color:#4ade80;}
.bad{color:#f87171;}
.warn{color:#facc15;}
.info{color:#38bdf8;}

.statusBox{
padding:15px;
margin:10px 0;
border-radius:8px;
background:#0f172a;
}

.progress{
height:25px;
background:#334155;
border-radius:10px;
overflow:hidden;
margin-top:10px;
}

.bar{
height:100%;
width:100%;
background:#22c55e;
transition:1s;
}

.attackAlert{
background:#7f1d1d;
padding:15px;
border-radius:8px;
margin-bottom:20px;
display:none;
font-size:18px;
font-weight:bold;
}
</style>
</head>
<body>

<header>
<h1>🛡️ Cyber Defense Simulator</h1>
<p>Simulación avanzada de ataque y defensa para infraestructura institucional.</p>
</header>

<div class="container">

<div id="attackAlert" class="attackAlert">
⚠️ ALERTA CRÍTICA: Ataque detectado contra la infraestructura institucional.
</div>

<div class="grid">

<div class="card">
<h2>🖥️ Infraestructura</h2>

<div id="web" class="server online">
🌐 Web Server — ONLINE
</div>

<div id="db" class="server online">
🗄️ Database Server — ONLINE
</div>

<div id="auth" class="server online">
🔐 Authentication Server — ONLINE
</div>

<div id="firewall" class="server online">
🔥 Firewall — ACTIVE
</div>

</div>

<div class="card">
<h2>⚔️ Simulación de Ataques</h2>

<button class="dangerBtn" onclick="ddosAttack()">DDoS Attack</button>
<button class="dangerBtn" onclick="ransomwareAttack()">Ransomware</button>
<button class="dangerBtn" onclick="phishingAttack()">Phishing</button>
<button class="dangerBtn" onclick="malwareAttack()">Malware</button>

<h3>🎯 Nivel de Riesgo</h3>
<div class="progress">
<div class="bar" id="riskBar"></div>
</div>

<h3 id="riskText">Riesgo Bajo</h3>

</div>

<div class="card">
<h2>🛡️ Centro de Defensa</h2>

<button class="primary" onclick="activateFirewall()">Fortalecer Firewall</button>
<button class="success" onclick="isolateServer()">Aislar Servidor</button>
<button class="warningBtn" onclick="backupRestore()">Restaurar Backup</button>
<button class="primary" onclick="deploySOC()">Activar SOC</button>
<button class="success" onclick="patchSystems()">Aplicar Parches</button>

<div class="statusBox">
<h3>📊 Estado Seguridad</h3>
<p id="securityStatus">Infraestructura estable.</p>
</div>

</div>

</div>

<div class="card" style="margin-top:20px;">
<h2>📜 Logs de Seguridad</h2>
<div class="logs" id="logs"></div>
</div>

</div>

<script>

let risk=10;

function log(message,type='info'){
const logs=document.getElementById('logs');
logs.innerHTML += `<div class="${type}">> ${message}</div>`;
logs.scrollTop=logs.scrollHeight;
}

function updateRisk(){
const bar=document.getElementById('riskBar');
const text=document.getElementById('riskText');

bar.style.width=risk+'%';

if(risk<30){
bar.style.background='#22c55e';
text.innerHTML='Riesgo Bajo';
}else if(risk<70){
bar.style.background='#facc15';
text.innerHTML='Riesgo Medio';
}else{
bar.style.background='#ef4444';
text.innerHTML='Riesgo Crítico';
}
}

function showAlert(){
document.getElementById('attackAlert').style.display='block';
}

function ddosAttack(){
showAlert();
risk += 30;
updateRisk();
log('ALERTA: Ataque DDoS detectado contra Web Server','bad');
document.getElementById('web').className='server danger';
document.getElementById('securityStatus').innerHTML='Infraestructura bajo ataque DDoS';
}

function ransomwareAttack(){
showAlert();
risk += 40;
updateRisk();
log('CRÍTICO: Intento de ransomware sobre Database Server','bad');
document.getElementById('db').className='server danger';
document.getElementById('securityStatus').innerHTML='Base de datos comprometida';
}

function phishingAttack(){
showAlert();
risk += 20;
updateRisk();
log('ALERTA: Campaña phishing detectada','warn');
document.getElementById('auth').className='server warning';
}

function malwareAttack(){
showAlert();
risk += 25;
updateRisk();
log('Malware detectado en Authentication Server','bad');
document.getElementById('auth').className='server danger';
}

function activateFirewall(){
risk -= 15;
if(risk<0) risk=0;
updateRisk();
log('Firewall fortalecido exitosamente','good');
document.getElementById('firewall').className='server online';
}

function isolateServer(){
risk -= 20;
if(risk<0) risk=0;
updateRisk();
log('Servidor comprometido aislado del clúster','good');
document.getElementById('db').className='server warning';
}

function backupRestore(){
risk -= 25;
if(risk<0) risk=0;
updateRisk();
log('Restauración desde backup ejecutada','good');
document.getElementById('db').className='server online';
}

function deploySOC(){
risk -= 10;
if(risk<0) risk=0;
updateRisk();
log('SOC institucional desplegado','good');
}

function patchSystems(){
risk -= 15;
if(risk<0) risk=0;
updateRisk();
log('Parches de seguridad aplicados','good');
document.getElementById('web').className='server online';
document.getElementById('auth').className='server online';
}

updateRisk();
log('Sistema de monitoreo inicializado','info');
log('Infraestructura institucional operativa','good');

</script>

</body>
</html>
