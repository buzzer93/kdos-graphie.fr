import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['input', 'label'];

    select() {
        this.inputTarget.click();
    }

    update() {
        const file = this.inputTarget.files[0];
        this.labelTarget.textContent = file ? file.name : 'Aucun fichier sélectionné';
    }
}
