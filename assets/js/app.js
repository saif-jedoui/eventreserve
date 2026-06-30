/**
 * EventReserve — interactions front-end
 * Réservation et annulation en AJAX (sans rechargement de page).
 */

document.addEventListener('DOMContentLoaded', () => {
  initReservationForm();
  initCancelButtons();
  initSearchFilter();
});

/** Gère le formulaire de réservation sur la page détail d'un événement */
function initReservationForm() {
  const form = document.getElementById('reserve-form');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Réservation en cours...';

    const formData = new FormData(form);

    try {
      const response = await fetch('reserve.php', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const data = await response.json();

      showMessage(data.success ? 'success' : 'error', data.message);

      if (data.success) {
        // Met à jour l'affichage des places restantes sans recharger la page
        const seatsEl = document.getElementById('seats-left-value');
        if (seatsEl && typeof data.seats_left !== 'undefined') {
          seatsEl.textContent = data.seats_left;
        }
        submitBtn.textContent = 'Réservé ✓';
        setTimeout(() => window.location.reload(), 1200);
      } else {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
    } catch (err) {
      showMessage('error', 'Connexion impossible. Réessaie.');
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;
    }
  });
}

/** Gère les boutons "Annuler" sur le tableau de bord visiteur */
function initCancelButtons() {
  document.querySelectorAll('.cancel-reservation').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (!confirm('Annuler cette réservation ?')) return;

      const eventId = btn.dataset.eventId;
      const csrf = btn.dataset.csrf;

      try {
        const response = await fetch('cancel_reservation.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `event_id=${encodeURIComponent(eventId)}&csrf_token=${encodeURIComponent(csrf)}`,
        });
        const data = await response.json();
        if (data.success) {
          const row = btn.closest('tr');
          if (row) row.remove();
        } else {
          alert(data.message);
        }
      } catch (err) {
        alert('Connexion impossible. Réessaie.');
      }
    });
  });
}

/** Filtre les événements affichés en direct pendant la frappe */
function initSearchFilter() {
  const input = document.getElementById('event-search');
  if (!input) return;

  const cards = Array.from(document.querySelectorAll('.ticket'));

  input.addEventListener('input', () => {
    const query = input.value.trim().toLowerCase();
    let visibleCount = 0;

    cards.forEach((card) => {
      const haystack = card.dataset.search || '';
      const match = haystack.includes(query);
      card.style.display = match ? '' : 'none';
      if (match) visibleCount++;
    });

    const countEl = document.getElementById('events-count');
    if (countEl) countEl.textContent = visibleCount;

    const emptyState = document.getElementById('no-results');
    if (emptyState) emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
  });
}

/** Affiche un message flash temporaire au-dessus du formulaire */
function showMessage(type, message) {
  const container = document.getElementById('reserve-message');
  if (!container) return;
  container.className = `alert alert-${type}`;
  container.textContent = message;
  container.style.display = 'block';
}
