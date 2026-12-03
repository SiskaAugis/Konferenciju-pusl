import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const deleteModal = document.getElementById('deleteModal');

if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;

        deleteModal.querySelector('form').action = trigger.dataset.action;
        deleteModal.querySelector('.js-conference-title').textContent = trigger.dataset.title;
    });
}
