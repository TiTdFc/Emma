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

class FrameWrapper {
    constructor(element) {
        this.element = element;
        this.frame = element.querySelector('iframe');
        this.loadingIndicator = element.querySelector('.js-loading-indicator');

        this.frame.addEventListener('load',  () => {
            this.loadingIndicator.classList.add('d-none');
            this.frame.classList.remove('d-none');
        });
    }

    reload() {
        this.loadingIndicator.classList.remove('d-none');
        this.frame.classList.add('d-none');

        this.frame.contentWindow.location.reload(true);
    }
}

class GoalValue {
    constructor(element) {
        this.element = element;
        this.initialValue = element.dataset.value;
        this.value = element.dataset.value;
    }

    setValue(value) {
        this.value = value;
        this.element.textContent = value;
        this.element.dataset.value = value;
    }

    getValue() {
        return this.value;
    }

    reset() {
        this.setValue(this.initialValue);
    }

    commit() {
        this.initialValue = this.value;
    }

    on(event, callback) {
        $(this.element).on(event, callback);
    }
}

class LoadingButton {
    constructor(element, disableOnLoad) {
        this.$element = $(element);
        this.$loader = this.$element.find('.js-loader');
        this.loading = false;

        if (disableOnLoad === undefined) {
            disableOnLoad = true;
        }
        this.disableOnLoad = disableOnLoad;
    }

    startLoading() {
        this.loading = true;
        this.$loader.removeClass('d-none');

        if (this.disableOnLoad) {
            this.$element.attr('disabled', 'true');
        } else {
            this.$element.addClass('disabled');
        }
    }

    stopLoading() {
        this.loading = false;
        this.$loader.addClass('d-none');

        if (this.disableOnLoad) {
            this.$element.removeAttr('disabled');
        } else {
            this.$element.removeClass('disabled');
        }
    }

    on(event, callback) {
        this.$element.on(event, callback);
    }
}

class Keypad {
    constructor(element) {
        this.element = element;
        this.$element = $(element);
        this.valueAsString = '';
        this.$input = $('.js-keypad-input-control');

        this.$element.find('.number-pad-item[data-value]').on('click', (event) => {
            const value = event.currentTarget.dataset.value;

            let newValue = '';

            if (value === 'clear') {
                newValue = '';
            } else if (value === 'backspace') {
                newValue = this.valueAsString.substr(0, this.valueAsString.length - 1);
            } else {
                if (this.valueAsString === '0') {
                    newValue = value;
                } else {
                    newValue = this.valueAsString + value;
                }
            }

            this.setInput(newValue);
        });
    }

    setInput(value) {
        this.valueAsString = value;
        this.$input.html(value);
        this.$input[0].dataset.value = value;
        this.$input.trigger('change');

        if (this.onChange) {
            this.onChange(value);
        }
    }

    clearInput() {
        this.setInput('');
    }

    open(data) {
        this.data = data;

        let initialValue = '';
        if (data.value) {
            initialValue = data.value;
        }

        this.setInput(initialValue);

        this.$element.modal('show');
    }

    close() {
        this.$element.modal('hide');
    }
}

class HealthGoalUpdater {
    constructor(element) {
        this.$element = $(element);
        this.$input = this.$element.find('[data-health-goal-update=input]');
        this.initialValue = this.getValue();
        this.saveButton = new LoadingButton(this.$element.find('[data-health-goal-update=save]'));

        this.healthTrackType = element.dataset.healthTrackTypeValue;
        this.url = element.dataset.healthGoalUpdateUrlValue;

        this.saveButton.on('click', () => {
            this.save(this.getValue());
        })
    }

    getValue() {
        return this.$input[0].dataset.value;
    }

    close() {
        this.$element.modal('hide');
    }

    save(value) {
        if (this.initialValue == value) {
            this.close();
            return;
        }

        if (this.saveButton.loading) {
            return;
        }

        this.saveButton.startLoading();

        this.initialValue = value;

        $.ajax({
            type: "POST",
            url: this.url,
            contentType: 'application/json',
            data: JSON.stringify({ value, healthTrackType: this.healthTrackType }),
            success: (res, data) => {
                this.saveButton.stopLoading();
                this.close();

                if (this.onSaveSuccess) {
                    this.onSaveSuccess();
                }
            },
            dataType: 'json'
        });
    }
}

class HealthReportUpdater {
    constructor() {
        const graphFrame = new FrameWrapper(document.getElementById('frame-container'));
        const goalInput = new GoalValue(document.getElementById('goalInput'));
        const keypadModal = new Keypad(document.getElementById('keypad'));
        const healthGoalUpdater = new HealthGoalUpdater(document.getElementById('healthTrackingGoalModal'));

        healthGoalUpdater.onSaveSuccess = () => {
            goalInput.commit();
            graphFrame.reload();
        }

        $('.js-keypad-modal-save').on('click', () => {
            goalInput.setValue(keypadModal.valueAsString);
            keypadModal.close();
            $("#healthTrackingGoalModal").removeClass('d-none');
        });

        $('.js-keypad-modal-cancel').on('click', () => {
            keypadModal.close();
            $("#healthTrackingGoalModal").removeClass('d-none');
        });

        $('#healthTrackingGoalModal .js-cancel').on('click', () => {
            goalInput.reset();
            healthGoalUpdater.close();
        })

        goalInput.on('click', (event) => {
            const value = goalInput.getValue();
            $("#healthTrackingGoalModal").addClass('d-none');
            keypadModal.open({value});
        });
    }
}