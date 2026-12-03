// External JavaScript library: Bootstrap (modals, navbar collapse, alerts)
import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

// Fill the delete confirmation modal with data of the clicked conference
const deleteModal = document.getElementById('deleteModal');

if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;

        deleteModal.querySelector('form').action = trigger.dataset.action;
        deleteModal.querySelector('.js-conference-title').textContent = trigger.dataset.title;
    });
}
