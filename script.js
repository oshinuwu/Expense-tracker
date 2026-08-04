function confirmDelete(id) {
  if (confirm('Delete this expense?')) {
    window.location.href = 'delete_expense.php?id=' + encodeURIComponent(id);
  }
}

function showEditForm(id, title, amount, category, date, note) {
  const container = document.getElementById('edit-form');
  if (!container) return;
  container.style.display = 'block';
  const form = container.querySelector('form');
  if (!form) return;

  form.querySelector('[name="id"]').value = id;
  form.querySelector('[name="title"]').value = title;
  form.querySelector('[name="amount"]').value = amount;
  form.querySelector('[name="category"]').value = category || 'Other';
  form.querySelector('[name="date"]').value = date;
  form.querySelector('[name="note"]').value = note || '';

  window.scrollTo({ top: container.offsetTop - 20, behavior: 'smooth' });
}

function hideEditForm() {
  const container = document.getElementById('edit-form');
  if (container) {
    container.style.display = 'none';
  }
}
