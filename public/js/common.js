class Modal {
    constructor(element) {
        this.element = element;
    }

    open() {
        document.body.classList.add('app-modal-open');
        this.element.classList.add('open');


        $(this.element).find('[data-modal-close]').on('click', (event) => {
            const value = event.currentTarget.dataset.value;

            this.close(value);
        });

        // TODO set event listeners on certain classes
        // when we close, call a callback with the element that did the closing.
    }

    close(data) {
        this.element.classList.remove('open');
        document.body.classList.remove('app-modal-open');

        if (this.closeCallback) {
            this.closeCallback(data);
        }
    }
}