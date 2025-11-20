document.getElementById('formCadastro').addEventListener('submit', async function(e){
  e.preventDefault();
  const form = new FormData(this);
  try {
    const res = await fetch('../api/usuarios/create.php', { method:'POST', body: form });
    const data = await res.json();
    alert(data.message || (data.status === 'ok' ? 'Cadastrado com sucesso' : 'Erro'));
    if (data.status === 'ok') window.location.href = 'index.html';
  } catch (err) { alert('Erro no servidor'); console.error(err); }
});