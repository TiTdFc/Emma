function createInteraction(elementId, interaction, token, type) {
    const data = {
        elementId,
        interaction,
        token,
        type
    };

    $.post(`/json/interaction`,
        JSON.stringify(data),
        (data, status) => {
        }, 'json');
}

function createTapInteraction(elementId, token, type) {
    createInteraction(elementId, 'tap', token, type);
}

function createPresentationInteraction(elementId, token, type) {
    createInteraction(elementId, 'present', token, type);
}

function setUpInteractionListener(element) {
    const dataset = element.dataset;
    if (dataset.interactionListening === 'true') {
        return;
    }

    dataset.interactionListening = 'true';
    const listenEvent = dataset.event || 'click';

    $(element).on(listenEvent, (event) => {
        createInteraction(dataset.element, dataset.interaction || 'tap', dataset.token || '', dataset.type || '');
    })
}

function setUpInteractionListeners() {
    $('[data-controller=interaction]').each((index, element) => {
        setUpInteractionListener(element);
    })

    $('[data-controller-2=interaction]').each((index, element) => {
        setUpInteractionListener(element);
    })
}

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

class FrameWrapper {
    constructor(element) {
        this.element = element;
        this.frame = element.querySelector('iframe');
        this.loadingIndicator = element.querySelector('.js-loading-indicator');

        this.frame.addEventListener('load',  () => {
            this.loadingIndicator.classList.remove('d-flex');
            this.loadingIndicator.classList.add('d-none');
            this.frame.classList.remove('d-none');
        });
    }

    reload() {
        this.loadingIndicator.classList.remove('d-none');
        this.loadingIndicator.classList.add('d-flex');
        this.frame.classList.add('d-none');

        this.frame.contentWindow.location.reload(true);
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

    setText(value) {
        this.$element.find('.js-action-text').text(value);

        return this;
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

    off(event) {
        this.$element.off(event);
    }

    setDisabled(value) {
        this.$element.attr('disabled', value);
    }
}

/**
 * JsLoadingButton sets a bootstrap spinner as the center content.
 * The button is disabled while loading.
 */
class JsLoadingButton {
    /**
     *
     * @param element {HTMLElement}
     */
    constructor(element) {
        this.element = element;
        this.loading = false;

        this.element.addEventListener('click', () => {
            this.startLoading();
        })
    }

    startLoading() {
        if (this.loading) {
            return;
        }

        this.loading = true;
        this.element.setAttribute('disabled', true);

        // Force the width, so the button doesn't shrink when replacing the html
        this.element.style.width = this.element.offsetWidth + 'px';

        const spinnerHtml = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
        this.element.innerHTML = spinnerHtml;
    }
}

class Keypad {
    constructor(element) {
        this.element = element;
        this.$element = $(element);
        this.valueAsString = '';
        this.$input = $('.js-keypad-input-control');
        this.onChange = () => {};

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
        this.onChange(value);
    }

    clearInput() {
        this.setInput('');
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

class Timeline {
    constructor(element, width) {
        this.width = width;
        this.element = element;
        this.repeatHandle = 0;
        this.yScale = 2.0;
        this.tapElement = element.dataset.tapElement;

        $(element).on('click', (event) => {
            this.onCanvasClick(event);
        });

        // values of each item on the graph
        this.labels = [
            "12:00 AM",
            "1:00 AM",
            "2:00 AM",
            "3:00 AM",
            "4:00 AM",
            "5:00 AM",
            "6:00 AM",
            "7:00 AM",
            "8:00 AM",
            "9:00 AM",
            "10:00 AM",
            "11:00 AM",
            "12:00 PM",
            "1:00 PM",
            "2:00 PM",
            "3:00 PM",
            "4:00 PM",
            "5:00 PM",
            "6:00 PM",
            "7:00 PM",
            "8:00 PM",
            "9:00 PM",
            "10:00 PM",
            "11:00 PM"
        ];

        this.months = [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"
        ];

        this.days = [
            "Sunday",
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday"
        ];

        this.events = [];
    }

    renderTimeline(context, secondsX, topMargin,  timeline, canvas)
    {
        context.fillStyle = "#00FF00FF"; // green time line
        context.fillRect(0, timeline + topMargin - 2, canvas.width, 1.5);
    }

    /**
     * @param c {CanvasRenderingContext2D}
     * @param text {string}
     * @param x {number}
     * @param y {number} the y position
     * @param z {number} the seconds y position, z - y = height of box
     * @param w {number} width
     * @param r {number}
     */
    renderEvent(c, text, x, y, z, w, r)
    {
        let h = z - y;
        c.beginPath();
        c.strokeStyle = "#000000FF";
        c.fillStyle = "#FF8000";
        c.lineWidth = 3;
        c.moveTo(x + r, y);
        c.lineTo(x + w - r, y);
        c.quadraticCurveTo(x + w, y, x + w, y + r);
        c.lineTo( x + w, y + h - r);
        c.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        c.lineTo( x + r, y + h);
        c.quadraticCurveTo(x, y + h, x, y + h - r);
        c.lineTo(x, y + r);
        c.quadraticCurveTo(x, y, x + r, y);
        c.fill();
        c.stroke();
        c.closePath();

        c.beginPath();
        c.font = "bolder 24px Helvetica";
        c.textBaseline = "middle";
        c.fillStyle = "#000000FF"; // black text
        c.fillText(text, x + r, y + r + 3);
        c.fill();
        c.closePath();
    }

    renderClock(timeline, seconds)
    {
        const canvas = this.element;
        const context = canvas.getContext("2d");
        let y = 0;

        let xScale = 1.0; //(canvas.width) / 60;
        let yScale = this.yScale;
        // sections = itemValue.length;
        let slots = this.labels.length;
        let rowSize = 60 * yScale;
        let topMargin = 12;

        canvas.height = (rowSize * slots) + topMargin;
        canvas.width = this.width;
        context.fillStyle = "#000000";

        let secondsX = seconds * xScale;

        context.font = "bolder 24px Helvetica";
        context.textBaseline = "middle";
        context.fillStyle = "#000000FF"; // black text

        // draw lines in the background
        for (let count = 0; count < slots; count++)
        {
            context.beginPath();
            context.strokeStyle = "#000000FF"; // background black lines

            y = topMargin + (rowSize * count);

            // "adjusted y" - move y to nearest 0.5 boundary to keep lines crisp:
            let ty = ((y * 10) - 10);
            let ay = (ty - (ty % 10) + 5) / 10;
            let labelText = this.labels[count];
            let labelWidth = context.measureText(labelText).width + 1;

            context.fillText(labelText, 0, y);
            context.moveTo(labelWidth, ay);
            context.lineTo(canvas.width, ay);

            context.stroke();
            context.closePath();

            // draw quarter hour lines:
            context.beginPath();
            context.strokeStyle = "#DFDFDFFF"; // background light gray lines
            for (let quarter = 0; quarter < 3; quarter++)
            {
                ay += 15 * yScale;

                context.moveTo(0, ay);
                context.lineTo(canvas.width, ay);
            }
            context.stroke();
            context.closePath();
        }

        let largestLabelText = "12:00 PM";
        let largestLabelWidth = context.measureText(largestLabelText).width + 1;

        // render events:
        for(let event of this.events) {
            let title = event.taskTitle;
            if (event.healthTrackType === "meds") {
                title += " Medications";
            }
            this.renderEvent(
                context,
                title,
                largestLabelWidth + 3,
                topMargin + parseFloat(event.startMinutesFromMidnight) * yScale,
                topMargin + parseFloat(event.endMinutesFromMidnight) * yScale,
                (canvas.width - largestLabelWidth - 6),
                12
            );
        }

        this.renderTimeline(context, secondsX, topMargin,  timeline, canvas);
    }

    isHit(y, start, end) {
        return (y >= start) && (y <= end);
    }

    display_ct()
    {
        let timeline = 0;

        let x = new Date();

        let hours = x.getHours();

        timeline += hours * 60;

        let minutes = x.getMinutes();

        timeline += minutes;

        let seconds = x.getSeconds();

        // draw the clock area:
        this.renderClock(timeline, seconds);
    }

    onCanvasClick(event) {
        for(const e of this.events) {
            // offsetY is used because that is relative to the canvas node
            // so the top of the canvas node will be 0
            // 12px is about how far from the top 12:00 AM starts.
            const yTop = parseInt(e.startMinutesFromMidnight) * this.yScale + 12;
            const yBottom = parseInt(e.endMinutesFromMidnight) * this.yScale + 12;
            if (this.isHit(event.offsetY,  yTop, yBottom))
            {
                createTapInteraction(this.tapElement);
                if (this.onEventClick) {
                    this.onEventClick(e);
                }

                return;
            }
        }
    }

    start() {
        this.display_ct();

        this.repeatHandle = window.setInterval(() => {
            this.display_ct();
        }, 10000)

        // scroll to timeline:
        let topMargin = 12;
        let x = new Date();
        let hours = x.getHours();
        let minutes = x.getMinutes();
        let timeline = 0;
        timeline += hours * 60;
        timeline += minutes;
        timeline += topMargin;
        timeline += window.innerHeight / 2;
        window.scrollTo(0, timeline);
    }
}

class BackLinkStorage {
    constructor(element) {
        this.element = element;
        this.key = element.dataset.key;
        this.backUrl = element.dataset.backUrl;
        this.queryParams = element.dataset.backQuery;

        this.backUrl = element.dataset.backUrl;
        this.goingBack = false;

        if (this.queryParams) {
            let backUrl = this.backUrl;
            let params = new URLSearchParams();

            // Check if we already have any existing query parameters, and overwrite those with the
            // same name
            const qIndex = this.backUrl.indexOf('?');
            if (qIndex > -1) {
                params = new URLSearchParams(this.backUrl.substr(qIndex));
                backUrl = this.backUrl.substr(0, qIndex);
            }

            const keyValue = this.queryParams.split('=');
            if (keyValue.length === 2) {
                params.set(keyValue[0], keyValue[1]);
            }

            // Construct a new back url to avoid repeating query params
            this.backUrl = backUrl + '?' + params.toString();
        }

        const value = localStorage.getItem(this.key);
        if (!value) {
            localStorage.setItem(this.key, this.backUrl);
        }

        $(element).on('click', (event) => {
            if (!this.goingBack) {
                this.goingBack = true;
                this.goBack();
            }
        });
    }

    goBack() {
        const value = localStorage.getItem(this.key);
        if (value) {
            localStorage.removeItem(this.key);

            window.location.href = value;
            return;
        }

        history.back(-1);
    }
}

// This control requires the following css to be loaded
//  * VanillaCalendar
// and the following JS
// * VanillaCalendar
// * Bootstrap
// * jquery.
class CalendarInputControl {
    constructor(element) {
        this.element = element;
        this.calendarInput = null;
        this.repeatForever = element.dataset.calendarInputRepeatForever === 'true';
        if (element.dataset.calendarInputPreviousModalId) {
            this.$previousModal = $(`#${element.dataset.calendarInputPreviousModalId}`);
        }

        const targetId = this.element.dataset.calendarInputTargetId;
        if (targetId) {
            this.target = document.getElementById(targetId);
        }

        const targetDisplayId = this.element.dataset.calendarInputTargetDisplayId;
        if (targetDisplayId) {
            this.targetDisplay = document.getElementById(targetDisplayId);
        }

        this.element.addEventListener('click', () => {
            const presentElement = this.element.dataset.calendarInputElementPresent;
            createPresentationInteraction(presentElement);

            this.showCalendarInput();
        })
    }

    createCalendarHtml() {
        let buttons = `
                  <div class="modal-footer d-flex justify-content-between pt-0">
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-cancel" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-confirm">OK</button>
                  </div>
        `;

        if (this.repeatForever) {
            buttons = `
                  <div class="modal-footer d-flex justify-content-between pt-0">
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-cancel">Cancel</button>
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-null">Repeat Forever</button>
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-confirm">OK</button>
                  </div>
        `;
        }

        return `
            <div class="modal fade" id="calendar-input-control" tabindex="-1" aria-labelledby="calendar-input-control-title" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content bg-light-gray">
                  <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title w-100 text-center" id="calendar-input-control-title">Please Choose a Date for the Task</h5>
                  </div>
                  <div class="modal-body pt-1 pb-1">
                    <div id="calendar-input-control-calendar" class="vanilla-calendar"></div>
                  </div>
                   ${buttons}
                </div>
              </div>
            </div>`;
    }

    getValue() {
        return this.element.dataset.calendarInputDate;
    }

    onCalendarConfirm() {
        const data = this.getCalendarValue();

        if (this.target) {
            this.target.value = data.value;
        }

        if (this.targetDisplay) {
            this.targetDisplay.dataset.value = data.value;
            $(this.targetDisplay).text(data.text);
            $(this.targetDisplay).removeClass('text-placeholder');
        }


       this.hideCalendarInput();
    }

    hideCalendarInput() {
        $('#calendar-input-control').modal('hide');
    }

    showCalendarInputModal() {
        const $existingElement = $('#calendar-input-control');

        this.showCalendar = true;
        if (this.$previousModal) {
            this.$previousModal.on('hidden.bs.modal', () => {
                if (this.showCalendar) {
                    $existingElement.modal('show');
                    this.showCalendar = false;
                }
            });

            this.$previousModal.modal('hide');
        } else {
            $existingElement.modal('show');
        }

        $existingElement.on('hidden.bs.modal', () => {
            if (this.$previousModal) {
                this.$previousModal.modal('show');
            }
        })
    }

    onCancelClick() {
        this.hideCalendarInput();
    }

    onNullClick() {
        if (this.target) {
            this.target.value = null;
        }

        if (this.targetDisplay) {
            this.targetDisplay.dataset.value = null;
            $(this.targetDisplay).text('Repeat Forever (Tap to Change)');
            $(this.targetDisplay).addClass('text-placeholder');
        }

        $('#calendar-input-control').modal('hide');
        if (this.$previousModal) {
            this.$previousModal.modal('show');
        }
    }

    getCalendarValue() {
        let input = document.getElementsByClassName("vanilla-calendar-date--selected");
        if (input.length === 0) {
            input = document.getElementsByClassName("vanilla-calendar-date--active");
        }
        const text = input[0].dataset.calendarDate;
        const dateValue = input[0].dataset.calendarDateField;

        const valueParts = dateValue.split('-');
        const year = valueParts[0];

        // value has month with a zero index, so january is 0. We increment this by one
        // so it's 1 based.
        let month = parseInt(valueParts[1]);
        month++;

        // Prepend a 0 to make sure month is mm format.
        if (month < 10) {
            month = `0${month}`;
        }

        const day = valueParts[2];

        return {
            text,
            value: `${year}-${month}-${day}`
        };
    }

    showCalendarInput() {
        let $existingElement = $('#calendar-input-control');
        if ($existingElement.length === 0) {
            $(document.body).append(this.createCalendarHtml());

            this.calendarInput = new VanillaCalendar({
                selector: "#calendar-input-control-calendar",
                pastDates: true,
                hooks: (action) => {
                    if (action === "monthPrev") {
                        createTapInteraction(this.element.dataset.calendarPreviousMonth);
                    } else if(action === "monthNext") {
                        createTapInteraction(this.element.dataset.calendarNextMonth);
                    } else if(action === "selectDate") {
                        createTapInteraction(this.element.dataset.calendarSelectDate);
                    }
                }
            });

            $('#calendar-input-control .js-confirm').on('click', () => {
                createTapInteraction(this.element.dataset.calendarElementOk);
                this.onCalendarConfirm();
            })

            $('#calendar-input-control .js-null').on('click', () => {
                createTapInteraction(this.element.dataset.calendarElementRepeatForever);
                this.onNullClick();
            })

            $('#calendar-input-control .js-cancel').on('click', () => {
                createTapInteraction(this.element.dataset.calendarElementCancel);
                this.onCancelClick();
            })
        }

        this.showCalendarInputModal();
    }
}

// This control requires the following js to be loaded
// * Bootstrap
// * jquery.
class TimeInputControl {
    constructor(element, options) {
        this.element = element;
        this.hour = null;
        this.minute = null;
        this.dataset = element.dataset;
        this.populateWithValue = (options && options.populateWithValue !== undefined) ? options.populateWithValue : true;
        this.earlyRender = (options && options.earlyRender) || false;
        this.delegate = {
            onClick: (event, timeInput) => {
                this.showInput();
            },
            onConfirm: (timeInput) => {
                const $control = this.getControl();

                // On hide, delete the element, so multiple inputs can use it.
                $control.on('hidden.bs.modal', function (event) {
                    $control.remove();
                })
                $control.modal('hide');
            },
            onCancel: (timeInput) => {
                const $control = $('#time-input-control');

                // On hide, delete the element, so multiple inputs can use it.
                $control.on('hidden.bs.modal', function (event) {
                    $control.remove();
                })
                $control.modal('hide');
            }
        }

        const targetId = this.element.dataset.timeInputTargetId;
        if (targetId) {
            this.target = document.getElementById(targetId);
        }

        const targetDisplaySelector = this.element.dataset.timeInputTargetDisplay;
        if (targetDisplaySelector) {
            this.targetDisplay = $(targetDisplaySelector);
        }

        this.element.addEventListener('click', (event) => {
            this.delegate.onClick(event, this);
        })

        if (this.earlyRender) {
            $(document.body).append(this.createInputHtml());
        }
    }

    getControl() {
        return $('#time-input-control');
    }

    createInputHtml() {
        let amHtml = `
            <label class="btn no-bs-select js-meridian-am active">
                <input type="radio" name="time-input-meridian" class="js-meridian-input" value="am" checked>AM
            </label>
        `;
        if (!this.populateWithValue) {
            amHtml = `
                <label class="btn no-bs-select js-meridian-am" id="timeAMLabel">
                    <input type="radio" name="time-input-meridian" class="js-meridian-input" value="am" id="timeAM">AM
                </label>
            `;
        }

        return `
            <div class="modal fade" id="time-input-control" tabindex="-1" aria-labelledby="time-input-control-title" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title w-100 text-center" id="time-input-control-title">Please Choose a Start Time</h5>
                  </div>
                  <div class="modal-body pt-1 pb-1">
                    <div class="font-medium">Selected Time:</div>
                    <div class="d-flex flex-column align-items-center flex-lg-row justify-content-around mt-3">
                        <div class="d-flex flex-column align-items-center">
                            <div class="font-medium">Hour</div>
                            <div class="d-flex flex-column js-hour">
                                <div class="d-flex" id="hourRowOne">
                                    <div data-value="1" class="btn app-input time-button m-2 text-center p-0" id="hourOne">1</div>
                                    <div data-value="2" class="btn app-input time-button m-2 text-center p-0" id="hourTwo">2</div>
                                    <div data-value="3" class="btn app-input time-button m-2 text-center p-0" id="hourThree">3</div>
                                    <div data-value="4" class="btn app-input time-button m-2 text-center p-0" id="hourFour">4</div>
                                </div>
                                <div class="d-flex" id="hourRowTwo">
                                    <div data-value="5" class="btn app-input time-button m-2 text-center p-0" id="hourFive">5</div>
                                    <div data-value="6" class="btn app-input time-button m-2 text-center p-0" id="hourSix">6</div>
                                    <div data-value="7" class="btn app-input time-button m-2 text-center p-0" id="hourSeven">7</div>
                                    <div data-value="8" class="btn app-input time-button m-2 text-center p-0" id="hourEight">8</div>
                                </div>
                                <div class="d-flex" id="hourRowThree">
                                    <div data-value="9" class="btn app-input time-button m-2 text-center p-0" id="hourNine">9</div>
                                    <div data-value="10" class="btn app-input time-button m-2 text-center p-0" id="hourTen">10</div>
                                    <div data-value="11" class="btn app-input time-button m-2 text-center p-0" id="hourEleven">11</div>
                                    <div data-value="12" class="btn app-input time-button m-2 text-center p-0" id="hourTwelve">12</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-center">
                            <div class="font-medium">Minute</div>
                            <div class="d-flex flex-column js-minute">
                                <div class="d-flex" id="minRowOne">
                                    <div data-value="0" class="btn app-input time-button m-2 text-center p-0" id="minZero">00</div>
                                    <div data-value="5" class="btn app-input time-button m-2 text-center p-0" id="minFive">05</div>
                                    <div data-value="10" class="btn app-input time-button m-2 text-center p-0" id="minTen">10</div>
                                    <div data-value="15" class="btn app-input time-button m-2 text-center p-0" id="minFifteen">15</div>
                                </div>
                                <div class="d-flex" id="minRowTwo">
                                    <div data-value="20" class="btn app-input time-button m-2 text-center p-0" id="minTwenty">20</div>
                                    <div data-value="25" class="btn app-input time-button m-2 text-center p-0" id="minTwentyFive">25</div>
                                    <div data-value="30" class="btn app-input time-button m-2 text-center p-0" id="minThirty">30</div>
                                    <div data-value="35" class="btn app-input time-button m-2 text-center p-0" id="minThirtyFive">35</div>
                                </div>
                                <div class="d-flex" id="minRowThree">
                                    <div data-value="40" class="btn app-input time-button m-2 text-center p-0" id="minForty">40</div>
                                    <div data-value="45" class="btn app-input time-button m-2 text-center p-0" id="minFortyFive">45</div>
                                    <div data-value="50" class="btn app-input time-button m-2 text-center p-0" id="minFifty">50</div>
                                    <div data-value="55" class="btn app-input time-button m-2 text-center p-0" id="minFiftyFive">55</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                            <div>&nbsp;</div>
                            <div>
                                <div class="btn-group btn-group-blue-white btn-group-toggle ml-2" data-toggle="buttons">
                                    ${amHtml}
                                    <label class="btn no-bs-select js-meridian-pm" id="timePMLabel">
                                        <input type="radio" name="time-input-meridian" class="js-meridian-input" value="pm" id="timePM">PM
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                  <div class="modal-footer d-flex justify-content-between border-top-0">
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-cancel" id="timeCancel">Cancel</button>
                    <button type="button" class="btn btn-primary app-bs-btn app-bs-btn-primary font-weight-bold js-confirm" id="timeSave">Save</button>
                  </div>
                </div>
              </div>
            </div>`;
    }

    getMeridian() {
        const $meridian = $('input[name=time-input-meridian]:checked');
        return $meridian.val();
    }

    setMeridian(value) {
        $('#time-input-control .js-meridian-am').removeClass('active');
        $('#time-input-control .js-meridian-pm').removeClass('active');

        if (value === 'am') {
            $('#time-input-control .js-meridian-am').trigger('click');
            $('#time-input-control .js-meridian-am').addClass('active');
        } else if(value === 'pm') {
            $('#time-input-control .js-meridian-pm').trigger('click');
            $('#time-input-control .js-meridian-pm').addClass('active');
        }
    }

    /**
     * Returns {
     *  value: hh:mm // where hours are in 24hr format.
     *  display: hh:mm am|pm // where hours are in 12hr format
     * }
     * If no data supplied, or partial data (like just hours), null is returned.
     */
    getValue() {
        if (null === this.hour) {
            return null;
        }

        if (null === this.minute) {
            return null;
        }

        const meridian = this.getMeridian();
        if (meridian === undefined) {
            return null;
        }

        let hour = parseInt(this.hour);
        if (meridian === 'pm' && hour !== 12) {
            hour += 12;
        }

        if (hour === 24) {
            hour = 0;
        }

        let hourFormatted = `${hour}`;
        if (hour < 10) {
            hourFormatted = '0' + hourFormatted;
        }

        let minuteFormatted = `${this.minute}`;
        if (this.minute < 10) {
            minuteFormatted = '0' + minuteFormatted;
        }

        const value = `${hourFormatted}:${minuteFormatted}`;
        const capitalMeridian = meridian.toUpperCase();

        return {
            value,
            display: `${this.hour}:${minuteFormatted} ${capitalMeridian}`
        };
    }

    onConfirm() {
        const data = this.getValue();
        if (data === null) {
            return;
        }

        this.element.dataset.timeInputTime = data.value;
        if (this.target) {
            this.target.value = data.value;
        }

        if (this.targetDisplay) {
            const $targetDisplay = $(this.targetDisplay);
            $targetDisplay.data('value', data.value);
            $targetDisplay.text(data.display);
            $targetDisplay.removeClass('text-placeholder');

            $targetDisplay.trigger('change', data);
        }

        this.delegate.onConfirm(this);
    }

    onCancel() {
        this.delegate.onCancel(this);
    }

    setHour(value) {
        let intValue = parseInt(value);
        if (intValue > 12) {
            intValue -= 12;
            value = `${intValue}`;

            this.setMeridian('pm');
        }

        this.hour = value;

        $('#time-input-control .js-hour .time-button').removeClass('active');
        $(`#time-input-control .js-hour .time-button[data-value=${value}]`).addClass('active');
    }

    onHourSelected(event) {
        const value = event.currentTarget.dataset.value;
        this.setHour(value);
    }

    setMinutes(value) {
        this.minute = value;

        $('#time-input-control .js-minute .time-button').removeClass('active');
        $(`#time-input-control .js-minute .time-button[data-value=${value}]`).addClass('active');
    }

    onMinuteSelected(event) {
        let value = parseInt(event.currentTarget.dataset.value);
        this.setMinutes(value);
    }

    /**
     * returns a string in format h:mm, where hour is [0,23]
     */
    getClosestCurrentValue() {
        const now = new Date();
        const hour = now.getHours();
        const minutes = now.getMinutes();

        let minutesFormatted = '0';
        const remainder = minutes % 5;
        minutesFormatted = minutes - remainder;
        if (minutes < 10) {
            minutesFormatted = '0' + minutesFormatted;
        }

        return `${hour}:${minutesFormatted}`;
    }

    showInput() {
        if (!this.earlyRender) {
            $(document.body).append(this.createInputHtml());
        }

        $('#time-input-control .js-hour .time-button').on('click', (event) => {
            createTapInteraction(this.dataset.elementHour);
            this.onHourSelected(event);
        })

        $('#time-input-control .js-minute .time-button').on('click', (event) => {
            createTapInteraction(this.dataset.elementMinute);
            this.onMinuteSelected(event);
        })

        $('#time-input-control .js-meridian-input').on('click', (event) => {
            createTapInteraction(this.dataset.elementMeridian);
        })

        $('#time-input-control .js-cancel').on('click', () => {
            createTapInteraction(this.element.dataset.elementCancel);
        })

        $('#time-input-control .js-confirm').on('click', () => {
            createTapInteraction(this.element.dataset.elementConfirm);
            this.onConfirm();
        })

        $('#time-input-control .js-cancel').on('click', () => {
            this.onCancel();
        })

        if (this.populateWithValue) {
            let currentValue = this.element.dataset.timeInputTime;
            if (currentValue === '') {
                currentValue = this.getClosestCurrentValue();
            }

            const parts = currentValue.split(':');
            const hours = parseInt(parts[0]);
            const minutes = parseInt(parts[1]);

            this.setHour(hours);
            this.setMinutes(minutes);
        }

        $('#time-input-control').modal('show');
    }

    hideControl() {
        const $control = $('#time-input-control');
        $control.modal('hide');
    }
}

class NoBlankValidator {
    constructor(element) {
        $(element).find('[data-validate-no-blank-target]').each((index, element) => {
            const target = element.dataset.validateNoBlankTarget;
            if (target === 'input') {
                this.input = element;
            } else if(target === 'valid') {
                this.valid = element;
            }
        })

        if (this.input) {
            this.input.addEventListener('input', (event) => {
                this.checkValidity();
            })
        }

        this.checkValidity();
    }

    checkValidity() {
        if (!this.input) {
            return;
        }

        const value = this.input.value;
        this.setValid(value && value !== '');
    }

    setValid(value) {
        if (!this.valid) {
            return;
        }

        if (value) {
            this.valid.classList.remove('invisible');
        } else {
            this.valid.classList.add('invisible');
        }
    }
}

class Checkbox {
    /**
     * @param element {HTMLElement}
     */
    constructor(element) {
        this.element = element;
        this.target = element.querySelector(element.dataset.target);
        this.checked = false;
        this.setChecked(element.dataset.checked === 'true');

        this.element.addEventListener('click', () => {
            this.onClick();
        })
    }

    setChecked(value) {
        this.checked = value;

        if (value) {
            this.target.classList.add('checked');
        } else {
            this.target.classList.remove('checked');
        }
    }

    onClick() {
        this.setChecked(!this.checked);
    }
}

/**
 * This class is specific to TimeInputControl.
 * It assumes that start and end are both TimeInputControl data controllers.
 */
class TimeRange {
    /**
     * @param element {HTMLElement}
     */
    constructor(element) {
        this.start = element.querySelector('[data-time-range-target=start]');
        this.startLabel = element.querySelector('[data-time-range-target=start-label]');
        this.end = element.querySelector('[data-time-range-target=end]');
        this.endLabel = element.querySelector('[data-time-range-target=end-label]');
        this.endValue = document.getElementById(element.dataset.endId);
        this.none = element.querySelector('[data-time-range-target=none]');

        $(this.start).on('change', (data, param) => {
            let parts = param.value.split(':');
            let rawHour = (parseInt(parts[0]) + 1) % 24;
            let hour = rawHour;
            let meridian = hour <= 12 ? 'AM' : 'PM';
            if (rawHour < 10) {
                hour = '0' + hour;
            }

            if (rawHour > 12) {
                rawHour -= 12;
            }

            this.endValue.value = `${hour}:${parts[1]}`;
            this.end.textContent = `${rawHour}:${parts[1]} ${meridian}`;
            this.end.classList.remove('text-placeholder');
            this.end.dataset.timeInputTime = `${hour}:${parts[1]}`;
        });

        this.none.addEventListener('click', (event) => {
            const checkbox = event.currentTarget.querySelector('.checkbox');
            const checked = checkbox.classList.contains('checked')
            this.setNone(checked);
        })
    }

    formatTimeValue(value) {
        const parts = value.split(':');

        let hour = parseInt(parts[0]);
        let minute = parseInt(parts[1]);
        const meridian = hour > 11 ? 'PM' : 'AM';

        if (minute < 10) {
            minute = '0' + minute;
        }

        return `${hour}:${minute} ${meridian}`;
    }

    setStartValue(newValue) {
        if (this.start.dataset.timeInputTargetId) {
            document.getElementById(this.start.dataset.timeInputTargetId).value = newValue;
        }
    }

    setEndValue(newValue) {
        if (this.end.dataset.timeInputTargetId) {
            document.getElementById(this.end.dataset.timeInputTargetId).value = newValue;
        }
    }

    /**
     * @param value {boolean}
     */
    setNone(value) {
        if (value) {
            // Save old values
            this.start.dataset.timeRangePreviousValue = this.start.dataset.timeInputTime;
            this.end.dataset.timeRangePreviousValue = this.end.dataset.timeInputTime;

            this.start.textContent = 'None';
            this.setStartValue(null);
            this.start.classList.add('disabled');
            $(this.start).attr('disabled', true);

            this.end.textContent = 'None';
            this.setEndValue(null);
            this.end.classList.add('disabled');
            $(this.end).attr('disabled', true);

            this.startLabel.classList.add('disabled');
            this.endLabel.classList.add('disabled');
        } else {
            this.start.textContent = 'Tap Here';
            // Restore old values, if any
            const previousStart = this.start.dataset.timeRangePreviousValue;
            this.start.classList.remove('disabled');
            $(this.start).removeAttr('disabled')
            if (previousStart) {
                this.start.textContent = this.formatTimeValue(previousStart);
                this.setStartValue(previousStart);
            }

            this.end.textContent = 'Tap Here';
            const previousEnd = this.end.dataset.timeRangePreviousValue;
            this.end.classList.remove('disabled');
            $(this.end).removeAttr('disabled')
            if (previousEnd) {
                this.end.textContent = this.formatTimeValue(previousEnd);
                this.setEndValue(previousEnd);
            }

            this.startLabel.classList.remove('disabled');
            this.startLabel.classList.remove('text-placeholder');
            this.endLabel.classList.remove('disabled');
            this.endLabel.classList.remove('text-placeholder');
        }
    }
}

class PassValueCheckbox {
    constructor(element) {
        this.element = element;
        this.target = document.getElementById(element.dataset.passValueCheckboxTarget);

        this.element.addEventListener('change', (event) => {
            this.target.checked = this.element.checked;
        })

    }
}

class PassValueRadio {
    constructor(element) {
        this.element = element;
        this.$target = $('#' + element.dataset.target);

        $(element).on('click', (event) => {
            let value = '0';
            if (element.dataset.value) {
                value = element.dataset.value;
            }

            this.$target.find('input[type=radio]').removeAttr('checked');
            this.$target.find(`input[type=radio][value=${value}]`).attr('checked', true);
        })
    }
}

class ModalSwitcher {
    /**
     * @param selectors an object where each key maps to a css selector
     * @param {string} [activeKey=null]
     *
     * The class uses the key to switch modals to the given selector.
     */
    constructor(selectors, activeKey) {
        this.selectors = selectors;
        if (activeKey) {
            this.activeKey = activeKey;
        } else {
            this.activeKey = null;
        }

        this.onSwitched = () => {};
    }

    switchTo(key) {
        const currentSelector = this.selectors[this.activeKey];
        const $current = $(currentSelector);

        const nextSelector = this.selectors[key];
        const $next = $(nextSelector);

        $current.on('hidden.bs.modal', () => {
            $next.on('shown.bs.modal', () => {
                this.activeKey = key;
                this.onSwitched();
                $next.off('shown.bs.modal');
            });


            $next.modal('show');
            $current.off('hidden.bs.modal');
        });

        $current.modal('hide');
    }

    dismissCurrent(onDone) {
        const currentSelector = this.selectors[this.activeKey];
        const $current = $(currentSelector);

        $current.on('hidden.bs.modal', () => {
            if (onDone) {
                onDone();
            }

            $current.off('hidden.bs.modal');
        });

        $current.modal('hide');
    }

    showCurrent() {
        const currentSelector = this.selectors[this.activeKey];
        const $current = $(currentSelector);

        $current.modal('show');
    }
}

/**
 * BaseKeypadModal is a keypad inside a modal.
 * It provides the logic to interact with the keys and the cancel/save behavior.
 */
class BaseKeypadModal {
    constructor(element) {
        this.$element = $(element);
        this.$saveButton = this.$element.find('.js-save');
        this.$cancelButton = this.$element.find('.js-cancel');
        this.keypad = this.createKeypad(this.$element.find('[data-controller="keypad"]'));

        this.closeEvent = null;
        this.closeValue = undefined;
        this.closeCallback = () => {};

        this.keypad.onChange = (value) => {
            this.setSaveEnabled(value !== '');
        }

        this.$saveButton.on('click', (event) => {
            this.onSaveClick(event);
        })

        this.$cancelButton.on('click', (event) => {
            this.onCancelClick(event);
        });
    }

    createKeypad(element) {
        throw new Error("Not implemented");
    }

    onSaveClick(event) {
        this.closeEvent = event;
        this.closeValue = this.keypad.valueAsString;
    }

    onCancelClick(event) {
        this.closeEvent = event;
        this.closeValue = undefined;
    }

    setSaveEnabled(enabled) {
        if (enabled) {
            this.$saveButton.removeAttr('disabled');
        } else {
            this.$saveButton.attr('disabled', true);
        }
    }

    open(data) {
        this.data = data;

        let initialValue = '';
        if (data.value) {
            initialValue = data.value;
        }

        this.keypad.setInput(initialValue);
        this.$element.find('.js-health-tracking-exercise-type').html(data.healthTrackTypeDisplay);
    }
}

/**
 * KeypadModal is a BaseKeypadModal that assumes Bootstrap is not loaded, or used for the modal logic.
 * It will hide/show the modal setting the css display style to "none" / "block"
 */
class KeypadModal extends BaseKeypadModal {
    onSaveClick(event) {
        super.onSaveClick(event);
        this.$element.css('display', 'none');
        this.closeCallback(this.closeEvent, this.closeValue);
    }

    onCancelClick(event) {
        super.onCancelClick(event);
        this.$element.css('display', 'none');
        this.closeCallback(this.closeEvent, this.closeValue);
    }

    open(data) {
        super.open(data);
        this.$element.css('display', 'block');
    }

    createKeypad(element) {
        return new Keypad(element);
    }
}

/**
 * BootstrapKeypadModal is a BaseKeypadModal that assumes Bootstrap is used for the modal.
 * It will show/hide the modal with .modal("hide"/"show"). Further, it will call the closeCallback when the bootstrap
 * modal finishes its animation.
 */
class BootstrapKeypadModal extends BaseKeypadModal {
    constructor(element) {
        super(element);
        this.$element.on('hidden.bs.modal', () => {
            this.closeCallback(this.closeEvent, this.closeValue);
            this.closeEvent = null;
            this.closeValue = undefined;
        })
    }

    onSaveClick(event) {
        super.onSaveClick(event);
        this.$element.modal('hide');
    }

    onCancelClick(event) {
        super.onCancelClick(event);
        this.$element.modal('hide');
    }

    open(data) {
        super.open(data);
        this.$element.modal('show');
    }

    createKeypad(element) {
        return new Keypad(element);
    }
}

// TODO-Andrey use the new keypads in replacement of HealthTrackingInputModal for views\day-view.html.twig
class HealthReportUpdater {
    constructor() {
        const graphFrame = new FrameWrapper(document.getElementById('frame-container'));
        const goalInput = new GoalValue(document.getElementById('goalInput'));
        const keypadModal = new BootstrapKeypadModal(document.getElementById('keypad'));
        const healthGoalUpdater = new HealthGoalUpdater(document.getElementById('healthTrackingGoalModal'));
        keypadModal.closeCallback = (closeEvent, closeValue) => {
            document.body.classList.add('modal-open');
            if (closeValue) {
                goalInput.setValue(closeValue);
            }

            $("#healthTrackingGoalModal").removeClass('d-none');
        };

        healthGoalUpdater.onSaveSuccess = () => {
            goalInput.commit();
            graphFrame.reload();
        };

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