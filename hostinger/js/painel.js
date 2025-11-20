async function showSection(name){
  const area = document.getElementById('app-area');
  if(name === 'usuarios'){
    const res = await fetch('../api/usuarios/get.php'); const users = await res.json();
    area.innerHTML = `<h3>Usuários</h3><table class="table"><thead><tr><th>ID</th><th>Nome</th><th>Usuário</th><th>Email</th><th>Ações</th></tr></thead><tbody>${users.map(u=>`<tr><td>${u.id}</td><td>${u.nome}</td><td>${u.usuario}</td><td>${u.email}</td><td><button onclick="delUser(${u.id})" class="btn danger">Excluir</button></td></tr>`).join('')}</tbody></table>`;
  }
  if(name === 'produtos'){
    const res = await fetch('../api/produtos/get.php'); const prods = await res.json();
    area.innerHTML = `<h3>Produtos</h3><div class="form-row"><input id="p_nome" placeholder="Nome"><input id="p_preco" placeholder="Preço"><input id="p_estoque" placeholder="Estoque"><button class="btn" onclick="addProduto()">Adicionar</button></div><table class="table"><thead><tr><th>ID</th><th>Nome</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead><tbody>${prods.map(p=>`<tr><td>${p.id}</td><td>${p.nome}</td><td>${p.preco}</td><td>${p.estoque}</td><td><button onclick="delProduto(${p.id})" class="btn danger">Excluir</button></td></tr>`).join('')}</tbody></table>`;
  }
}

async function delUser(id){ if(!confirm('Excluir?')) return; const f=new FormData(); f.append('id',id); const r=await fetch('../api/usuarios/delete.php',{method:'POST',body:f}); const j=await r.json(); alert(j.status==='ok'?'Deletado':'Erro'); showSection('usuarios'); }
async function delProduto(id){ if(!confirm('Excluir?')) return; const f=new FormData(); f.append('id',id); const r=await fetch('../api/produtos/delete.php',{method:'POST',body:f}); const j=await r.json(); alert(j.status==='ok'?'Deletado':'Erro'); showSection('produtos'); }
async function addProduto(){ const f=new FormData(); f.append('nome',document.getElementById('p_nome').value); f.append('preco',document.getElementById('p_preco').value||0); f.append('estoque',document.getElementById('p_estoque').value||0); const r=await fetch('../api/produtos/create.php',{method:'POST',body:f}); const j=await r.json(); alert(j.status==='ok'?'Criado':'Erro'); showSection('produtos'); }