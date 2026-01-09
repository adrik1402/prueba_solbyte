document.addEventListener('DOMContentLoaded', function () {

    const adminForm = document.getElementById('adminUserForm');
    if (!adminForm) return;

    adminForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const form = e.target;
        const data = new FormData(form);
        const messageDiv = document.getElementById('message');
        messageDiv.innerHTML = '';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: data
        })
        .then(async response => {
            const json = await response.json();

            if (!response.ok) {
                throw json;
            }

            return json;
        })
        .then(json => {
            messageDiv.innerHTML = `<div class="bg-green-200 text-green-800 p-2 rounded mb-4">${json.message}</div>`;
            form.reset();
        })
        .catch(err => {
            if (err.errors) {
                let html = '';
                Object.values(err.errors).forEach(arr => {
                    arr.forEach(msg => html += `<div>${msg}</div>`);
                });
                messageDiv.innerHTML = `<div class="bg-red-200 text-red-800 p-2 rounded mb-4">${html}</div>`;
            } 
            else if (err.message) {
                messageDiv.innerHTML = `<div class="bg-red-200 text-red-800 p-2 rounded mb-4">${err.message}</div>`;
            } 
            else {
                messageDiv.innerHTML = `<div class="bg-red-200 text-red-800 p-2 rounded mb-4">Error al procesar la petición.</div>`;
            }
        });
    });

});
