document.getElementById('formLogin').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = new FormData(this);
  try {
    const res = await fetch('../api/usuarios/login.php', { method:'POST', body: form });
    const data = await res.json();
    if (data.status === 'ok') { window.location.href = 'painel.html'; }
    else alert(data.message || 'Erro no login');
  } catch (err) { alert('Erro no servidor'); console.error(err); }
});