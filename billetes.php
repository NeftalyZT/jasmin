<?php include 'includes/header.php'; ?>
<h1 class="text-center mb-5 text-warning">Reconocimiento de Billetes Falsos</h1>
<p class="lead text-center">¡Conviértete en un experto! Aprende a identificar billetes falsos mediante 3 ejercicios prácticos.</p>

<!-- Navegación entre ejercicios -->
<div class="d-flex justify-content-center mb-4">
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-warning ejercicio-btn active" data-ejercicio="1">Ejercicio 1</button>
        <button type="button" class="btn btn-outline-warning ejercicio-btn" data-ejercicio="2">Ejercicio 2</button>
        <button type="button" class="btn btn-outline-warning ejercicio-btn" data-ejercicio="3">Ejercicio 3</button>
    </div>
</div>

<!-- Ejercicio 1: Identificación de billete verdadero -->
<div id="ejercicio-1" class="ejercicio-container py-5 border rounded shadow-lg bg-light">
    <div class="container-fluid">
        <h3 class="mb-4 text-dark">Ejercicio 1: Identifica el billete verdadero</h3>
        <p class="text-center mb-4">Observa ambos billetes y selecciona cuál crees que es el auténtico.</p>
        
        <div class="row">
            <div class="col-md-6 text-center">
                <div class="card billete-opcion mb-3" data-opcion="1">
                    <div class="card-body">
                        <img src="img/billete_100.jpg" alt="Opción 1" class="img-fluid rounded shadow-sm billete-img">
                        <div class="mt-3">
                            <button class="btn btn-outline-primary seleccionar-billete" data-opcion="1">Seleccionar esta opción</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div class="card billete-opcion mb-3" data-opcion="2">
                    <div class="card-body">
                        <img src="img/billetefalso.jpg" alt="Opción 2" class="img-fluid rounded shadow-sm billete-img">
                        <div class="mt-3">
                            <button class="btn btn-outline-primary seleccionar-billete" data-opcion="2">Seleccionar esta opción</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div id="feedback-ejercicio1" class="alert alert-info text-center" style="display: none;"></div>
                <button class="btn btn-warning w-100" id="btn-siguiente-1" style="display: none;">Continuar al Ejercicio 2</button>
            </div>
        </div>
    </div>
</div>

<!-- Ejercicio 2: Memoria y Asociación -->
<div id="ejercicio-2" class="ejercicio-container py-5 border rounded shadow-lg bg-light" style="display: none;">
    <div class="container-fluid">
        <h3 class="mb-4 text-dark">Ejercicio 2: Memoria de Seguridad</h3>
        <p class="text-center mb-4">Memoriza las características de seguridad y relaciónalas correctamente.</p>
        
        <div class="row">
            <div class="col-md-8 mx-auto">
                <!-- Fase 1: Memorización -->
                <div id="fase-memoria" class="text-center">
                    <h4 class="text-primary mb-4">Fase de Memorización</h4>
                    <p>Estudia estas características por 30 segundos:</p>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    Características de Billete Verdadero
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush text-start">
                                        <li class="list-group-item">✅ Marca de agua nítida</li>
                                        <li class="list-group-item">✅ Hilo continuo con microtexto</li>
                                        <li class="list-group-item">✅ Tinta que cambia de color</li>
                                        <li class="list-group-item">✅ Registro perfecto</li>
                                        <li class="list-group-item">✅ Relief al tacto</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <div id="contador-memoria" class="h2 text-warning">30</div>
                        <button id="btn-iniciar-prueba" class="btn btn-success mt-3" style="display: none;">Comenzar Prueba</button>
                    </div>
                </div>
                
                <!-- Fase 2: Asociación -->
                <div id="fase-asociacion" class="mt-4" style="display: none;">
                    <h4 class="text-success mb-4">Fase de Asociación</h4>
                    <p>Arrastra cada característica a su categoría correcta:</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    Billete Verdadero
                                </div>
                                <div class="card-body" id="contenedor-verdadero">
                                    <!-- Características se soltarán aquí -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-danger text-white">
                                    Billete Falso
                                </div>
                                <div class="card-body" id="contenedor-falso">
                                    <!-- Características se soltarán aquí -->
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Características disponibles:</h5>
                        <div id="características-disponibles" class="d-flex flex-wrap gap-2 justify-content-center mt-3">
                            <!-- Características se generarán dinámicamente -->
                        </div>
                    </div>
                    
                    <div id="feedback-asociacion" class="alert mt-4" style="display: none;"></div>
                    <button class="btn btn-warning mt-3 w-100" id="btn-verificar-asociacion">Verificar Asociaciones</button>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <button class="btn btn-warning" id="btn-siguiente-2" style="display: none;">Continuar al Ejercicio 3</button>
            </div>
        </div>
    </div>
</div>

<!-- Ejercicio 3: Prueba final -->
<div id="ejercicio-3" class="ejercicio-container py-5 border rounded shadow-lg bg-light" style="display: none;">
    <div class="container-fluid">
        <h3 class="mb-4 text-dark">Ejercicio 3: Examen Final</h3>
        <p class="text-center mb-4">Responde correctamente a las preguntas sobre características de seguridad.</p>
        
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div id="preguntas-container">
                    <!-- Preguntas se cargarán dinámicamente -->
                </div>
                
                <div id="feedback-ejercicio3" class="alert mt-4" style="display: none;"></div>
                
                <div class="text-center mt-4">
                    <button class="btn btn-warning" id="btn-verificar-final" style="display: none;">Verificar respuestas</button>
                    <button class="btn btn-success" id="btn-reiniciar-juego" style="display: none;">Jugar de nuevo</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let ejercicioActual = 1;
    let timerMemoria;
    let tiempoRestante = 30;
    
    // Características para el ejercicio de asociación
    const caracteristicas = [
        { texto: "Marca de agua nítida y definida", correcta: "verdadero" },
        { texto: "Hilo de seguridad discontinuo", correcta: "falso" },
        { texto: "Tinta que cambia de color al moverla", correcta: "verdadero" },
        { texto: "Registro perfecto anverso/reverso", correcta: "verdadero" },
        { texto: "Colores apagados y sin brillo", correcta: "falso" },
        { texto: "Textura completamente lisa", correcta: "falso" },
        { texto: "Microtexto legible y claro", correcta: "verdadero" },
        { texto: "Figuras desalineadas", correcta: "falso" }
    ];

    // Preguntas para el ejercicio 3
    const preguntasEjercicio3 = [
        {
            pregunta: "¿Cuál de estas NO es una característica de seguridad en un billete verdadero?",
            opciones: [
                "Marca de agua visible a trasluz",
                "Hilo de seguridad con microtexto",
                "Tinta que cambia de color según el ángulo",
                "Papel que brilla bajo luz ultravioleta"
            ],
            respuestaCorrecta: 3
        },
        {
            pregunta: "El registro perfecto en un billete se refiere a:",
            opciones: [
                "La alineación perfecta de elementos impresos en anverso y reverso",
                "El número de serie único del billete",
                "La textura del papel especial",
                "La firma del presidente del banco central"
            ],
            respuestaCorrecta: 0
        },
        {
            pregunta: "¿Qué característica permite identificar un billete falso al tacto?",
            opciones: [
                "El relieve en ciertas áreas por impresión en calcografía",
                "El color vibrante de los números",
                "El tamaño exacto del billete",
                "La transparencia del papel"
            ],
            respuestaCorrecta: 0
        }
    ];
    
    // Navegación entre ejercicios
    document.querySelectorAll('.ejercicio-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const ejercicio = parseInt(this.getAttribute('data-ejercicio'));
            cambiarEjercicio(ejercicio);
        });
    });
    
    // Ejercicio 1: Selección de billete verdadero
    document.querySelectorAll('.seleccionar-billete').forEach(btn => {
        btn.addEventListener('click', function() {
            const opcionSeleccionada = parseInt(this.getAttribute('data-opcion'));
            const opcionCorrecta = 1; // Suponiendo que la opción 1 es la correcta
            
            // Quitar selección anterior
            document.querySelectorAll('.billete-opcion').forEach(opcion => {
                opcion.classList.remove('border-success', 'border-danger');
            });
            
            // Marcar selección
            const opcionElement = document.querySelector(`.billete-opcion[data-opcion="${opcionSeleccionada}"]`);
            
            if (opcionSeleccionada === opcionCorrecta) {
                opcionElement.classList.add('border-success');
                document.getElementById('feedback-ejercicio1').innerHTML = 
                    '<div class="alert alert-success">¡Correcto! Has identificado el billete verdadero.</div>';
                document.getElementById('btn-siguiente-1').style.display = 'block';
            } else {
                opcionElement.classList.add('border-danger');
                document.getElementById('feedback-ejercicio1').innerHTML = 
                    '<div class="alert alert-danger">Incorrecto. El billete de la izquierda es el verdadero. Observa las diferencias en la marca de agua y el hilo de seguridad.</div>';
                document.getElementById('btn-siguiente-1').style.display = 'block';
            }
            
            document.getElementById('feedback-ejercicio1').style.display = 'block';
        });
    });
    
    // Ejercicio 2: Memoria y Asociación
    function inicializarEjercicio2() {
        // Reiniciar variables
        clearInterval(timerMemoria);
        tiempoRestante = 30;
        document.getElementById('contador-memoria').textContent = tiempoRestante;
        document.getElementById('btn-iniciar-prueba').style.display = 'none';
        document.getElementById('fase-memoria').style.display = 'block';
        document.getElementById('fase-asociacion').style.display = 'none';
        document.getElementById('btn-siguiente-2').style.display = 'none';
        
        // Iniciar contador de memorización
        timerMemoria = setInterval(function() {
            tiempoRestante--;
            document.getElementById('contador-memoria').textContent = tiempoRestante;
            
            if (tiempoRestante <= 0) {
                clearInterval(timerMemoria);
                document.getElementById('btn-iniciar-prueba').style.display = 'block';
            }
        }, 1000);
    }
    
    // Iniciar prueba de asociación
    document.getElementById('btn-iniciar-prueba').addEventListener('click', function() {
        document.getElementById('fase-memoria').style.display = 'none';
        document.getElementById('fase-asociacion').style.display = 'block';
        
        // Mezclar características
        const caracteristicasMezcladas = [...caracteristicas].sort(() => Math.random() - 0.5);
        
        // Generar elementos arrastrables
        const contenedorDisponibles = document.getElementById('características-disponibles');
        contenedorDisponibles.innerHTML = '';
        
        caracteristicasMezcladas.forEach((caracteristica, index) => {
            const elemento = document.createElement('div');
            elemento.className = 'caracteristica-draggable badge bg-light text-dark p-3';
            elemento.textContent = caracteristica.texto;
            elemento.draggable = true;
            elemento.setAttribute('data-indice', index);
            elemento.setAttribute('data-correcta', caracteristica.correcta);
            
            elemento.addEventListener('dragstart', function(e) {
                e.dataTransfer.setData('text/plain', index);
            });
            
            contenedorDisponibles.appendChild(elemento);
        });
        
        // Configurar contenedores destino
        const contenedorVerdadero = document.getElementById('contenedor-verdadero');
        const contenedorFalso = document.getElementById('contenedor-falso');
        
        [contenedorVerdadero, contenedorFalso].forEach(contenedor => {
            contenedor.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('bg-light');
            });
            
            contenedor.addEventListener('dragleave', function() {
                this.classList.remove('bg-light');
            });
            
            contenedor.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('bg-light');
                
                const indice = e.dataTransfer.getData('text/plain');
                const elementoOriginal = document.querySelector(`.caracteristica-draggable[data-indice="${indice}"]`);
                
                if (elementoOriginal) {
                    // Crear copia para el contenedor destino
                    const copia = document.createElement('div');
                    copia.className = 'caracteristica-colocada badge p-2 mb-2 w-100';
                    copia.textContent = elementoOriginal.textContent;
                    copia.setAttribute('data-indice', indice);
                    copia.setAttribute('data-correcta', elementoOriginal.getAttribute('data-correcta'));
                    
                    // Color según contenedor
                    if (this.id === 'contenedor-verdadero') {
                        copia.classList.add('bg-success', 'text-white');
                    } else {
                        copia.classList.add('bg-danger', 'text-white');
                    }
                    
                    this.appendChild(copia);
                    elementoOriginal.remove();
                }
            });
        });
    });
    
    // Verificar asociaciones
    document.getElementById('btn-verificar-asociacion').addEventListener('click', function() {
        const contenedorVerdadero = document.getElementById('contenedor-verdadero');
        const contenedorFalso = document.getElementById('contenedor-falso');
        
        let correctas = 0;
        let total = 0;
        
        // Verificar características en "Verdadero"
        contenedorVerdadero.querySelectorAll('.caracteristica-colocada').forEach(elemento => {
            total++;
            if (elemento.getAttribute('data-correcta') === 'verdadero') {
                correctas++;
                elemento.classList.add('border', 'border-3', 'border-white');
            } else {
                elemento.classList.add('border', 'border-3', 'border-warning');
            }
        });
        
        // Verificar características en "Falso"
        contenedorFalso.querySelectorAll('.caracteristica-colocada').forEach(elemento => {
            total++;
            if (elemento.getAttribute('data-correcta') === 'falso') {
                correctas++;
                elemento.classList.add('border', 'border-3', 'border-white');
            } else {
                elemento.classList.add('border', 'border-3', 'border-warning');
            }
        });
        
        // Mostrar resultado
        const porcentaje = Math.round((correctas / total) * 100);
        let mensaje = '';
        let tipoAlerta = '';
        
        if (porcentaje >= 80) {
            mensaje = `¡Excelente memoria! Has acertado ${correctas} de ${total} características (${porcentaje}%).`;
            tipoAlerta = 'alert-success';
        } else if (porcentaje >= 60) {
            mensaje = `¡Buen trabajo! Has acertado ${correctas} de ${total} características (${porcentaje}%). Sigue practicando.`;
            tipoAlerta = 'alert-warning';
        } else {
            mensaje = `Necesitas estudiar más las características. Has acertado ${correctas} de ${total} características (${porcentaje}%).`;
            tipoAlerta = 'alert-danger';
        }
        
        document.getElementById('feedback-asociacion').innerHTML = mensaje;
        document.getElementById('feedback-asociacion').className = `alert ${tipoAlerta}`;
        document.getElementById('feedback-asociacion').style.display = 'block';
        
        document.getElementById('btn-verificar-asociacion').style.display = 'none';
        document.getElementById('btn-siguiente-2').style.display = 'block';
    });
    
    // Ejercicio 3: Preguntas
    function inicializarEjercicio3() {
        const contenedor = document.getElementById('preguntas-container');
        contenedor.innerHTML = '';
        
        preguntasEjercicio3.forEach((pregunta, index) => {
            const preguntaHTML = `
                <div class="card mb-4 pregunta-card" data-indice="${index}">
                    <div class="card-header bg-light">
                        <h5>Pregunta ${index + 1}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">${pregunta.pregunta}</p>
                        <div class="opciones-pregunta">
                            ${pregunta.opciones.map((opcion, i) => `
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pregunta${index}" id="pregunta${index}opcion${i}" value="${i}">
                                    <label class="form-check-label" for="pregunta${index}opcion${i}">
                                        ${opcion}
                                    </label>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
            
            contenedor.innerHTML += preguntaHTML;
        });
        
        document.getElementById('btn-verificar-final').style.display = 'block';
    }
    
    // Cambiar entre ejercicios
    function cambiarEjercicio(nuevoEjercicio) {
        // Ocultar todos los ejercicios
        document.querySelectorAll('.ejercicio-container').forEach(container => {
            container.style.display = 'none';
        });
        
        // Mostrar ejercicio seleccionado
        document.getElementById(`ejercicio-${nuevoEjercicio}`).style.display = 'block';
        
        // Actualizar botones de navegación
        document.querySelectorAll('.ejercicio-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`.ejercicio-btn[data-ejercicio="${nuevoEjercicio}"]`).classList.add('active');
        
        // Inicializar ejercicio específico
        if (nuevoEjercicio === 2) {
            inicializarEjercicio2();
        } else if (nuevoEjercicio === 3) {
            inicializarEjercicio3();
        }
        
        ejercicioActual = nuevoEjercicio;
    }
    
    // Botones de navegación
    document.getElementById('btn-siguiente-1').addEventListener('click', function() {
        cambiarEjercicio(2);
    });
    
    document.getElementById('btn-siguiente-2').addEventListener('click', function() {
        cambiarEjercicio(3);
    });
    
    // Verificar respuestas del ejercicio 3
    document.getElementById('btn-verificar-final').addEventListener('click', function() {
        let respuestasCorrectas = 0;
        const totalPreguntas = preguntasEjercicio3.length;
        
        preguntasEjercicio3.forEach((pregunta, index) => {
            const opciones = document.querySelectorAll(`input[name="pregunta${index}"]`);
            let seleccionada = -1;
            
            opciones.forEach((opcion, i) => {
                if (opcion.checked) {
                    seleccionada = i;
                }
            });
            
            const preguntaCard = document.querySelector(`.pregunta-card[data-indice="${index}"]`);
            
            if (seleccionada === pregunta.respuestaCorrecta) {
                preguntaCard.classList.add('border-success');
                respuestasCorrectas++;
            } else {
                preguntaCard.classList.add('border-danger');
                // Marcar la respuesta correcta
                const opcionCorrecta = document.querySelector(`#pregunta${index}opcion${pregunta.respuestaCorrecta}`);
                opcionCorrecta.parentElement.classList.add('text-success', 'fw-bold');
            }
        });
        
        // Mostrar resultado
        const porcentaje = Math.round((respuestasCorrectas / totalPreguntas) * 100);
        let mensaje = '';
        let tipoAlerta = '';
        
        if (porcentaje >= 80) {
            mensaje = `¡Excelente! Has respondido correctamente ${respuestasCorrectas} de ${totalPreguntas} preguntas (${porcentaje}%). Eres un experto en identificación de billetes.`;
            tipoAlerta = 'alert-success';
        } else if (porcentaje >= 60) {
            mensaje = `¡Buen trabajo! Has respondido correctamente ${respuestasCorrectas} de ${totalPreguntas} preguntas (${porcentaje}%). Sigue practicando para mejorar.`;
            tipoAlerta = 'alert-warning';
        } else {
            mensaje = `Necesitas más práctica. Has respondido correctamente ${respuestasCorrectas} de ${totalPreguntas} preguntas (${porcentaje}%). Revisa las características de seguridad de los billetes.`;
            tipoAlerta = 'alert-danger';
        }
        
        document.getElementById('feedback-ejercicio3').innerHTML = mensaje;
        document.getElementById('feedback-ejercicio3').className = `alert ${tipoAlerta}`;
        document.getElementById('feedback-ejercicio3').style.display = 'block';
        
        document.getElementById('btn-verificar-final').style.display = 'none';
        document.getElementById('btn-reiniciar-juego').style.display = 'block';
    });
    
    // Reiniciar juego
    document.getElementById('btn-reiniciar-juego').addEventListener('click', function() {
        // Limpiar selecciones y feedback
        document.querySelectorAll('.billete-opcion').forEach(opcion => {
            opcion.classList.remove('border-success', 'border-danger');
        });
        
        document.getElementById('feedback-ejercicio1').style.display = 'none';
        document.getElementById('btn-siguiente-1').style.display = 'none';
        
        document.getElementById('preguntas-container').innerHTML = '';
        document.getElementById('feedback-ejercicio3').style.display = 'none';
        document.getElementById('btn-verificar-final').style.display = 'none';
        document.getElementById('btn-reiniciar-juego').style.display = 'none';
        
        // Volver al ejercicio 1
        cambiarEjercicio(1);
    });
    
    // Inicializar el primer ejercicio
    cambiarEjercicio(1);
});
</script>

<style>
.billete-opcion {
    transition: all 0.3s ease;
    cursor: pointer;
}

.billete-opcion:hover {
    transform: scale(1.02);
}

.billete-img {
    max-height: 300px;
    object-fit: contain;
}

.caracteristica-draggable {
    cursor: grab;
    transition: all 0.3s ease;
}

.caracteristica-draggable:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.caracteristica-colocada {
    cursor: default;
}

.ejercicio-btn.active {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.pregunta-card {
    transition: all 0.3s ease;
}

#contenedor-verdadero, #contenedor-falso {
    min-height: 200px;
    transition: background-color 0.3s ease;
}
</style>

<?php include 'includes/footer.php'; ?> 