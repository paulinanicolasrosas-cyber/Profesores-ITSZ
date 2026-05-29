document.addEventListener('DOMContentLoaded', () => {

// 1. LÓGICA DE INICIO DE SESIÓN
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault(); // Detiene la recarga
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const respuesta = await fetch('../backend/controladores/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ accion: 'login', correo: email, password: password })
                });

                const data = await respuesta.json();
                console.log("Respuesta del servidor:", data); // <-- AQUÍ VEREMOS EL ERROR EN F12

                if (data.exito) {
                    window.location.href = "home.html";
                } else {
                    alert("Error: " + (data.mensaje || "Credenciales incorrectas"));
                }
            } catch (error) {
                console.error("Error al conectar con el servidor:", error);
                alert("Error de conexión. Revisa la consola (F12).");
            }
        });
    }
    
    // --- 1. LÓGICA DE BÚSQUEDA ---
    const initSearch = () => {
        const searchBtn = document.querySelector('.btn-search') || document.querySelector('.nav-search button');
        const searchInput = document.getElementById('homeSearch') || document.querySelector('.nav-search input');

        if (searchBtn && searchInput) {
            const realizarBusqueda = () => {
                const t = searchInput.value.toLowerCase().trim();
                if (t.includes("teresita")) window.location.href = "perfil.html?id=1";
                else if (t.includes("humberto")) window.location.href = "perfil.html?id=2";
                else if (t.includes("ricardo")) window.location.href = "perfil.html?id=3";
                else if (t.includes("roque")) window.location.href = "perfil.html?id=4";
                else alert("Docente no encontrado.");
            };
            searchBtn.onclick = realizarBusqueda;
            searchInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') realizarBusqueda(); });
        }
    };
    initSearch();

    // --- 2. LÓGICA DEL CATÁLOGO (home.html) ---
    const contenedorCatalogo = document.getElementById('catalogo-docentes');
    if (contenedorCatalogo) {
        fetch('../backend/controladores/catalogo_controller.php')
            .then(res => res.json())
            .then(data => {
                if (data.exito) {
                    contenedorCatalogo.innerHTML = '';
                    data.docentes.forEach(doc => {
                        contenedorCatalogo.innerHTML += `
                            <div class="card">
                                <div style="width: 80px; height: 80px; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-weight: bold;">
                                    ${doc.nombreCompleto.split(' ').map(n=>n[0]).join('').substring(0,2)}
                                </div>
                                <h3>${doc.nombreCompleto}</h3>
                                <p>${doc.departamentoAcademico}</p>
                                <a href="perfil.html?id=${doc.id_docente}" class="btn-primary" style="display:block; margin-top:10px; text-decoration:none;">Ver Perfil</a>
                            </div>`;
                    });
                }
            });
    }

    // --- 3. LÓGICA DEL PERFIL (perfil.html) ---
    const profHeader = document.querySelector('.prof-header');
    if (profHeader) {
        const idDocente = new URLSearchParams(window.location.search).get('id') || 1;
        
        async function cargarDatos() {
            const res = await fetch(`../backend/controladores/docente_controller.php?id=${idDocente}`);
            const data = await res.json();
            if (data.exito) {
                // Info Básica
                document.querySelector('.prof-info h1').textContent = data.docente.nombreCompleto;
                document.querySelector('.prof-info .subtitle').textContent = `Departamento de ${data.docente.departamentoAcademico}`;
                
                // Barras de progreso
                const barras = document.querySelectorAll('.progress-bar .fill');
                const total = data.comentarios.length;
                
                if (total > 0 && barras.length >= 3) {
                    let sC = 0, sCl = 0, sD = 0;
                    data.comentarios.forEach(c => { sC += parseInt(c.calidadEnsenanza); sCl += parseInt(c.claridadExplicaciones); sD += parseInt(c.nivelDificultad); });
                    
                    barras[0].style.width = `${((sC/total)/5)*100}%`;
                    barras[1].style.width = `${((sCl/total)/5)*100}%`;
                    barras[2].style.width = `${((sD/total)/5)*100}%`;
                    
                    document.querySelector('.score-circle h2').textContent = (((sC/total) + (sCl/total) + (sD/total))/3).toFixed(1);
                    document.querySelector('.prof-score p').textContent = `Basado en ${total} reseñas`;
                }

                // --- CORRECCIÓN AQUÍ: Estructura completa de comentarios con Like/Reporte ---
                const contCom = document.querySelector('.comments-section');
                if(contCom) {
                    contCom.innerHTML = '<h3>Comentarios Recientes</h3>';
                    data.comentarios.forEach(com => {
                        const lD = localStorage.getItem(`like_${com.id_comentario}`) ? 'disabled' : '';
                        const rD = localStorage.getItem(`reportar_${com.id_comentario}`) ? 'disabled' : '';

                        contCom.innerHTML += `
                            <article class="comment-card card">
                                <div class="comment-header">
                                    <strong>Estudiante Anónimo</strong>
                                    <span>${com.fechaPublicacion || 'Reciente'}</span>
                                </div>
                                <p>${com.contenido}</p>
                                <div class="comment-actions">
                                    <button class="btn-icon ${lD}" onclick="interactuar('like', ${com.id_comentario})">
                                        <i class="fas fa-thumbs-up"></i> ${com.cantidadLikes || 0}
                                    </button>
                                    <button class="btn-icon btn-report ${rD}" onclick="interactuar('reportar', ${com.id_comentario})">
                                        <i class="fas fa-flag"></i> Reportar
                                    </button>
                                </div>
                            </article>`;
                    });
                }
            }
        }
        cargarDatos();
    }

    // --- 4. LÓGICA DEL MODAL ---
    const modal = document.getElementById('modalCalificar');
    const btnCalificar = document.getElementById('btnCalificar');
    if (btnCalificar && modal) {
        btnCalificar.onclick = () => modal.style.display = 'flex';
        document.querySelector('.close-modal').onclick = () => modal.style.display = 'none';
    }

    const formCal = document.getElementById('formCalificacion');
    if (formCal) {
        formCal.addEventListener('submit', async (e) => {
            e.preventDefault();
            const idActual = new URLSearchParams(window.location.search).get('id') || 1;
            const res = await fetch('../backend/controladores/comentario_controller.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id_docente: idActual,
                    calidad: document.getElementById('calidadEns').value,
                    claridad: document.getElementById('claridadExp').value,
                    dificultad: document.getElementById('nivelDif').value,
                    texto: document.getElementById('textoComentario').value
                })
            });
            if ((await res.json()).exito) {
                alert("Reseña publicada");
                modal.style.display = 'none';
                location.reload();
            }
        });
    }
});

// FUNCIÓN GLOBAL INTERACCIONES (Debe ir FUERA del DOMContentLoaded)
window.interactuar = async function(accion, id_comentario) {
    if (localStorage.getItem(`${accion}_${id_comentario}`)) return;
    const res = await fetch('../backend/controladores/interaccion_controller.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion, id_comentario })
    });
    if ((await res.json()).exito) {
        localStorage.setItem(`${accion}_${id_comentario}`, 'true');
        location.reload();
    }
};