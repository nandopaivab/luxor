/**
 * LUXOR ADMIN & CRM — Scripts de Interação (Kanban Drag & Drop + UI)
 */
(function () {
  'use strict';

  // Registra Service Worker PWA
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js').catch(function () {});
    });
  }

  // Toggle sidebar mobile + Tab Bar + Backdrop
  const sidebarToggle = document.getElementById('adminSidebarToggle');
  const tabbarMenuBtn = document.getElementById('adminTabbarMenuBtn');
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('adminSidebarBackdrop');

  function toggleSidebar() {
    if (!sidebar) return;
    const isOpen = sidebar.classList.toggle('open');
    if (backdrop) backdrop.classList.toggle('show', isOpen);
  }

  if (sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);
  if (tabbarMenuBtn) tabbarMenuBtn.addEventListener('click', toggleSidebar);
  if (backdrop) backdrop.addEventListener('click', toggleSidebar);

  // Dica de instalação PWA no Safari do iPhone (quando ainda não instalado)
  const iosHint = document.getElementById('iosInstallHint');
  const dismissIosHint = document.getElementById('dismissIosHint');
  const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
  const isStandalone = window.navigator.standalone === true || window.matchMedia('(display-mode: standalone)').matches;
  if (iosHint && isIos && !isStandalone) {
    let dismissed = false;
    try { dismissed = localStorage.getItem('luxor_ios_hint_v1') === '1'; } catch (e) {}
    if (!dismissed) {
      iosHint.classList.remove('d-none');
      iosHint.classList.add('d-flex');
    }
  }
  if (dismissIosHint && iosHint) {
    dismissIosHint.addEventListener('click', function () {
      iosHint.classList.add('d-none');
      iosHint.classList.remove('d-flex');
      try { localStorage.setItem('luxor_ios_hint_v1', '1'); } catch (e) {}
    });
  }

  // Seletor rápido de etapa no Kanban Mobile (iPhone Touch)
  document.querySelectorAll('.kanban-mobile-stage').forEach(function (sel) {
    sel.addEventListener('change', async function () {
      const leadId = sel.getAttribute('data-lead-id');
      const newStatusId = parseInt(sel.value, 10);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
      if (!leadId || !newStatusId) return;

      try {
        const res = await fetch('/admin/crm/leads/' + encodeURIComponent(leadId) + '/stage', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ status_id: newStatusId })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) throw new Error(data.message || 'Erro ao mover lead.');
        showAdminToast('Etapa atualizada! Recarregando funil...');
        setTimeout(function () { window.location.reload(); }, 650);
      } catch (err) {
        alert(err.message || 'Não foi possível atualizar a etapa.');
      }
    });
  });

  // Kanban Drag-and-Drop com persistência AJAX + CSRF
  const kanbanBoard = document.getElementById('luxorKanbanBoard');
  if (kanbanBoard) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let draggedCard = null;

    kanbanBoard.querySelectorAll('.kanban-card').forEach(function (card) {
      card.addEventListener('dragstart', function () {
        draggedCard = card;
        card.classList.add('dragging');
      });
      card.addEventListener('dragend', function () {
        card.classList.remove('dragging');
        draggedCard = null;
      });
    });

    kanbanBoard.querySelectorAll('.kanban-column-body').forEach(function (colBody) {
      colBody.addEventListener('dragover', function (e) {
        e.preventDefault();
        colBody.classList.add('drag-over');
      });
      colBody.addEventListener('dragleave', function () {
        colBody.classList.remove('drag-over');
      });
      colBody.addEventListener('drop', async function (e) {
        e.preventDefault();
        colBody.classList.remove('drag-over');
        if (!draggedCard) return;

        const leadId = draggedCard.getAttribute('data-lead-id');
        const newStatusId = colBody.getAttribute('data-status-id');
        const oldColumn = draggedCard.closest('.kanban-column-body');

        if (!leadId || !newStatusId || oldColumn === colBody) return;

        colBody.prepend(draggedCard);
        updateColumnCounts();

        try {
          const res = await fetch('/admin/crm/leads/' + encodeURIComponent(leadId) + '/stage', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status_id: parseInt(newStatusId, 10) })
          });
          const data = await res.json();
          if (!res.ok || !data.ok) {
            throw new Error(data.message || 'Erro ao mover lead.');
          }
          draggedCard.classList.remove('unattended');
          showAdminToast('Lead #' + leadId + ' atualizado para nova etapa.');
        } catch (err) {
          if (oldColumn) oldColumn.prepend(draggedCard);
          updateColumnCounts();
          alert(err.message || 'Não foi possível atualizar a etapa do lead.');
        }
      });
    });

    function updateColumnCounts() {
      kanbanBoard.querySelectorAll('.kanban-column').forEach(function (col) {
        const count = col.querySelectorAll('.kanban-card').length;
        const badge = col.querySelector('.kanban-count');
        if (badge) badge.textContent = String(count);
      });
    }
  }

  function showAdminToast(message) {
    const el = document.createElement('div');
    el.className = 'position-fixed bottom-0 end-0 m-3 alert alert-success shadow py-2 px-3 small';
    el.style.zIndex = '2000';
    el.textContent = message;
    document.body.appendChild(el);
    setTimeout(function () {
      el.remove();
    }, 2800);
  }
})();
