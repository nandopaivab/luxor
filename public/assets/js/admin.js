/**
 * LUXOR ADMIN & CRM — Scripts de Interação (Kanban Drag & Drop + UI)
 */
(function () {
  'use strict';

  // Toggle sidebar mobile
  const sidebarToggle = document.getElementById('adminSidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
    });
  }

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
