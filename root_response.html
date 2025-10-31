<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Usuarios - Interfaz</title>
  <link rel="stylesheet" href="/static/style.css">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;margin:20px}
    .container{max-width:800px;margin:0 auto}
    form{display:flex;gap:8px;margin-bottom:16px}
    input[type=text],input[type=email]{flex:1;padding:8px}
    button{padding:8px 12px}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #ddd;padding:8px;text-align:left}
    th{background:#f4f4f4}
    .msg{margin:8px 0;color:green}
    .error{color:red}
  </style>
</head>
<body>
  <div class="container">
    <h1>Usuarios</h1>

    <form id="userForm">
      <input type="text" id="nombre" placeholder="Nombre" required>
      <input type="email" id="email" placeholder="Email" required>
      <button type="submit">Agregar</button>
    </form>

    <div id="feedback" class="msg" aria-live="polite"></div>

    <h2>Lista</h2>
    <div id="list"></div>
  </div>

  <script>
    async function fetchUsers(){
      try{
        const res = await fetch('/', { headers: { 'Accept': 'application/json' } });
        if(!res.ok) throw new Error('Error al obtener usuarios');
        const users = await res.json();
        renderUsers(users);
      }catch(e){
        document.getElementById('list').innerHTML = '<p class="error">No se pudieron cargar los usuarios.</p>';
      }
    }

    function renderUsers(users){
      if(!users || users.length === 0){
        document.getElementById('list').innerHTML = '<p>No hay usuarios registrados.</p>';
        return;
      }
      let html = '<table><thead><tr><th>ID</th><th>Nombre</th><th>Email</th></tr></thead><tbody>';
      users.forEach(u => {
        html += `<tr><td>${u.id || ''}</td><td>${escapeHtml(u.nombre || u.name || '')}</td><td>${escapeHtml(u.email || '')}</td></tr>`;
      });
      html += '</tbody></table>';
      document.getElementById('list').innerHTML = html;
    }

    function escapeHtml(s){
      return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    document.getElementById('userForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const nombre = document.getElementById('nombre').value.trim();
      const email = document.getElementById('email').value.trim();
      if(!nombre || !email){
        document.getElementById('feedback').textContent = 'Completa ambos campos';
        return;
      }
      try{
        const res = await fetch('/', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({ nombre, email })
        });
        if(res.status === 201){
          document.getElementById('feedback').textContent = 'Usuario creado correctamente';
          document.getElementById('nombre').value = '';
          document.getElementById('email').value = '';
          fetchUsers();
        } else {
          const data = await res.json().catch(()=>({}));
          document.getElementById('feedback').textContent = data.error || 'Error al crear usuario';
        }
      }catch(err){
        document.getElementById('feedback').textContent = 'Error de red';
      }
    });

    // Cargar al inicio
    fetchUsers();
  </script>
</body>
</html>