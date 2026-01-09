window.openEdit = (id, categoryId) => {
    const title = prompt('Nuevo título');
    if (!title) return;

    fetch(`/ajax/movies/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            title: title,
            category_id: categoryId 
        })
    })
    .then(r => r.json())
    .then(() => location.reload())
    .catch(() => alert('Error al actualizar'));
}
