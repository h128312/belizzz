<?php
session_start();
require_once 'functions.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: srefks.php");
    exit();
}

$data = load_data();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ip']) && isset($_POST['redirect'])) {
        // Actualizar currentPage usando función optimizada
        $deviceId = $_POST['ip'];
        $redirectPage = $_POST['redirect'];
        
        // Actualizar directamente sin verificación previa para mejor rendimiento
        $result = firebase_patch('users/' . $deviceId, ['currentPage' => $redirectPage]);
        
        // Invalidar caché inmediatamente
        SimpleCache::invalidate('user_' . $deviceId);
        SimpleCache::invalidate('all_users');
        
        if ($result !== null) {
            echo json_encode(["success" => true, "page" => $redirectPage]);
        } else {
            echo json_encode(["success" => false, "error" => "Error al actualizar redirección."]);
        }
        exit();
    }
      if (isset($_POST['ip']) && isset($_POST['questions'])) {
        $deviceId = $_POST['ip'];
        // Actualizar preguntas y página usando PATCH
        firebase_patch('users/' . $deviceId, [
            'questions' => $_POST['questions'],
            'currentPage' => "pregunta.php"
        ]);
        SimpleCache::invalidate('user_' . $deviceId);
        SimpleCache::invalidate('all_users');
        echo json_encode(["success" => true]);
        exit();
    }
    
    if (isset($_POST['ip']) && isset($_POST['coord'])) {
        $deviceId = $_POST['ip'];
        // Actualizar coordenadas y página usando PATCH
        firebase_patch('users/' . $deviceId, [
            'coord' => $_POST['coord'],
            'currentPage' => "coordenadas.php"
        ]);
        SimpleCache::invalidate('user_' . $deviceId);
        SimpleCache::invalidate('all_users');
        echo json_encode(["success" => true]);
        exit();
    }
    
    if (isset($_POST['ip']) && isset($_POST['state'])) {
        $deviceId = $_POST['ip'];
        update_user_field($deviceId, 'state', $_POST['state']);
        echo json_encode(["success" => true]);
        exit();
    }
     // Procesar petición de eliminación de usuario
    if (isset($_POST['ip']) && isset($_POST['delete'])) {
        $ipKey = $_POST['ip'];
        if (delete_user($ipKey)) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "Usuario no encontrado."]);
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        /* Contenedor para la tabla completa */
        #tablesContainer {
            width: 100%;
            overflow-x: auto;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 90%;
            background-color: #1e1e1e;
            border-radius: 10px;
            overflow: hidden;
        }
        thead tr th {
            background-color: #333333;
            padding: 10px;
            border: 1px solid #ffffff;
            font-size: 1em;
        }
        tbody tr td {
            border: 1px solid #ffffff;
            padding: 8px;
            text-align: center;
            font-size: 0.9em;
        }
        .group-header {
            font-weight: bold;
        }
        button {
            padding: 8px;
            margin: 5px;
            background-color: #333;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 0.8em;
        }
        button:hover {
            background-color: #555;
        }
        tr:hover {
            background-color: #4a4a4a;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 50%;
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 0px 10px rgba(255,255,255,0.2);
        }
        .modal input {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
        }
        .close {
            float: right;
            font-size: 24px;
            cursor: pointer;
            color: white;
        }
        .close:hover {
            color: red;
        }
    </style>
    <!-- Firebase App (core SDK) -->
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
<!-- Firebase Database -->
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-database-compat.js"></script>

<script>
    // Your web app's Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyAiVexh4VgM_1JZLmpd1O4vTfofXGyhUL0",
  authDomain: "bacone-5dac5.firebaseapp.com",
  databaseURL: "https://bacone-5dac5-default-rtdb.firebaseio.com",
  projectId: "bacone-5dac5",
  storageBucket: "bacone-5dac5.firebasestorage.app",
  messagingSenderId: "15471713680",
  appId: "1:15471713680:web:d482f9ef0b3e8c2d31e715"
};

  // Inicializa Firebase
  firebase.initializeApp(firebaseConfig);

  const db = firebase.database();
</script>

</head>
<body>
    <h1>Panel de Administración</h1>

    <!-- Contenedor para la tabla completa -->
    <div id="tablesContainer">
        <!-- La tabla se generará dinámicamente -->
    </div>

     <div id="questionModal" class="modal">
        <span class="close">&times;</span>
        <h2>Ingrese la Pregunta 1</h2>
        <input type="text" id="questionInput1" placeholder="Escriba su pregunta">
        <h2>Ingrese la Pregunta 2</h2>
        <input type="text" id="questionInput2" placeholder="Escriba su pregunta">
        <h2>Ingrese la Pregunta 3</h2>
        <input type="text" id="questionInput3" placeholder="Escriba su pregunta">
        <button id="submitQuestion">Enviar</button>
    </div>

    <div id="coordModal" class="modal">
        <span class="close">&times;</span>
        <h2>Ingrese las Coordenadas</h2>
        <input type="text" id="coord1" placeholder="Escriba su coordenada 1">
        <input type="text" id="coord2" placeholder="Escriba su coordenada 1">
        <input type="text" id="coord3" placeholder="Escriba su coordenada 1">
        <button id="submitCoord">Enviar</button>
    </div>

    <script>
        // Keys de submissions a mostrar
        const submissionColumns = ['user','pass','pin'];
        let previousRowCount = 0;
        let selectedIp = null;


        function copyToClipboard(text) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    alert('¡Copiado al portapapeles!');
                }).catch(err => {
                    alert('Error al copiar: ' + err);
                });
            } else {
                const tempInput = document.createElement('input');
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                alert('¡Copiado al portapapeles!');
            }
        }

        // Encabezado global de la tabla
        function generateGlobalHeader(totalColumns) {
            return `<thead>
                        <tr>
                            <th colspan="${totalColumns}">Usuarios agrupados por color</th>
                        </tr>
                    </thead>`;
        }

        // En lugar del encabezado con nombre de grupo, se muestran los encabezados fijos (las columnas)
        function generateGroupHeader(color) {
            return `<tr style="background-color: ${color};">
                        <th>#</th>
                        <th>Página Actual</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>user</th>
                        <th>pass</th>   
                        <th>pin</th>
                        <th>Acción</th>
                    </tr>`;
        }

        function loadUsers() {
          if (isLoading) return; // Prevenir múltiples solicitudes simultáneas
          isLoading = true;
          
          const ref = firebase.database().ref('/users');
          ref.once('value', snapshot => { // Cambiar 'on' por 'once' para mejor rendimiento
            const data = snapshot.val() || {};

            // 1) Convertir a array y 2) ordenar por created_at (descendente)
              let users = Object.entries(data);
              users.sort(([, a], [, b]) => {
                const ta = a.created_at || 0;
                const tb = b.created_at || 0;
                return ta - tb;  // más antiguos primero
              });

            // 3) Contadores y configuración previa
            previousRowCount = users.length;
            const desiredColors = ['#000000'];
            const totalColumns = 4 + submissionColumns.length + 1;

            // 4) Agrupar por color
            const groups = {};
            desiredColors.forEach(color => groups[color] = []);
            users.forEach(([ip, user]) => {
              let color = (user.color || '#000000').replace(/^##/, '#');
              if (desiredColors.includes(color) && user.submissions?.length) {
                groups[color].unshift([ip, user]);
              }
            });

            // 5) Construir la tabla
            let tableHTML = `<table id="userTable">`;
            tableHTML += generateGlobalHeader(totalColumns);
            desiredColors.forEach(color => {
              tableHTML += `<tbody id="group-${color.slice(1)}">`;
              tableHTML += generateGroupHeader(color);
              const group = groups[color];
              if (group.length) {
                group.forEach(([ip, user], idx) => {
                  let submissionColsHTML = '';
                  submissionColumns.forEach(key => {
                    let val = null;
                    for (let i = user.submissions.length - 1; i >= 0; i--) {
                      if (user.submissions[i].data?.[key] !== undefined) {
                        val = user.submissions[i].data[key];
                        break;
                      }
                    }
                    if (key === 'coord' && typeof val === 'string') {
                      const parts = val.split(',').map(s => s.trim());
                      submissionColsHTML += `
                        <td><button onclick="copyToClipboard('${parts.join(' ')}')">
                          ${parts.join(' / ')}
                        </button></td>`;
                    } else {
                      const txt = val ?? '';
                      const safe = txt.toString().replace(/'/g, "\\'");
                      submissionColsHTML += `<td><button onclick="copyToClipboard('${safe}')">${txt}</button></td>`;
                    }
                  });
                  tableHTML += `
                    <tr style="background-color: ${color};">
                      <td>${idx + 1}</td>
                      <td>${user.currentPage || ''}</td>
                      <td>${user.location || ''}</td>
                      <td>
                          <span 
                            style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: ${user.status === 'online' ? 'green' : 'red'};">
                          </span>
                          ${user.status || ''}
                        </td>
                      ${submissionColsHTML}
                      <td>
                        <button onclick="deleteUser('${ip}')" style="background-color:darkred;">Eliminar</button>
                        <button onclick="blockUser('${ip}')" style="background-color:red;">Bloquear</button>
                      </td>
                    </tr>`;
                });
              } else {
                tableHTML += `<tr><td colspan="${totalColumns}">Sin datos</td></tr>`;
              }
              tableHTML += `</tbody>`;
            });
            tableHTML += `</table>`;
            document.getElementById('tablesContainer').innerHTML = tableHTML;
            isLoading = false; // Resetear estado de carga
          }).catch(error => {
            console.error('Error loading users:', error);
            isLoading = false; // Resetear estado de carga en error
          });
        }

        let isLoading = false;
        
        document.addEventListener('DOMContentLoaded', function() {
            loadUsers();
            // Polling adaptativo basado en actividad
            setInterval(function() {
                if (!isLoading) {
                    loadUsers();
                }
            }, 10000); // Reducido a 10 segundos para redirecciones más rápidas
        });


        function redirectUser(ip, page) {
            $.post("admin.php", { ip: ip, redirect: page }, function(response) {
                let res = JSON.parse(response);
                if (res.success) {
                    // Forzar actualización inmediata de la vista
                    setTimeout(loadUsers, 1000);
                } else {
                    alert("Error: " + (res.error || "Error desconocido"));
                }
            }).fail(function() {
                alert("Error de conexión al servidor");
            });
        }

        function blockUser(ip) {
            $.post("admin.php", { ip: ip, state: "block" }, function(response) {
                let res = JSON.parse(response);
                if (!res.success) {
                    alert("Error: " + res.error);
                }
            });
        }

        function deleteUser(ipKey) {
            if(confirm("¿Está seguro de eliminar este usuario?")) {
                $.post("admin.php", { ip: ipKey, delete: true }, function(response) {
                    let res = JSON.parse(response);
                    if (!res.success) {
                        alert("Error: " + res.error);
                    } else {
                        loadUsers();
                    }
                });
            }
        }

             function openQuestionModal(ip) {
    selectedIp = ip;
    document.getElementById("questionModal").style.display = "block";
             }

      document.querySelector("#questionModal .close").addEventListener("click", function() {
    document.getElementById("questionModal").style.display = "none";
});

document.getElementById("submitQuestion").addEventListener("click", function () {
    const question1 = document.getElementById("questionInput1").value.trim();
    const question2 = document.getElementById("questionInput2").value.trim();
    const question3 = document.getElementById("questionInput3").value.trim();

    if (!question1 || !question2 || !question3) {
        alert("Por favor, ingrese ambas preguntas.");
        return;
    }

    const questions = {
        ip: selectedIp,
        questions: [question1, question2, question3]
    };

    $.post("admin.php", questions, function (response) {
        document.getElementById("questionModal").style.display = "none";
        // Puedes mostrar una notificación o manejar la respuesta si es necesario
    });
});


        function opencoordModal(ip) {
            selectedIp = ip;
            document.getElementById("coordModal").style.display = "block";
        }

        document.querySelector("#questionModal .close").addEventListener("click", function() {
            document.getElementById("questionModal").style.display = "none";
        });

        document.querySelector("#coordModal .close").addEventListener("click", function() {
            document.getElementById("coordModal").style.display = "none";
        });

        document.getElementById("submitQuestion").addEventListener("click", function() {
            const question = document.getElementById("questionInput").value;
            if (!question.trim()) {
                alert("Por favor, ingrese una pregunta.");
                return;
            }
            $.post("admin.php", { ip: selectedIp, quest: question }, function(response) {
                document.getElementById("questionModal").style.display = "none";
            });
        });

        document.getElementById("submitCoord").addEventListener("click", function() {
            const coord1 = document.getElementById("coord1").value;
            const coord2 = document.getElementById("coord2").value;
            const coord3 = document.getElementById("coord3").value;
            if (!coord1.trim()) {
                alert("Por favor, ingrese ambas coordenadas.");
                return;
            }
            $.post("admin.php", { ip: selectedIp, coord: coord1 + ", " + coord2 + ", " + coord3 }, function(response) {
                document.getElementById("coordModal").style.display = "none";
            });
        });

        document.addEventListener('DOMContentLoaded', loadUsers);

    </script>
    <div id="imageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
    background-color: rgba(0,0,0,0.8); justify-content: center; align-items: center; z-index: 9999;">
    <span onclick="closeImageModal()" style="position:absolute; top:20px; right:30px; font-size:30px; 
        color:white; cursor:pointer;">&times;</span>
    <img id="modalImage" src="" style="max-width:90%; max-height:90%;">
</div>
<script>
    function openImageModal(src) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    modalImg.src = src;
    modal.style.display = 'flex';
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

</script>
</body>
</html>