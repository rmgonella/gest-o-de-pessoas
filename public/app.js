const API = '/api/pessoas';
const listEl = document.getElementById('pessoas-list');
const form = document.getElementById('pessoa-form');
const nomeIn = document.getElementById('nome');
const cpfIn = document.getElementById('cpf');
const idadeIn = document.getElementById('idade');
const idIn = document.getElementById('pessoa-id');
const searchIn = document.getElementById('search');
const cancelBtn = document.getElementById('cancel-btn');

async function fetchPessoas(q='') {
  const res = await fetch(API + (q ? '?q='+encodeURIComponent(q) : ''));
  const data = await res.json();
  renderList(data);
}

function renderList(items) {
  listEl.innerHTML = '';
  if(!Array.isArray(items)) return;
  items.forEach(p => {
    const li = document.createElement('li');
    li.className = 'pessoa';
    li.innerHTML = `<div><strong>${escapeHtml(p.nome)}</strong><br><small>CPF: ${escapeHtml(p.cpf)} • Idade: ${p.idade ?? '-'}</small></div>
      <div class="actions">
        <button data-id="${p.id}" class="edit">Editar</button>
        <button data-id="${p.id}" class="del">Excluir</button>
      </div>`;
    listEl.appendChild(li);
  });
}

function escapeHtml(s){ return String(s||'').replace(/[&<>"']/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"})[m]); }

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const payload = { nome: nomeIn.value.trim(), cpf: cpfIn.value.trim(), idade: idadeIn.value ? Number(idadeIn.value): null };
  if(idIn.value){
    await updatePessoa(idIn.value, payload);
  } else {
    await createPessoa(payload);
  }
  resetForm();
  fetchPessoas(searchIn.value.trim());
});

cancelBtn.addEventListener('click', (e)=>{
  resetForm();
});

listEl.addEventListener('click', async (e) => {
  if(e.target.matches('.edit')){
    const id = e.target.dataset.id;
    const res = await fetch(API + '/' + id);
    const pessoa = await res.json();
    idIn.value = pessoa.id;
    nomeIn.value = pessoa.nome;
    cpfIn.value = pessoa.cpf;
    idadeIn.value = pessoa.idade || '';
    cancelBtn.style.display = 'inline-block';
    window.scrollTo({top:0,behavior:'smooth'});
  }
  if(e.target.matches('.del')){
    if(!confirm('Confirma exclusão?')) return;
    const id = e.target.dataset.id;
    await deletePessoa(id);
    fetchPessoas(searchIn.value.trim());
  }
});

searchIn.addEventListener('input', (e)=>{
  fetchPessoas(e.target.value.trim());
});

async function createPessoa(formData){
  const res = await fetch(API, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(formData)
  });
  return res.json();
}

async function updatePessoa(id, formData){
  const res = await fetch(API + '/' + id, {
    method: 'PUT',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(formData)
  });
  return res.json();
}

async function deletePessoa(id){
  const res = await fetch(API + '/' + id, { method: 'DELETE' });
  return res.json();
}

// initial load
fetchPessoas();
function resetForm(){
  idIn.value=''; nomeIn.value=''; cpfIn.value=''; idadeIn.value=''; cancelBtn.style.display='none';
}
