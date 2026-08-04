function confirmDelete(id) {
  if (confirm('Delete this expense?')) {
    window.location.href = 'delete_expense.php?id=' + encodeURIComponent(id);
  }
}

function showEditForm(id, title, amount, category, date, note) {
  const form = document.getElementById('edit-form');
  if (!form) return;
  form.style.display = 'block';
  form.querySelector('[name="id"]').value = id;
  form.querySelector('[name="title"]').value = title;
  form.querySelector('[name="amount"]').value = amount;
  form.querySelector('[name="category"]').value = category;
  form.querySelector('[name="date"]').value = date;
  form.querySelector('[name="note"]').value = note;
  window.scrollTo({ top: form.offsetTop - 20, behavior: 'smooth' });
}
