<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AutoManager</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background:#0f0f0f;
            color:white;
            min-height:100vh;
            overflow-x:hidden;
            overflow-y:auto;
        }

        header {
            padding: 25px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h2 {
            color: #e11d2e;
            font-size: 38px;
        }

        .logo p {
            color: #aaa;
            font-size: 15px;
        }

        .botones button {
            padding: 12px 22px;
            margin-left: 12px;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            font-size: 15px;
        }

        .login {
            background: transparent;
            color: white;
            border: 1px solid #666 !important;
        }

        .registro {
            background: #e11d2e;
            color: white;
        }

        .principal {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: calc(100vh - 170px);
            padding: 0 70px;
        }

        .texto {
            width: 50%;
        }

        .texto h1 {
            font-size: 90px;
            line-height: 0.95;
            margin-bottom: 25px;
        }

        .texto p {
            font-size: 22px;
            color: #c9c9c9;
            margin-bottom: 35px;
            max-width: 500px;
        }

        .acciones button {
            padding: 18px 30px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            cursor: pointer;
            margin-right: 15px;
            transition: .25s;
        }

        .agendar {
            background: #e11d2e;
            color: white;
        }

        .agendar:hover {
            background: #c41223;
        }

        .rastrear {
            background: transparent;
            border: 1px solid white !important;
            color: white;
        }

        .rastrear:hover {
            background: white;
            color: black;
        }

        .imagen {
            width: 45%;
        }

        .imagen img {
            width: 100%;
            border-radius: 20px;
        }

        footer {
            height: 60px;
            border-top: 1px solid #333;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            color: #aaa;
            font-size: 14px;
        }

        /* MODAL */

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .contenido-modal{
    width:700px;
    max-width:95%;
    max-height:85vh;
    background:white;
    color:black;
    border-radius:20px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
}

        .cabecera {
            background: black;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
        }

        .cerrar {
            cursor: pointer;
            font-size: 28px;
        }

        .cuerpo{
    padding:25px;
    overflow-y:auto;
    max-height:calc(85vh - 75px);
}

        .cuerpo input {
            width: 100%;
            padding: 13px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .mini-label {
            display: block;
            color: #555;
            font-size: 13px;
            font-weight: bold;
        }

        .mini-label input {
            margin-top: 6px;
        }

        .cuerpo button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #e11d2e;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        

        /* ================= RESPONSIVE ================= */

@media (max-width: 992px) {

    header {
        padding: 40px 50px;
    }

    .principal {
        flex-direction: column;
        justify-content: center;
        text-align: center;
        padding: 30px;
        gap: 30px;
    }

    .texto,
    .imagen {
        width: 100%;
    }

    .texto h1 {
        font-size: 60px;
    }

    .texto p {
        font-size: 20px;
        max-width: none;
    }

    .acciones {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }

    .imagen img {
        max-width: 550px;
    }

    footer {
        flex-direction: column;
        gap: 10px;
        height: auto;
        padding: 15px 0;
    }
}

@media (max-width: 600px) {

    header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
        padding: 20px;
    }

    .botones {
        display: flex;
        gap: 10px;
    }

    .botones button {
        margin: 0;
    }

    .texto h1 {
        font-size: 42px;
        line-height: 1.1;
    }

    .texto p {
        font-size: 17px;
    }

    .acciones button {
        width: 100%;
        margin: 0;
    }

    .imagen img {
        max-width: 100%;
    }

    .contenido-modal {
        width: 90%;
    }
}
@media (max-width: 992px){

    body{
        overflow-y:auto;
    }

    .principal{
        flex-direction:column;
        justify-content:center;
        text-align:center;
        height:auto;
        min-height:calc(100vh - 170px);
        padding:40px 30px;
        gap:40px;
    }

    .texto,
    .imagen{
        width:100%;
    }

    .texto h1{
        font-size:60px;
    }

    footer{
        position:static;
        padding:20px 0;
        flex-direction:column;
        gap:10px;
        height:auto;
    }
}

@media (max-width:600px){

    .texto h1{
        font-size:42px;
    }

    .acciones button{
        width:100%;
        margin-bottom:12px;
    }
}

.cuerpo select,
.cuerpo textarea{
    width:100%;
    padding:13px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
    font-family:inherit;
    resize:none;
}

.cuerpo h3{
    margin-bottom:12px;
}

.cuerpo hr{
    border:none;
    border-top:1px solid #ddd;
}
/* ================= RASTREO ================= */

.tracking-modal{
    width:680px;
}

.tracking-description{
    color:#666;
    margin-bottom:18px;
}

.tracking-search{
    display:flex;
    margin-bottom:20px;
}

.tracking-search input{
    margin:0;
    border-radius:0;
    height:48px;
}

.tracking-search button{
    width:130px;
    border-radius:0;
    background:#111;
}

.tracking-header{
    border-top:1px solid #ddd;
    padding-top:18px;
    margin-top:10px;
    margin-bottom:25px;
}

.tracking-folio{
    display:inline-block;
    background:#111;
    color:white;
    padding:5px 8px;
    font-weight:bold;
    font-size:14px;
    margin-right:8px;
}

.tracking-vehicle{
    color:#666;
}

.timeline{
    position:relative;
    margin-left:12px;
}

.timeline-item{
    position:relative;
    display:flex;
    gap:18px;
    min-height:90px;
}

.timeline-item:not(:last-child)::before{
    content:"";
    position:absolute;
    left:14px;
    top:30px;
    width:2px;
    height:calc(100% - 5px);
    background:#e5e5e5;
}

.timeline-icon{
    width:30px;
    height:30px;
    border-radius:50%;
    border:2px solid #ddd;
    background:white;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    z-index:2;
    font-weight:bold;
}

.timeline-item.completed .timeline-icon{
    background:#111;
    color:white;
    border-color:#111;
}

.timeline-item.current .timeline-icon{
    background:#e11d2e;
    color:white;
    border-color:#e11d2e;
}

.timeline-item.current h4{
    color:#e11d2e;
}

.timeline-item.pending{
    color:#aaa;
}

.timeline-content h4{
    margin:3px 0 5px;
}

.timeline-content p{
    margin:0;
    color:#777;
    font-size:14px;
}

.tracking-error{
    background:#fee2e2;
    color:#991b1b;
    padding:14px;
    border-radius:8px;
    margin-top:15px;
}


    </style>
</head>

<body>

<header>

    <div class="logo">
        <h2>AutoManager</h2>
        <p>Taller Mecánico</p>
    </div>

    <div class="botones">

        <a href="/login">
            <button class="login">Iniciar sesión</button>
        </a>

        <a href="/register">
            <button class="registro">Registrarse</button>
        </a>

    </div>

</header>

<section class="principal">

    <div class="texto">

        <h1>Tu vehículo en las mejores manos.</h1>

        <p>
            Agenda tu cita en minutos y consulta el estado de tu vehículo con tu folio.
        </p>

        <div class="acciones">

            <button class="agendar" onclick="abrir('agendarModal')">
                Agendar Cita
            </button>

            <button class="rastrear" onclick="abrir('rastrearModal')">
                Rastrear Vehículo
            </button>

        </div>

    </div>

    <div class="imagen">

        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=80">

    </div>

</section>

<footer>

    <span>Contacto: 662-123-4567</span>

    <span>Ubicación: Blvd. Solidaridad #2450, Hermosillo, Sonora</span>

</footer>

<!-- MODAL AGENDAR -->

<div class="modal" id="agendarModal">

    <div class="contenido-modal" style="width:700px; max-width:95%;">

        <div class="cabecera">

            <h2>Agendar Cita</h2>

            <span class="cerrar" onclick="cerrar('agendarModal')">×</span>

        </div>

        <form id="publicAppointmentForm">

            <div class="cuerpo">

                <h3>Datos del cliente</h3>

                <input name="name" placeholder="Nombre completo" required>

                <input name="phone" placeholder="Teléfono" required>


                <hr style="margin:20px 0;">

                <h3>Datos del vehículo</h3>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

    <select name="year" id="vehicleYear" required>
        <option value="">Selecciona el año</option>
    </select>

    <select name="brand" id="vehicleBrand" required disabled>
        <option value="">Primero selecciona el año</option>
    </select>

    <select name="model" id="vehicleModel" required disabled>
        <option value="">Primero selecciona la marca</option>
    </select>

    <select name="engine" id="vehicleEngine" required disabled>
        <option value="">Primero selecciona el modelo</option>
    </select>

</div>

                <input name="color" placeholder="Color" required>

                <input name="plates" placeholder="Placas">

                <input name="mileage" type="number" placeholder="Kilometraje" required>

                <hr style="margin:20px 0;">

                <h3>Datos de la cita</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

                    <label class="mini-label">Fecha
                        <input
    type="date"
    name="appointment_date"
    id="publicAppointmentDate"
    min="{{ now()->addDay()->format('Y-m-d') }}"
    required
>
                    <label class="mini-label">Hora
    <select name="appointment_time" required>
        <option value="">Selecciona una hora</option>

        @php
            $inicio = \Carbon\Carbon::createFromFormat(
                'H:i',
                substr($appointmentSettings->opening_time, 0, 5)
            );

            $cierre = \Carbon\Carbon::createFromFormat(
                'H:i',
                substr($appointmentSettings->closing_time, 0, 5)
            );

            $duracion = (int) $appointmentSettings->slot_duration;
            $descanso = $appointmentSettings->break_start
                ? substr($appointmentSettings->break_start, 0, 5)
                : null;

            $horarios = [];

            while ($inicio->copy()->addMinutes($duracion)->lte($cierre)) {
                $hora = $inicio->format('H:i');
                $fin = $inicio->copy()->addMinutes($duracion)->format('H:i');

                $enDescanso = $descanso &&
                    $hora < $descanso &&
                    $fin > $descanso;

                if (!$enDescanso) {
                    $horarios[] = $hora;
                }

                $inicio->addMinutes($duracion);
            }
        @endphp

        @foreach($horarios as $hora)
            <option value="{{ $hora }}">
                {{ $hora }}
            </option>
        @endforeach
    </select>
</label>

                </div>

                <select name="service_type" required style="margin-top:12px;">

                    <option value="">Tipo de servicio</option>

                    <option>Mantenimiento preventivo</option>

                    <option>Cambio de aceite</option>

                    <option>Diagnóstico</option>

                    <option>Frenos</option>

                    <option>Suspensión</option>

                    <option>Motor</option>

                    <option>Eléctrico</option>

                    <option>Otro</option>

                </select>

                <textarea
                    name="description"
                    placeholder="Describe brevemente el problema..."
                    rows="3"
                    style="width:100%;margin-top:12px;padding:13px;border-radius:8px;"></textarea>

                <button type="submit" style="margin-top:20px;">

                    Solicitar cita

                </button>

            </div>

        </form>

    </div>

</div>
<!-- MODAL RASTREAR -->

<div class="modal" id="rastrearModal">

    <div class="contenido-modal tracking-modal">

        <div class="cabecera">
            <h2>Rastrear mi vehículo</h2>
            <span class="cerrar" onclick="cerrar('rastrearModal')">×</span>
        </div>

        <div class="cuerpo">

            <p class="tracking-description">
                Ingresa tu número de folio para consultar el estado de tu vehículo.
            </p>

            <form id="trackingForm" class="tracking-search">

                <input
                    type="text"
                    id="trackingFolio"
                    name="folio"
                    placeholder="Ej. AM-2026-000002"
                    required
                >

                <button type="submit">
                    Rastrear
                </button>

            </form>

            <div id="trackingResult"></div>

        </div>

    </div>

</div>

<script>

function abrir(id){
    document.getElementById(id).style.display = 'flex';
}

function cerrar(id){

    if (id === 'accountModal') {
        const form = document.getElementById('createAccountForm');

        // Solo permitir cerrar cuando el registro terminó correctamente.
        if (form.dataset.completed !== 'true') {
            return;
        }
    }

    document.getElementById(id).style.display = 'none';
}

document.addEventListener('click', function(e) {

    const accountModal = document.getElementById('accountModal');

    if (
        accountModal &&
        accountModal.style.display === 'flex' &&
        e.target === accountModal
    ) {
        e.stopPropagation();
    }

});

document.addEventListener('keydown', function(e) {

    const accountModal = document.getElementById('accountModal');

    if (
        accountModal &&
        accountModal.style.display === 'flex' &&
        e.key === 'Escape'
    ) {
        e.preventDefault();
        e.stopImmediatePropagation();
    }

}, true);

window.onclick=function(e){

    document.querySelectorAll('.modal').forEach(modal=>{

        if(e.target===modal)
            modal.style.display='none';

    });

}

// ================= CATÁLOGO DE VEHÍCULOS =================

document.addEventListener('DOMContentLoaded', async function () {

    const yearSelect = document.getElementById('vehicleYear');
    const brandSelect = document.getElementById('vehicleBrand');
    const modelSelect = document.getElementById('vehicleModel');
    const engineSelect = document.getElementById('vehicleEngine');

    function llenarSelect(select, items, placeholder) {

        select.innerHTML = `<option value="">${placeholder}</option>`;

        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item;
            option.textContent = item;
            select.appendChild(option);
        });

    }

    // Cargar años disponibles
    try {

        const response = await fetch('/catalog/anios');

        if (!response.ok) {
            throw new Error('No se pudieron cargar los años');
        }

        const years = await response.json();

        llenarSelect(yearSelect, years, 'Selecciona el año');

    } catch (error) {

        console.error('Error al cargar años:', error);
        alert('No se pudo cargar el catálogo de vehículos.');

    }

    // Seleccionar año
    yearSelect.addEventListener('change', async function () {

        llenarSelect(brandSelect, [], 'Cargando marcas...');
        llenarSelect(modelSelect, [], 'Primero selecciona la marca');
        llenarSelect(engineSelect, [], 'Primero selecciona el modelo');

        brandSelect.disabled = true;
        modelSelect.disabled = true;
        engineSelect.disabled = true;

        if (!this.value) {
            llenarSelect(brandSelect, [], 'Primero selecciona el año');
            return;
        }

        try {

            const response = await fetch(
                `/catalog/marcas/${encodeURIComponent(this.value)}`
            );

            if (!response.ok) throw new Error('Error al cargar marcas');

            const brands = await response.json();

            llenarSelect(brandSelect, brands, 'Selecciona la marca');
            brandSelect.disabled = false;

        } catch (error) {

            console.error(error);
            llenarSelect(brandSelect, [], 'Error al cargar marcas');

        }

    });

    // Seleccionar marca
    brandSelect.addEventListener('change', async function () {

        llenarSelect(modelSelect, [], 'Cargando modelos...');
        llenarSelect(engineSelect, [], 'Primero selecciona el modelo');

        modelSelect.disabled = true;
        engineSelect.disabled = true;

        if (!this.value) {
            llenarSelect(modelSelect, [], 'Primero selecciona la marca');
            return;
        }

        try {

            const response = await fetch(
                `/catalog/modelos/${encodeURIComponent(yearSelect.value)}/${encodeURIComponent(this.value)}`
            );

            if (!response.ok) throw new Error('Error al cargar modelos');

            const models = await response.json();

            llenarSelect(modelSelect, models, 'Selecciona el modelo');
            modelSelect.disabled = false;

        } catch (error) {

            console.error(error);
            llenarSelect(modelSelect, [], 'Error al cargar modelos');

        }

    });

    // Seleccionar modelo
    modelSelect.addEventListener('change', async function () {

        llenarSelect(engineSelect, [], 'Cargando motores...');
        engineSelect.disabled = true;

        if (!this.value) {
            llenarSelect(engineSelect, [], 'Primero selecciona el modelo');
            return;
        }

        try {

            const response = await fetch(
                `/catalog/motores/${encodeURIComponent(yearSelect.value)}/${encodeURIComponent(brandSelect.value)}/${encodeURIComponent(this.value)}`
            );

            if (!response.ok) throw new Error('Error al cargar motores');

            const engines = await response.json();

            llenarSelect(engineSelect, engines, 'Selecciona el motor');
            engineSelect.disabled = false;

        } catch (error) {

            console.error(error);
            llenarSelect(engineSelect, [], 'Error al cargar motores');

        }

    });

});

// ================= ENVIAR CITA PÚBLICA =================

document.getElementById('publicAppointmentForm').addEventListener('submit', async function(e){

    e.preventDefault();

    const form = this;
    const data = new FormData(form);

    try{

        const response = await fetch('/agendar-cita',{

            method:'POST',

            headers:{
                'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,
                'Accept':'application/json'
            },

            body:data

        });

        const result = await response.json();

        if (!response.ok) {
    console.error(result);

    const mensaje = result.errors
        ? Object.values(result.errors).flat().join('\n')
        : result.message || 'Error al crear la cita.';

    alert(mensaje);
    return;
}

        cerrar('agendarModal');

document.getElementById('successName').textContent = result.name;
document.getElementById('successDate').textContent = result.date;
document.getElementById('successTime').textContent = result.time;
document.getElementById('successFolio').textContent = result.folio;

// Guardar el folio temporalmente para completar la cuenta después.
const accountForm = document.getElementById('createAccountForm');


accountForm.dataset.appointmentId = result.appointment_id;
accountForm.dataset.accountToken = result.account_token;
accountForm.dataset.folio = result.folio;

abrir('successModal');

form.reset();

    }catch(error){

        console.error(error);
        alert('Error al conectar con el servidor.');

    }

});

document.addEventListener('DOMContentLoaded', function () {
document.getElementById('createAccountForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = this;
    const errorBox = document.getElementById('accountError');

    errorBox.style.display = 'none';
    errorBox.textContent = '';

    const data = new FormData(form);
    data.append('appointment_id', form.dataset.appointmentId || '');
    data.append('account_token', form.dataset.accountToken || '');

    try {
        const response = await fetch('/completar-cuenta-cita', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: data
        });

        const result = await response.json();

        if (!response.ok) {
            const messages = result.errors
                ? Object.values(result.errors).flat().join(' ')
                : result.message || 'No se pudo crear la cuenta.';

            errorBox.textContent = messages;
            errorBox.style.display = 'block';
            return;
        }

        if (result.success) {
    form.dataset.completed = 'true';
    cerrar('accountModal');

    window.location.href = result.redirect || '/cliente';
}
    } catch (error) {
        console.error(error);
        errorBox.textContent = 'Error de conexión. Intenta nuevamente.';
        errorBox.style.display = 'block';
    }
});
});

// ================= RASTREAR VEHÍCULO =================

document.getElementById('trackingForm').addEventListener('submit', async function(e){

    e.preventDefault();

    const folio = document.getElementById('trackingFolio').value.trim();
    const result = document.getElementById('trackingResult');

    result.innerHTML = '<p>Buscando vehículo...</p>';

    try{

        const response = await fetch('{{ route("tracking.search") }}', {

            method:'POST',

            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,
                'Accept':'application/json'
            },

            body:JSON.stringify({
                folio:folio
            })

        });

        const data = await response.json();

        if(!response.ok){

            result.innerHTML = `
                <div class="tracking-error">
                    No se encontró ningún vehículo con ese folio.
                </div>
            `;

            return;
        }

        const steps = [
            {
                key: 'pendiente',
                title: 'Recepción',
                description: 'Vehículo recibido en taller'
            },
            {
                key: 'diagnostico',
                title: 'Diagnóstico',
                description: 'Revisión inicial del vehículo'
            },
            {
                key: 'en_proceso',
                title: 'En proceso',
                description: 'Servicio y reparación en proceso'
            },
            {
                key: 'control_calidad',
                title: 'Control de calidad',
                description: 'Pruebas y revisión final'
            },
            {
                key: 'listo',
                title: 'Listo para entrega',
                description: 'Vehículo disponible para recoger'
            },
            {
                key: 'entregado',
                title: 'Entregado',
                description: 'Vehículo entregado al cliente'
            }
        ];

        let currentStatus = (data.status || 'pendiente')
    .toLowerCase()
    .trim()
    .replaceAll(' ', '_');

// Detectar si está esperando autorización.
const esperandoAutorizacion = currentStatus === 'esperando_aprobacion';

// Mostrar la etapa Diagnóstico mientras espera autorización.
if (esperandoAutorizacion) {
    currentStatus = 'diagnostico';
}

let currentIndex = steps.findIndex(step => step.key === currentStatus);

        if(currentIndex === -1){
            currentIndex = 0;
        }

        let timelineHTML = '';

        steps.forEach((step, index) => {

            let state = 'pending';
            let icon = '';

            if(index < currentIndex){
                state = 'completed';
                icon = '✓';
            }

            if(index === currentIndex){
                state = 'current';
                icon = '•';
            }

            timelineHTML += `
                <div class="timeline-item ${state}">

                    <div class="timeline-icon">
                        ${icon}
                    </div>

                    <div class="timeline-content">

                        <h4>${step.title}</h4>

                        <p>${step.description}</p>
                        ${
    step.key === 'diagnostico' && esperandoAutorizacion
    ? '<p><strong>En espera de autorización</strong></p>'
    : ''
}

                        ${
                            index === currentIndex && data.notes
                            ? `<p><strong>${data.notes}</strong></p>`
                            : ''
                        }

                    </div>

                </div>
            `;
        });

        const plates = data.vehicle.plates
            ? ` · Placas ${data.vehicle.plates}`
            : '';

        result.innerHTML = `

            <div class="tracking-header">

                <span class="tracking-folio">
                    ${data.folio}
                </span>

                <span class="tracking-vehicle">
                    ${data.vehicle.brand}
                    ${data.vehicle.model}
                    ${data.vehicle.year}
                    ${plates}
                </span>

            </div>

            <div class="timeline">

                ${timelineHTML}

            </div>
        `;

    }catch(error){

        console.error(error);

        result.innerHTML = `
            <div class="tracking-error">
                Error al conectar con el servidor.
            </div>
        `;

    }

});

</script>
<div class="modal" id="successModal">

    <div class="contenido-modal" style="width:420px;">

        <div class="cabecera">

            <h2>Cita registrada</h2>

            

        </div>

        <div class="cuerpo" style="text-align:center;">

            <div style="font-size:55px;color:#22c55e;">✓</div>

            <h3 style="margin:15px 0;">¡Tu cita fue creada con éxito!</h3>

            <p><strong>Cliente:</strong> <span id="successName"></span></p>

            <p><strong>Fecha:</strong> <span id="successDate"></span></p>

            <p><strong>Hora:</strong> <span id="successTime"></span></p>

            <div style="background:#f3f4f6;padding:18px;border-radius:12px;margin:20px 0;">

                <p>Tu folio es</p>

                <h2 id="successFolio" style="color:#e11d2e;"></h2>

            </div>

            <button onclick="cerrar('successModal'); abrir('accountModal')">
                Entendido
            </button>

        </div>

    </div>

</div>


<!-- MODAL CREAR CUENTA -->
<div class="modal" id="accountModal">
    <div class="contenido-modal" style="width:450px; max-width:95%;">

        <div class="cabecera">
            <h2>Completa tu cuenta</h2>
        </div>

        <div class="cuerpo">
            <p style="margin-bottom:18px; color:#555;">
                Tu cita ya está registrada. Completa tus datos
                para acceder a tu panel de cliente.
            </p>

            <form id="createAccountForm">

                <label for="accountEmail">Correo electrónico</label>
                <input
                    id="accountEmail"
                    name="email"
                    type="email"
                    placeholder="tucorreo@ejemplo.com"
                    autocomplete="email"
                    required
                >

                <label for="accountPassword">Crear contraseña</label>
                <input
                    id="accountPassword"
                    name="password"
                    type="password"
                    placeholder="Mínimo 8 caracteres"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <label for="accountPasswordConfirmation">
                    Confirmar contraseña
                </label>
                <input
                    id="accountPasswordConfirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Repite tu contraseña"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <div id="accountError"
                    style="display:none; color:#b91c1c; margin-bottom:15px;">
                </div>

                <button type="submit">
                    Crear mi cuenta
                </button>

            </form>
        </div>
    </div>
</div>


@include('partials.campos-obligatorios')
</body>

</html>