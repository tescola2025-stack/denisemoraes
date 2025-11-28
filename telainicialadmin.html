<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Painel Admin - Sistema de Documentos</title>

  <!-- arquivo CSS externo (se existir) -->
  <link rel="stylesheet" href="styletelaadmin.css">

  <!-- CSS mínimo de fallback para evitar layout quebrado se o arquivo externo não estiver -->
  <style>
    :root{font-family:Inter,system-ui,Segoe UI,Roboto,"Helvetica Neue",Arial;}
    *{box-sizing:border-box}
    body{margin:0;background:#f4f6f9;color:#222}
    .dashboard-container{display:flex;min-height:100vh}
    .sidebar{width:260px;background:#09e29a;color:#fff;padding:18px;display:flex;flex-direction:column;gap:12px}
    .sidebar-header{display:flex;align-items:center;gap:10px}
    .logo{font-size:22px;background:#055444;padding:8px;border-radius:8px}
    .sidebar h2{margin:0;font-size:18px}
    .sidebar-nav{display:flex;flex-direction:column;gap:6px;margin-top:8px}
    .nav-item{display:flex;align-items:center;gap:8px;padding:10px;border-radius:8px;color:#d1d5db;text-decoration:none}
    .nav-item.active{background:#13987e;color:#fff}
    .sidebar-footer{margin-top:auto}
    .logout-btn{width:100%;padding:10px;border:none;border-radius:8px;background:#08513f;color:#fff;cursor:pointer}
    .main-content{flex:1;padding:20px}
    .top-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
    h1,h2,h3{margin:0}
    .section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .btn-primary{background:#107769;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
    .btn-secondary{background:#e6edf2;color:#222;border:none;padding:8px 12px;border-radius:8px;cursor:pointer}
    .search-box input{width:100%;padding:10px;border-radius:8px;border:1px solid #e2e8f0}
    .table-container{overflow:auto;background:#fff;border-radius:8px;padding:10px;border:1px solid #e6edf2}
    table.data-table{width:100%;border-collapse:collapse}
    table.data-table th, table.data-table td{padding:8px;text-align:left;border-bottom:1px solid #eef2f7}
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
    .document-card{background:#fff;padding:12px;border-radius:8px;border:1px solid #eaf2f7}
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px}
    .stat-card{background:#fff;padding:12px;border-radius:8px;display:flex;gap:12px;align-items:center;border:1px solid #eaf2f7}
    .stat-icon{font-size:22px}
    .modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(3,7,18,0.5);z-index:50}
    .modal-content{background:#fff;padding:16px;border-radius:10px;min-width:320px;max-width:700px}
    .modal-header{display:flex;justify-content:space-between;align-items:center}
    .close-modal{background:transparent;border:none;font-size:20px;cursor:pointer}
    .form-group{margin:10px 0;display:flex;flex-direction:column;gap:6px}
    .modal-actions{display:flex;gap:8px;justify-content:flex-end;margin-top:8px}
    .toast{position:fixed;right:20px;bottom:20px;padding:10px 14px;border-radius:8px;background:#111827;color:#fff;opacity:0;transform:translateY(8px);transition:all .25s}
    .toast.show{opacity:1;transform:translateY(0)}
    .btn-edit,.btn-delete{padding:6px 8px;border-radius:6px;border:none;cursor:pointer;margin-right:6px}
    .btn-edit{background:#fde68a}
    .btn-delete{background:#fecaca}
    .status-badge{padding:6px 8px;border-radius:999px;font-size:13px}
    .status-pending{background:#fef3c7}
    .status-process{background:#e0f2fe}
    .status-ready{background:#dcfce7}
    .status-delivered{background:#f0fdf4}
    .chart-bar-wrapper{position:relative;background:#f1f5f9;border-radius:6px;height:18px;overflow:hidden}
    .chart-bar{height:100%;background:#60a5fa}
    .chart-value{position:absolute;right:8px;top:0;bottom:0;display:flex;align-items:center;font-size:12px}
    @media (max-width:800px){.sidebar{display:none}.main-content{padding:12px}}
  </style>

  <script>
    /**
     * ATENÇÃO: Atualize essa URL para o caminho do seu backend PHP/local.
     * Exemplo local XAMPP: "http://localhost/seu_projeto/api"
     */
    const API_URL = "http://localhost"; // <<--- troque para seu endpoint real
  </script>

  <!-- tailwind (opcional) -->
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
</head>
<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar" role="navigation" aria-label="Barra lateral">
      <div class="sidebar-header">
        <div class="logo">🔧</div>
        <h2>Painel Admin</h2>
      </div>

      <nav class="sidebar-nav" aria-label="Navegação principal">
        <a href="#" class="nav-item active" data-section="usuarios"> <span class="icon">👥</span> <span>Usuários</span> </a>
        <a href="#" class="nav-item" data-section="documentos"> <span class="icon">📄</span> <span>Documentos</span> </a>
        <a href="#" class="nav-item" data-section="historico"> <span class="icon">📋</span> <span>Histórico</span> </a>
        <a href="#" class="nav-item" data-section="estatisticas"> <span class="icon">📊</span> <span>Estatísticas</span> </a>
      </nav>

      <div class="sidebar-footer">
        <a href="telalogin.html">
        <button class="logout-btn" id="logoutBtn">🚪 Sair</button>
    </a>
      </div>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="main-content" role="main">
      <header class="top-header">
        <h1 id="sectionTitle">Gerenciar Usuários</h1>
        <div class="admin-info"><span id="adminName">Admin</span></div>
      </header>

      <!-- Seção: Usuários -->
      <section id="usuarios-section" class="content-section active">
        <div class="section-header">
          <h2>Lista de Usuários</h2>
          <button class="btn-primary" id="addUserBtn">➕ Adicionar Usuário</button>
        </div>

        <div class="search-box"><input type="text" id="searchUser" placeholder="🔍 Buscar usuário por nome ou ID..."></div>

        <div class="table-container">
          <table class="data-table" role="table" aria-label="Tabela de usuários">
            <thead>
              <tr>
                <th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Data Nascimento</th><th>Ações</th>
              </tr>
            </thead>
            <tbody id="usersTableBody">
              <!-- Dados carregados via JavaScript -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- Seção: Documentos -->
      <section id="documentos-section" class="content-section" style="display:none;margin-top:18px">
        <div class="section-header">
          <h2>Tipos de Documentos</h2>
          <button class="btn-primary" id="addDocumentBtn">➕ Adicionar Documento</button>
        </div>

        <div class="cards-grid" id="documentsGrid">
          <!-- Cards carregados via JS -->
        </div>
      </section>

      <!-- Seção: Histórico -->
      <section id="historico-section" class="content-section" style="display:none;margin-top:18px">
        <div class="section-header">
          <h2>Histórico de Requerimentos</h2>
          <div class="filter-group">
            <select id="filterStatus">
              <option value="all">Todos os Status</option>
              <option value="pendente">Pendente</option>
              <option value="em_processo">Em Processo</option>
              <option value="pronto">Pronto</option>
              <option value="entregue">Entregue</option>
            </select>
          </div>
        </div>

        <div class="search-box"><input type="text" id="searchHistory" placeholder="🔍 Buscar por usuário ou documento..."></div>

        <div class="table-container">
          <table class="data-table" role="table" aria-label="Tabela de histórico">
            <thead>
              <tr>
                <th>ID Req.</th><th>Usuário</th><th>Documento</th><th>Data Solicitação</th><th>Status</th><th>Ações</th>
              </tr>
            </thead>
            <tbody id="historyTableBody">
            </tbody>
          </table>
        </div>
      </section>

      <!-- Seção: Estatísticas -->
      <section id="estatisticas-section" class="content-section" style="display:none;margin-top:18px">
        <div class="section-header"><h2>Estatísticas do Sistema</h2></div>

        <div class="stats-grid">
          <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-info"><h3 id="totalUsers">0</h3><p>Total de Usuários</p></div></div>
          <div class="stat-card"><div class="stat-icon">📄</div><div class="stat-info"><h3 id="totalDocuments">0</h3><p>Tipos de Documentos</p></div></div>
          <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-info"><h3 id="totalPending">0</h3><p>Requerimentos Pendentes</p></div></div>
          <div class="stat-card"><div class="stat-icon">✅</div><div class="stat-info"><h3 id="totalCompleted">0</h3><p>Requerimentos Concluídos</p></div></div>
        </div>

        <div class="chart-container">
          <h3>Documentos Mais Solicitados</h3>
          <div id="topDocumentsChart"></div>
        </div>
      </section>
    </main>
  </div>

  <!-- Modal: Adicionar/Editar Usuário -->
  <div id="userModal" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true">
      <div class="modal-header">
        <h2 id="userModalTitle">Adicionar Usuário</h2>
        <button class="close-modal" onclick="closeModal('userModal')">×</button>
      </div>
      <form id="userForm">
        <input type="hidden" id="editUserId">
        <div class="form-group"><label for="userName">Nome Completo</label><input type="text" id="userName" required></div>
        <div class="form-group"><label for="userEmail">Email</label><input type="email" id="userEmail" required></div>
        <div class="form-group"><label for="userPhone">Telefone</label><input type="tel" id="userPhone" required></div>
        <div class="form-group"><label for="userBirthdate">Data de Nascimento</label><input type="date" id="userBirthdate" required></div>
        <div class="form-group"><label for="userPassword">Senha</label><input type="password" id="userPassword" placeholder="Deixe em branco para não alterar"></div>
        <div class="modal-actions"><button type="button" class="btn-secondary" onclick="closeModal('userModal')">Cancelar</button><button type="submit" class="btn-primary">Salvar</button></div>
      </form>
    </div>
  </div>

  <!-- Modal: Adicionar/Editar Documento -->
  <div id="documentModal" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true">
      <div class="modal-header">
        <h2 id="documentModalTitle">Adicionar Documento</h2>
        <button class="close-modal" onclick="closeModal('documentModal')">×</button>
      </div>
      <form id="documentForm">
        <input type="hidden" id="editDocumentId">
        <div class="form-group"><label for="documentName">Nome do Documento</label><input type="text" id="documentName" required></div>
        <div class="form-group"><label for="documentDescription">Descrição</label><textarea id="documentDescription" rows="4" required></textarea></div>
        <div class="form-group"><label for="documentPrice">Preço (R$)</label><input type="number" id="documentPrice" step="0.01" min="0" required></div>
        <div class="form-group"><label for="documentIcon">Ícone (Emoji)</label><input type="text" id="documentIcon" placeholder="📄" maxlength="2"></div>
        <div class="modal-actions"><button type="button" class="btn-secondary" onclick="closeModal('documentModal')">Cancelar</button><button type="submit" class="btn-primary">Salvar</button></div>
      </form>
    </div>
  </div>

  <!-- Modal: Editar Status do Histórico -->
  <div id="statusModal" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true">
      <div class="modal-header">
        <h2>Atualizar Status do Requerimento</h2>
        <button class="close-modal" onclick="closeModal('statusModal')">×</button>
      </div>
      <form id="statusForm">
        <input type="hidden" id="editHistoryId">
        <div class="form-group">
          <label for="historyStatus">Status</label>
          <select id="historyStatus" required>
            <option value="pendente">⏳ Pendente</option>
            <option value="em_processo">🔄 Em Processo</option>
            <option value="pronto">✅ Pronto</option>
            <option value="entregue">📦 Entregue</option>
          </select>
        </div>
        <div class="form-group"><label for="historyNotes">Observações (Opcional)</label><textarea id="historyNotes" rows="3" placeholder="Adicione observações sobre o status..."></textarea></div>
        <div class="modal-actions"><button type="button" class="btn-secondary" onclick="closeModal('statusModal')">Cancelar</button><button type="submit" class="btn-primary">Atualizar Status</button></div>
      </form>
    </div>
  </div>

  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <!-- JavaScript: todos os handlers e fetchs -->
  <script>
  // proteger execução até DOM carregado
  document.addEventListener('DOMContentLoaded', () => {
    // Simulação de dados em memória (caso backend não esteja disponível)
    let users = [];
    let documents = [];
    let history = [];

    // ELEMENTS
    const adminNameEl = document.getElementById('adminName');
    const logoutBtn = document.getElementById('logoutBtn');
    const navItems = document.querySelectorAll('.nav-item');
    const contentSections = document.querySelectorAll('.content-section');
    const sectionTitle = document.getElementById('sectionTitle');
    const toastEl = document.getElementById('toast');

    // Funções utilitárias
    function showToast(message, type = 'success') {
      toastEl.textContent = message;
      toastEl.className = `toast ${type} show`;
      setTimeout(() => toastEl.classList.remove('show'), 3000);
    }

    function openModal(modalId) {
      const m = document.getElementById(modalId);
      if (m) { m.style.display = 'flex'; m.setAttribute('aria-hidden','false'); }
    }
    function closeModal(modalId) {
      const m = document.getElementById(modalId);
      if (m) { m.style.display = 'none'; m.setAttribute('aria-hidden','true'); }
      if (modalId === 'userModal') document.getElementById('userForm').reset();
      if (modalId === 'documentModal') document.getElementById('documentForm').reset();
      if (modalId === 'statusModal') document.getElementById('statusForm').reset();
    }

    window.onclick = function(event) {
      if (event.target.classList && event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
      }
    };

    // AUTH (simples)
    function checkAuth() {
      try {
        const adminUser = localStorage.getItem('adminUser');
        if (!adminUser) {
          // sem login: redireciona para página de login (se tiver)
          // window.location.href = 'admin-login.html';
          // Para debug local sem login, comentar redirecionamento
          adminNameEl.textContent = 'Admin';
          return;
        }
        const admin = JSON.parse(adminUser);
        adminNameEl.textContent = admin.nome || admin.username || 'Admin';
      } catch (err) {
        console.warn('Erro ao obter auth:', err);
      }
    }

    // NAV
    navItems.forEach(item => {
      item.addEventListener('click', (e) => {
        e.preventDefault();
        navItems.forEach(n => n.classList.remove('active'));
        item.classList.add('active');

        const section = item.getAttribute('data-section');
        contentSections.forEach(sec => sec.style.display = 'none');
        const target = document.getElementById(`${section}-section`);
        if (target) target.style.display = '';
        const titles = {
          'usuarios': 'Gerenciar Usuários',
          'documentos': 'Gerenciar Documentos',
          'historico': 'Histórico de Requerimentos',
          'estatisticas': 'Estatísticas do Sistema'
        };
        sectionTitle.textContent = titles[section] || sectionTitle.textContent;

        if (section === 'usuarios') loadUsers();
        if (section === 'documentos') loadDocuments();
        if (section === 'historico') loadHistory();
        if (section === 'estatisticas') loadStatistics();
      });
    });

    // LOGOUT
    logoutBtn.addEventListener('click', () => {
      if (confirm('Deseja realmente sair?')) {
        localStorage.removeItem('adminUser');
        // Se quiser redirecionar:
        // window.location.href = 'admin-login.html';
        showToast('✔️ Você saiu (simulado)');
      }
    });

    // ---------- USUÁRIOS ----------
    async function loadUsers() {
      // tenta buscar no backend; se falhar, usa dados locais
      try {
        const res = await fetch(`${API_URL}/usuarios.php`);
        if (!res.ok) throw new Error('Resposta não OK');
        const result = await res.json();
        if (result && result.success) {
          users = result.users || [];
        } else {
          showToast('❌ Erro ao carregar usuários (backend)', 'error');
        }
      } catch (err) {
        console.warn('Erro loadUsers:', err);
        // fallback: manter array local (vazio) — simulação
      }
      renderUsers(users);
    }

    function renderUsers(usersList) {
      const tbody = document.getElementById('usersTableBody');
      tbody.innerHTML = '';
      if (!usersList || usersList.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center">Nenhum usuário encontrado</td></tr>';
        return;
      }
      usersList.forEach(user => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${user.id ?? ''}</td>
          <td>${user.nome ?? ''}</td>
          <td>${user.email ?? ''}</td>
          <td>${user.telefone ?? ''}</td>
          <td>${formatDate(user.data_nascimento)}</td>
          <td>
            <button class="btn-edit" onclick="editUser('${String(user.id)}')">✏️ Editar</button>
            <button class="btn-delete" onclick="deleteUser('${String(user.id)}')">🗑️ Excluir</button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    // busca por usuário
    document.getElementById('searchUser').addEventListener('input', (e) => {
      const q = (e.target.value || '').toLowerCase().trim();
      if (!q) return renderUsers(users);
      const filtered = users.filter(u => {
        const id = String(u.id ?? '').toLowerCase();
        const nome = String(u.nome ?? '').toLowerCase();
        return nome.includes(q) || id.includes(q);
      });
      renderUsers(filtered);
    });

    // abrir modal adicionar usuário
    document.getElementById('addUserBtn').addEventListener('click', () => {
      document.getElementById('userModalTitle').textContent = 'Adicionar Usuário';
      document.getElementById('editUserId').value = '';
      document.getElementById('userForm').reset();
      openModal('userModal');
    });

    // editar usuário (exposto globalmente)
    window.editUser = function(userId) {
      const user = users.find(u => String(u.id) === String(userId));
      if (!user) return showToast('Usuário não encontrado', 'error');
      document.getElementById('userModalTitle').textContent = 'Editar Usuário';
      document.getElementById('editUserId').value = user.id;
      document.getElementById('userName').value = user.nome || '';
      document.getElementById('userEmail').value = user.email || '';
      document.getElementById('userPhone').value = user.telefone || '';
      document.getElementById('userBirthdate').value = user.data_nascimento || '';
      document.getElementById('userPassword').value = '';
      openModal('userModal');
    }

    // submeter usuário (create/update)
    document.getElementById('userForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const userId = document.getElementById('editUserId').value;
      const payload = {
        id: userId || `USR${Date.now()}`,
        nome: document.getElementById('userName').value.trim(),
        email: document.getElementById('userEmail').value.trim(),
        telefone: document.getElementById('userPhone').value.trim(),
        data_nascimento: document.getElementById('userBirthdate').value,
        senha: document.getElementById('userPassword').value
      };

      try {
        const url = userId ? `${API_URL}/usuarios.php?action=update` : `${API_URL}/usuarios.php`;
        const method = userId ? 'PUT' : 'POST';
        const res = await fetch(url, {
          method,
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify(payload)
        });
        const result = await res.json();
        if (result && result.success) {
          showToast(`✅ Usuário ${userId ? 'atualizado' : 'adicionado'} com sucesso!`);
          closeModal('userModal');
          loadUsers();
        } else {
          showToast('❌ ' + (result.error || 'Erro ao salvar usuário'), 'error');
        }
      } catch (err) {
        console.error('Erro ao salvar usuário:', err);
        showToast('❌ Erro ao salvar usuário (conexão)', 'error');
      }
    });

    // delete (exposto global)
    window.deleteUser = async function(userId) {
      if (!confirm('Deseja realmente excluir este usuário?')) return;
      try {
        const res = await fetch(`${API_URL}/usuarios.php?action=delete&id=${encodeURIComponent(userId)}`, { method: 'DELETE' });
        const result = await res.json();
        if (result && result.success) {
          showToast('✅ Usuário excluído com sucesso!');
          loadUsers();
        } else {
          showToast('❌ ' + (result.error || 'Erro ao excluir usuário'), 'error');
        }
      } catch (err) {
        console.error('Erro deleteUser:', err);
        showToast('❌ Erro ao excluir usuário (conexão)', 'error');
      }
    }

    // ---------- DOCUMENTOS ----------
    async function loadDocuments() {
      try {
        const res = await fetch(`${API_URL}/documentos.php`);
        if (!res.ok) throw new Error('Resposta não OK');
        const result = await res.json();
        if (result && result.success) {
          documents = result.documentos || [];
        } else {
          showToast('❌ Erro ao carregar documentos (backend)', 'error');
        }
      } catch (err) {
        console.warn('Erro loadDocuments:', err);
      }
      renderDocuments(documents);
    }

    function renderDocuments(docsList) {
      const grid = document.getElementById('documentsGrid');
      grid.innerHTML = '';
      if (!docsList || docsList.length === 0) {
        grid.innerHTML = '<p style="text-align:center;width:100%;">Nenhum documento cadastrado</p>'; return;
      }
      docsList.forEach(doc => {
        const card = document.createElement('div');
        card.className = 'document-card';
        card.innerHTML = `
          <div class="doc-icon">${doc.icone || '📄'}</div>
          <h3>${doc.nome || ''}</h3>
          <p>${doc.descricao || ''}</p>
          <div class="doc-price">R$ ${isFinite(doc.preco) ? parseFloat(doc.preco).toFixed(2) : (doc.preco || '0.00')}</div>
          <div class="doc-actions">
            <button class="btn-edit" onclick="editDocument('${String(doc.id)}')">✏️ Editar</button>
            <button class="btn-delete" onclick="deleteDocument('${String(doc.id)}')">🗑️ Excluir</button>
          </div>
        `;
        grid.appendChild(card);
      });
    }

    document.getElementById('addDocumentBtn').addEventListener('click', () => {
      document.getElementById('documentModalTitle').textContent = 'Adicionar Documento';
      document.getElementById('editDocumentId').value = '';
      document.getElementById('documentForm').reset();
      openModal('documentModal');
    });

    window.editDocument = function(docId) {
      const doc = documents.find(d => String(d.id) === String(docId));
      if (!doc) return showToast('Documento não encontrado', 'error');
      document.getElementById('documentModalTitle').textContent = 'Editar Documento';
      document.getElementById('editDocumentId').value = doc.id;
      document.getElementById('documentName').value = doc.nome || '';
      document.getElementById('documentDescription').value = doc.descricao || '';
      document.getElementById('documentPrice').value = doc.preco || '';
      document.getElementById('documentIcon').value = doc.icone || '';
      openModal('documentModal');
    }

    document.getElementById('documentForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const docId = document.getElementById('editDocumentId').value;
      const docData = {
        id: docId || `DOC${Date.now()}`,
        nome: document.getElementById('documentName').value.trim(),
        descricao: document.getElementById('documentDescription').value.trim(),
        preco: document.getElementById('documentPrice').value,
        icone: document.getElementById('documentIcon').value || '📄'
      };
      try {
        const url = docId ? `${API_URL}/documentos.php?action=update` : `${API_URL}/documentos.php`;
        const method = docId ? 'PUT' : 'POST';
        const res = await fetch(url, { method, headers: {'Content-Type':'application/json'}, body: JSON.stringify(docData) });
        const result = await res.json();
        if (result && result.success) {
          showToast(`✅ Documento ${docId ? 'atualizado' : 'adicionado'} com sucesso!`);
          closeModal('documentModal'); loadDocuments();
        } else {
          showToast('❌ ' + (result.error || 'Erro ao salvar documento'), 'error');
        }
      } catch (err) {
        console.error('Erro documentForm:', err);
        showToast('❌ Erro ao salvar documento (conexão)', 'error');
      }
    });

    window.deleteDocument = async function(docId) {
      if (!confirm('Deseja realmente excluir este documento?')) return;
      try {
        const res = await fetch(`${API_URL}/documentos.php?action=delete&id=${encodeURIComponent(docId)}`, { method: 'DELETE' });
        const result = await res.json();
        if (result && result.success) {
          showToast('✅ Documento excluído com sucesso!'); loadDocuments();
        } else {
          showToast('❌ ' + (result.error || 'Erro ao excluir documento'), 'error');
        }
      } catch (err) {
        console.error('Erro deleteDocument:', err);
        showToast('❌ Erro ao excluir documento (conexão)', 'error');
      }
    }

    // ---------- HISTÓRICO ----------
    async function loadHistory() {
      try {
        const res = await fetch(`${API_URL}/historico.php`);
        if (!res.ok) throw new Error('Resposta não OK');
        const result = await res.json();
        if (result && result.success) history = result.historico || [];
        else showToast('❌ Erro ao carregar histórico (backend)', 'error');
      } catch (err) {
        console.warn('Erro loadHistory:', err);
      }
      renderHistory(history);
    }

    function renderHistory(historyList) {
      const tbody = document.getElementById('historyTableBody');
      tbody.innerHTML = '';
      if (!historyList || historyList.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center">Nenhum requerimento encontrado</td></tr>'; return;
      }
      historyList.forEach(item => {
        const statusClass = getStatusClass(item.status);
        const statusText = getStatusText(item.status);
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${item.id ?? ''}</td>
          <td>${item.usuario_nome ?? item.usuario_id ?? ''}</td>
          <td>${item.documento_nome ?? item.documento_id ?? ''}</td>
          <td>${formatDateTime(item.data_solicitacao)}</td>
          <td><span class="status-badge ${statusClass}">${statusText}</span></td>
          <td><button class="btn-edit" onclick="editStatus('${String(item.id)}')">✏️ Editar Status</button></td>
        `;
        tbody.appendChild(tr);
      });
    }

    document.getElementById('filterStatus').addEventListener('change', (e) => {
      const status = e.target.value;
      if (status === 'all') renderHistory(history);
      else renderHistory(history.filter(it => it.status === status));
    });

    document.getElementById('searchHistory').addEventListener('input', (e) => {
      const q = (e.target.value || '').toLowerCase().trim();
      if (!q) return renderHistory(history);
      const filtered = history.filter(item => {
        const uname = String(item.usuario_nome || item.usuario_id || '').toLowerCase();
        const dname = String(item.documento_nome || item.documento_id || '').toLowerCase();
        const id = String(item.id || '').toLowerCase();
        return uname.includes(q) || dname.includes(q) || id.includes(q);
      });
      renderHistory(filtered);
    });

    window.editStatus = function(historyId) {
      const item = history.find(h => String(h.id) === String(historyId));
      if (!item) return showToast('Requerimento não encontrado', 'error');
      document.getElementById('editHistoryId').value = item.id;
      document.getElementById('historyStatus').value = item.status || 'pendente';
      document.getElementById('historyNotes').value = item.observacoes || '';
      openModal('statusModal');
    }

    document.getElementById('statusForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const historyId = document.getElementById('editHistoryId').value;
      const statusData = { id: historyId, status: document.getElementById('historyStatus').value, observacoes: document.getElementById('historyNotes').value };
      try {
        const res = await fetch(`${API_URL}/historico.php?action=updateStatus`, {
          method: 'PUT',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify(statusData)
        });
        const result = await res.json();
        if (result && result.success) {
          showToast('✅ Status atualizado com sucesso!'); closeModal('statusModal'); loadHistory();
        } else showToast('❌ ' + (result.error || 'Erro ao atualizar status'), 'error');
      } catch (err) {
        console.error('Erro statusForm:', err); showToast('❌ Erro ao atualizar status (conexão)', 'error');
      }
    });

    // ---------- ESTATÍSTICAS ----------
    async function loadStatistics() {
      try {
        const res = await fetch(`${API_URL}/estatisticas.php`);
        if (!res.ok) throw new Error('Resposta não OK');
        const result = await res.json();
        if (result && result.success) {
          const stats = result.estatisticas || {};
          document.getElementById('totalUsers').textContent = stats.total_usuarios ?? 0;
          document.getElementById('totalDocuments').textContent = stats.total_documentos ?? 0;
          document.getElementById('totalPending').textContent = stats.total_pendentes ?? 0;
          document.getElementById('totalCompleted').textContent = stats.total_concluidos ?? 0;
          renderTopDocumentsChart(stats.documentos_mais_solicitados || []);
        } else showToast('❌ Erro ao carregar estatísticas (backend)', 'error');
      } catch (err) {
        console.warn('Erro loadStatistics:', err);
      }
    }

    function renderTopDocumentsChart(topDocs) {
      const container = document.getElementById('topDocumentsChart');
      container.innerHTML = '';
      if (!topDocs || topDocs.length === 0) { container.innerHTML = '<p style="text-align:center">Nenhum documento solicitado ainda</p>'; return; }
      const maxCount = Math.max(...topDocs.map(d => Number(d.total) || 0));
      topDocs.forEach(doc => {
        const total = Number(doc.total) || 0;
        const percentage = maxCount === 0 ? 0 : (total / maxCount) * 100;
        const barContainer = document.createElement('div');
        barContainer.className = 'chart-bar-container';
        barContainer.style.marginBottom = '8px';
        barContainer.innerHTML = `
          <div class="chart-label" style="margin-bottom:6px">${doc.documento_nome}</div>
          <div class="chart-bar-wrapper">
            <div class="chart-bar" style="width:${percentage}%"></div>
            <span class="chart-value">${total}</span>
          </div>
        `;
        container.appendChild(barContainer);
      });
    }

    // helpers de data
    function formatDate(dateString) {
      if (!dateString) return '-';
      const d = new Date(dateString);
      if (isNaN(d)) return dateString;
      return d.toLocaleDateString('pt-BR');
    }
    function formatDateTime(dateString) {
      if (!dateString) return '-';
      const d = new Date(dateString);
      if (isNaN(d)) return dateString;
      return d.toLocaleString('pt-BR');
    }
    function getStatusClass(status) {
      return { 'pendente':'status-pending','em_processo':'status-process','pronto':'status-ready','entregue':'status-delivered' }[status] || 'status-pending';
    }
    function getStatusText(status) {
      return { 'pendente':'⏳ Pendente','em_processo':'🔄 Em Processo','pronto':'✅ Pronto','entregue':'📦 Entregue' }[status] || status;
    }

    // inicialização básica
    checkAuth();
    // carrega a seção ativa (usuários por padrão)
    loadUsers();

    // disponibilizar algumas funções ao escopo global (para onclick inline)
    window.openModal = openModal;
    window.closeModal = closeModal;
    window.loadUsers = loadUsers;
    window.loadDocuments = loadDocuments;
    window.loadHistory = loadHistory;
    window.loadStatistics = loadStatistics;

  }); // DOMContentLoaded
  </script>

</body>
</html>
