const fs = require('fs');
const path = require('path');

// Leer la variable de entorno que Render inyecta
const backendUrl = process.env.BACKEND_URL;

if (!backendUrl) {
    console.error('❌ ERROR: La variable BACKEND_URL no está definida en Render.');
    process.exit(1);
}

// Leer tu HTML
const htmlPath = path.join(__dirname, 'pago2.html');
let html = fs.readFileSync(htmlPath, 'utf8');

// Reemplazar el marcador por la URL real
html = html.replace(/%%BACKEND_URL%%/g, backendUrl);

// Guardar el HTML procesado (Render publicará esta versión)
fs.writeFileSync(htmlPath, html);
console.log('✅ BACKEND_URL inyectada correctamente:', backendUrl);