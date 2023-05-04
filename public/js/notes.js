class NoteModal {
    constructor(element) {
        this.$element = $(element);
        this.$title = this.$element.find('.js-title-content');
        this.$content = this.$element.find('.js-content-content');
        this.$secondTitle = this.$element.find('.js-title-2');
    }

    setTitle(value) {
        this.$title.text(value);
    }

    setContent(value) {
        this.$content.text(value);
    }

    setSecondTitle(value) {
        this.$secondTitle.text(value);
    }

    open() {
        this.$element.modal('show');
    }

    close() {
        this.$element.modal('hide');
    }
}

class NoteSearch {
    constructor(element) {
        this.$element = $(element);
        this.$search = this.$element.find('input');
        this.$button = this.$element.find('button');

        // Debounce the search input so it's not fired per character.
        let searchHandle = 0;
        this.$search.on('input', (event)  => {
            this.onSearchValueChange(event.currentTarget.value);
            clearTimeout(searchHandle);
            searchHandle = setTimeout(() => {
                this.onSearchValueChangeDebounce(event.currentTarget.value);
                searchHandle = 0;
            }, 300);
        })

        this.$button.on('click', () => {
            this.$search.val('');
            this.onSearchValueChange('');
            this.onSearchValueChangeDebounce('');
        })
    }

    onSearchValueChange(value) {
        if (value) {
            this.$button.removeAttr('disabled');
        } else {
            this.$button.attr('disabled', true);
        }
    }

    onSearchValueChangeDebounce(value) {
        if (this.onChange) {
            this.onChange(value);
        }
    }
}

class FileContent {
    constructor(element) {
        this.$element = $(element);
        this.$loading = $(element).find('.js-loading');
        this.$content = $(element).find('.js-content');
    }

    startLoadingUI() {
        this.$content.addClass('d-none');
        this.$element.addClass('justify-content-center align-items-center');
        this.$loading.removeClass('d-none');
    }

    stopLoadingUI() {
        this.$content.removeClass('d-none');
        this.$element.removeClass('justify-content-center align-items-center');
        this.$loading.addClass('d-none');
    }

    setContent(html) {
        this.$content.html(html);
    }
}

class FolderNotes {
    constructor(category, elements) {
        this.category = category;
        this.elements = elements;
        this.loadFilesBaseUrl = document.getElementById('notes').dataset.url;
        this.notes = new FileContent(document.getElementById('note-list'));
        this.folders = new FileContent(document.getElementById('folder-list'));
        this.sort = 'relevant';
        this.interactions = true;

        const folderToken = $('#folders').data('selectedFolder');
        if (folderToken) {
            this.selectedFolder = $(`.js-folder[data-token=${folderToken}]`)[0].dataset;
            this.selectFolderVisual(this.selectedFolder.token);
        } else {
            this.selectedFolder = { token: null };
        }

        $('#folder-list').on('click', '.js-folder', (event) => {
            this.onFolderSelected(event.currentTarget.dataset);
        })

        this.search = new NoteSearch(document.getElementById('entry-search'));
        this.search.onChange = (query) => {
            this.onSearch(query);
        }

        this.onNoteSelectedHook = this.onNoteSelected;

        $('#note-list').on('click', '.js-note', (event) => {
            this.onNoteSelectedHook(this.selectedFolder, event.currentTarget.dataset);
        });

        $('.js-sort').on('click', (event) => {
            const dataset = event.currentTarget.dataset;
            this.onSortSelected(dataset.value, dataset.display);
        });

        this.notesLoadedHook = () => {};
    }

    getLoadFilesUrl(folderId) {
        return this.loadFilesBaseUrl.replace('_FOLDER_ID_', folderId);
    }

    selectFolderVisual(folderToken) {
        $(`.js-folder[data-token=${folderToken}]`).addClass('bg-manilla');
    }

    deselectAllFoldersVisual() {
        $('.js-folder').removeClass('bg-manilla');
    }

    onNoteSelected(folder, note)
    {
        switch (folder.noteViewType) {
            case 'title_content':
                this.$modal = $('#note-detail-title-content');
                this.setTitleContentModal(this.$modal, folder, note);
                break;
            case 'doctor_information':
                this.$modal = $('#note-detail-doctor-information');
                this.setDoctorInformationContentModal(this.$modal, folder, note);
                break;
            case 'medical_history':
                this.$modal = $('#note-detail-medical-history');
                this.setMedicalHistoryContentModal(this.$modal, folder, note);
                break;
            case 'medical_conditions':
                this.$modal = $('#note-detail-medical-conditions');
                this.setMedicalConditionsContentModal(this.$modal, folder, note);
                break;
            case 'medication_list':
                this.$modal = $('#note-detail-medication-list');
                this.setMedicationListContentModal(this.$modal, folder, note);
                break;
            case 'appointment_details':
                this.$modal = $('#note-detail-appointment-details');
                this.setAppointmentDetailsContentModal(this.$modal, folder, note);
                break;
        }

        this.$modal.find('.js-close')[0].dataset.token = folder.token;

        if (this.interactions) {
            createTapInteraction(this.elements.elementViewNote, folder.token, 'folder');
            createPresentationInteraction(this.elements.elementViewNoteFolderEntry, folder.token, 'folder');
        }

        this.$modal.modal('show');
    }

    /**
     * @param {{token: string}} folder
     * @param {boolean} force
     */
    onFolderSelected(folder, force, options) {
        if (!folder) {
            return;
        }

        if (this.selectedFolder.token === folder.token && !force) {
            return;
        }

        this.selectedFolder = folder;

        this.deselectAllFoldersVisual();
        this.selectFolderVisual(folder.token);

        this.notes.startLoadingUI();
        const url = this.getLoadFilesUrl(folder.token) + '?' + this.getQueryParams();
        $.get(url, (data) => {
            this.notes.setContent(data);
            this.notes.stopLoadingUI();
            this.notesLoadedHook();
        })

        if (this.interactions) {
            // You can pass in an option to not do interactions
            if (!options || options.interaction) {
                createTapInteraction(this.elements.elementSelectFolder, folder.token, 'folder');
            }
        }
    }

    onSearch(query) {
        this.query = query;

        this.loadFolders({
            interaction: false
        });
    }

    getQueryParams() {
        const params = new URLSearchParams();

        params.append('category', this.category);
        params.append('sort', this.sort);
        if (this.query) {
            params.append('q', this.query);
        }

        return params.toString();
    }

    onSortSelected(value, display) {
        $('#sort-modal').modal('hide');

        if (this.sort === value) {
            return;
        }

        this.sort = value;
        $('#sort-button').text(display);

        this.loadFolders();
    }

    loadFolders(options) {
        let url = document.getElementById('folders').dataset.url;

        url = url + '?' + this.getQueryParams();

        this.notes.startLoadingUI();
        this.notes.setContent('');

        this.folders.startLoadingUI();
        $.get(url, (data) => {
            this.folders.setContent(data);
            this.folders.stopLoadingUI();
            const $first = this.folders.$content.find('.js-folder:first');
            if ($first.length !== 0) {
                this.onFolderSelected($first[0].dataset, true, options);
            } else {
                this.notes.stopLoadingUI();
            }
        })
    }

    setTitleContentModal($element, folder, note) {
        $element.find('.js-folder-title').text(folder.title);
        $element.find('.js-note-title').text(note.title);
        $element.find('.js-note-content').text(note.content);
    }

    setDoctorInformationContentModal($element, folder, note) {
        const data = JSON.parse(note.content);

        $element.find('.js-note-specialty').text(data.specialty);
        $element.find('.js-note-name').text(data.name);
        $element.find('.js-note-phone').text(data.phone);
        $element.find('.js-note-address').text(data.address);
        $element.find('.js-note-details').text(data.details);
    }

    setMedicalHistoryContentModal($element, folder, note) {
        const data = JSON.parse(note.content);

        $element.find('.js-note-vaccine').text(data.vaccine);
        $element.find('.js-note-date').text(data.date);
        $element.find('.js-note-details').text(data.details);
    }

    setMedicalConditionsContentModal($element, folder, note) {
        const data = JSON.parse(note.content);

        $element.find('.js-note-name').text(data.name);
        $element.find('.js-note-date').text(data.date);
        $element.find('.js-note-details').text(data.details);
    }

    setMedicationListContentModal($element, folder, note) {
        const data = JSON.parse(note.content);

        $element.find('.js-note-name').text(data.name);
        $element.find('.js-note-dosage').text(data.dosage);
        $element.find('.js-note-when').text(data.when);
        $element.find('.js-note-details').text(data.details);
    }

    setAppointmentDetailsContentModal($element, folder, note) {
        const data = JSON.parse(note.content);

        $element.find('.js-note-name').text(data.name);
        $element.find('.js-note-date').text(data.date);
        $element.find('.js-note-reason').text(data.reason);
        $element.find('.js-note-details').text(data.details);
    }
}

class NoteModalBase {
    constructor(createUrl, updateUrl) {
        this.createUrl = createUrl;
        this.updateUrl = updateUrl;
        this.showing = false;
        this.onAdd = () => {};
        this.onUpdate = () => {};
        this.onDeleted = () => {};
        this.onMoved = () => {};
    }

    openSetVariables(element, mode, data) {
        this.element = element;
        this.mode = mode;
        this.$element = $(element);
        this.data = data.note || {};
        this.folder = data.folder || {};
        this.$title = this.$element.find('.js-title');
        this.$subtitle = this.$element.find('.js-subtitle');
        this.$editLabel = this.$element.find('.js-edit-label');
        this.modalSwitcher = data.modalSwitcher;

        if (this.actionButton) {
            this.actionButton.off('click');
        }
        this.actionButton = new LoadingButton(this.$element.find('.js-action')[0], true);

        this.$element.find('.js-close').off('click');
        this.$element.find('.js-close').on('click', () => {
            this.close();
        });

        this.$deleteButton = this.$element.find('.js-delete');
        this.$deleteButton.off('click');
        this.$deleteButton.on('click', () => {
            this.onDeleteClick();
        });

        if (!this.deleteModal) {
            this.deleteModal = new DeleteNoteModal(this.modalSwitcher);
            this.deleteModal.onDeleted = () => {
                this.setDeleteVisible(false);
                this.onDeleted();
                this.close();
            }
        } else {
            this.deleteModal.modalSwitcher = this.modalSwitcher;
        }
    }

    /**
     * @param element {HTMLElement}
     * @param mode {"create" | "view"}
     * @param {Object} data
     * @param {Object} data.note
     * @param {Object} data.folder
     * @param {Object} data.modalSwitcher
     */
    open(element, mode, data) {
        this.openSetVariables(element, mode, data);

        if (mode === "create") {
            this.openCreateNote();
        } else if(mode === "view") {
            this.openViewNote(data.note);
        } else {
            throw new Error("Unknown mode " + mode);
        }

        this.$element.modal('show');
    }

    close() {
        this.showing = false;
        this.$element.modal('hide');
    }

    isCreatingNote() {
        return this.mode === 'create';
    }

    isEditingNote() {
        return this.mode === 'edit';
    }

    isViewingNote() {
        return this.mode === 'view';
    }

    /**
     * @param {boolean} visible
     */
    setDeleteVisible(visible) {
        if (visible) {
            this.$deleteButton.removeClass('invisible');
        } else {
            this.$deleteButton.addClass('invisible');
        }
    }

    create() {
        const data = this.getData();
        const validationError = this.validate(data);

        if (validationError !== null) {
            if (validationError.type === 'title') {
                this.$title.addClass('text-danger');
                this.$title.text(validationError.message);
            }

            return;
        }

        this.actionButton.startLoading();

        $.ajax({
            type: "POST",
            url: this.createUrl,
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: (res, data) => {
                this.mode = 'view';
                this.openViewNote(res);
                this.$title.addClass('text-success');
                this.$title.text('Note Saved');

                this.onAdd();
            },
            dataType: 'json'
        });
    }

    /**
     * @param {string} [noteToken=undefined]
     */
    update(noteToken) {
        const data = this.getData();
        data["token"] = noteToken;

        const validationError = this.validate(data);

        if (validationError !== null) {
            if (validationError.type === 'title') {
                this.$title.addClass('text-danger');
                this.$title.text(validationError.message);
            }

            return;
        }

        this.actionButton.startLoading();

        $.ajax({
            type: "PUT",
            url: this.updateUrl,
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: (res, data) => {
                this.mode = 'view';
                this.openViewNote(res);

                this.onUpdate();
            },
            dataType: 'json'
        });
    }

    openCreateNote() {
        throw new Error("Must be implemented by subclass");
    }

    openViewNote(dataset) {
        this.data = dataset;
        this.actionButton.stopLoading();
        this.actionButton.off();

        this.$editLabel.removeClass('invisible');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');

        this.$subtitle.text(this.folder.title);
    }

    onDeleteClick() {
        this.modalSwitcher.switchTo('delete');
        this.deleteModal.setData(this.data);
    }

    transitionToEditMode(dataset) {
        throw new Error("Not implemented. Must be implemented by subclass");
    }

    save() {
        if (this.isCreatingNote()) {
            this.create();
        } else if (this.isEditingNote()) {
            this.update();
        } else {
            throw new Error('Unsupported state ' + this.mode);
        }
    }

    getData() {
        throw new Error("Not implemented. Must be implemented by subclass");
    }

    validate(data) {
        throw new Error("Not implemented. Must by implemented by subclass");
    }
}

class TitleContentNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteTitleInput = this.$element.find('.js-note-title');
        this.$noteTitleInputButton = this.$element.find('.js-note-title-button');

        this.$noteContent = this.$element.find('.js-note-content');
        this.$noteContentInput = this.$element.find('.js-note-content');
        this.$noteContentInputButton = this.$element.find('.js-note-content-button');
        this.$noteContentInputButtonContent = this.$noteContentInputButton.find('.js-content');

        this.$moveButton = this.$element.find('.js-move-note');
        this.$moveButton.on('click', () => {
            this.onMoveClick();
        });

        if (!this.moveModal) {
            this.moveModal = new MoveNoteModal(this.modalSwitcher);
            this.moveModal.onMoved = (targetFolder) => {
                this.onMoved();
                this.$subtitle.text("Moved to folder: " + targetFolder.title);
            }
        }
    }

    onMoveClick() {
        this.moveModal.setData(this.data, this.folder);
        this.modalSwitcher.switchTo('move');
    }

    /**
     * @param {boolean} visible
     */
    setMoveVisible(visible) {
        // Don't allow moving notes for static folders
        if (visible && this.folder.isStatic !== "1") {
            this.$moveButton.removeClass('invisible');
        } else {
            this.$moveButton.addClass('invisible');
        }
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Note');
        this.$title.addClass('text-danger');
        this.$noteTitleInput.removeClass('d-none');
        this.$noteContentInput.removeClass('d-none');

        this.$noteTitleInputButton.addClass('d-none');
        this.$noteContentInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })

        this.setMoveVisible(true);
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteTitleInput.val('');
        this.$noteTitleInput.removeClass('d-none');
        this.$noteTitleInputButton.addClass('d-none');
        this.$noteTitleInputButton.text('');

        this.$noteContentInput.val('');
        this.$noteContentInput.removeClass('d-none');
        this.$noteContentInputButtonContent.text('');
        this.$noteContentInputButton.addClass('d-none');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });

        this.setMoveVisible(false);
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        this.$title.text('Viewing Note');

        this.$subtitle.text(this.folder.title);

        this.$noteTitleInput.val(dataset.title);
        this.$noteTitleInputButton.text(dataset.title);
        this.$noteTitleInputButton.removeClass('d-none');
        this.$noteTitleInput.addClass('d-none');

        this.$noteContentInput.val(dataset.content);
        this.$noteContentInputButtonContent.text(dataset.content);
        this.$noteContentInput.addClass('d-none');
        this.$noteContentInputButton.removeClass('d-none');

        this.setDeleteVisible(false);
        this.setMoveVisible(true);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        return {
            title: this.$noteTitleInput.val(),
            content: this.$noteContentInput.val(),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please give the folder a title"
            };
        }

        return null;
    }
}

class DoctorInformationNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteSpecialtyInput = this.$element.find('.js-note-specialty');
        this.$noteSpecialtyInputButton = this.$element.find('.js-note-specialty-button');

        this.$noteNameInput = this.$element.find('.js-note-name');
        this.$noteNameInputButton = this.$element.find('.js-note-name-button');

        this.$notePhoneNumberInput = this.$element.find('.js-note-phone-number');
        this.$notePhoneNumberInputButton = this.$element.find('.js-note-phone-number-button');

        this.$noteAddressInput = this.$element.find('.js-note-address');
        this.$noteAddressInputButton = this.$element.find('.js-note-address-button');

        this.$noteDetailsInput = this.$element.find('.js-note-details');
        this.$noteDetailsInputButton = this.$element.find('.js-note-details-button');
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Doctor Note');
        this.$title.addClass('text-danger');

        this.$noteSpecialtyInput.removeClass('d-none');
        this.$noteSpecialtyInputButton.addClass('d-none');

        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');

        this.$notePhoneNumberInput.removeClass('d-none');
        this.$notePhoneNumberInputButton.addClass('d-none');

        this.$noteAddressInput.removeClass('d-none');
        this.$noteAddressInputButton.addClass('d-none');

        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Doctor Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteSpecialtyInput.val('');
        this.$noteSpecialtyInput.removeClass('d-none');
        this.$noteSpecialtyInputButton.addClass('d-none');
        this.$noteSpecialtyInputButton.text('');

        this.$noteNameInput.val('');
        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');
        this.$noteNameInputButton.text('');

        this.$notePhoneNumberInput.val('');
        this.$notePhoneNumberInput.removeClass('d-none');
        this.$notePhoneNumberInputButton.addClass('d-none');
        this.$notePhoneNumberInputButton.text('');

        this.$noteAddressInput.val('');
        this.$noteAddressInput.removeClass('d-none');
        this.$noteAddressInputButton.addClass('d-none');
        this.$noteAddressInputButton.text('');

        this.$noteDetailsInput.val('');
        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');
        this.$noteDetailsInputButton.text('');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        const data = JSON.parse(dataset.content);

        this.$title.text('Viewing Note');

        this.$subtitle.text(this.folder.title);

        this.$noteSpecialtyInput.val(data.specialty);
        this.$noteSpecialtyInput.addClass('d-none');
        this.$noteSpecialtyInputButton.removeClass('d-none');
        this.$noteSpecialtyInputButton.text(data.specialty);

        this.$noteNameInput.val(data.name);
        this.$noteNameInput.addClass('d-none');
        this.$noteNameInputButton.removeClass('d-none');
        this.$noteNameInputButton.text(data.name);

        this.$notePhoneNumberInput.val(data.phoneNumber);
        this.$notePhoneNumberInput.addClass('d-none');
        this.$notePhoneNumberInputButton.removeClass('d-none');
        this.$notePhoneNumberInputButton.text(data.phoneNumber);

        this.$noteAddressInput.val(data.address);
        this.$noteAddressInput.addClass('d-none');
        this.$noteAddressInputButton.removeClass('d-none');
        this.$noteAddressInputButton.text(data.address);

        this.$noteDetailsInput.val(data.details);
        this.$noteDetailsInput.addClass('d-none');
        this.$noteDetailsInputButton.removeClass('d-none');
        this.$noteDetailsInputButton.text(data.details);

        this.setDeleteVisible(false);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        const jsonContent = {
            specialty: this.$noteSpecialtyInput.val(),
            name: this.$noteNameInput.val(),
            phoneNumber: this.$notePhoneNumberInput.val(),
            address: this.$noteAddressInput.val(),
            details: this.$noteDetailsInput.val()
        };

        return {
            title: this.$noteSpecialtyInput.val(),
            content: JSON.stringify(jsonContent),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please enter a value for Specialty"
            };
        }

        return null;
    }
}

class ImmunizationNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteVaccineInput = this.$element.find('.js-note-vaccine');
        this.$noteVaccineInputButton = this.$element.find('.js-note-vaccine-button');

        this.$noteLastDateInput = this.$element.find('.js-note-last-date');
        this.$noteLastDateInputButton = this.$element.find('.js-note-last-date-button');

        this.$noteNextDateInput = this.$element.find('.js-note-next-date');
        this.$noteNextDateInputButton = this.$element.find('.js-note-next-date-button');

        this.$noteDetailsInput = this.$element.find('.js-note-details');
        this.$noteDetailsInputButton = this.$element.find('.js-note-details-button');
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Immunization Note');
        this.$title.addClass('text-danger');

        this.$noteVaccineInput.removeClass('d-none');
        this.$noteVaccineInputButton.addClass('d-none');

        this.$noteLastDateInput.removeClass('d-none');
        this.$noteLastDateInputButton.addClass('d-none');

        this.$noteNextDateInput.removeClass('d-none');
        this.$noteNextDateInputButton.addClass('d-none');

        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Doctor Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteVaccineInput.val('');
        this.$noteVaccineInput.removeClass('d-none');
        this.$noteVaccineInputButton.addClass('d-none');
        this.$noteVaccineInputButton.text('');

        this.$noteLastDateInput.val('');
        this.$noteLastDateInput.removeClass('d-none');
        this.$noteLastDateInputButton.addClass('d-none');
        this.$noteLastDateInputButton.text('');

        this.$noteNextDateInput.val('');
        this.$noteNextDateInput.removeClass('d-none');
        this.$noteNextDateInputButton.addClass('d-none');
        this.$noteNextDateInputButton.text('');

        this.$noteDetailsInput.val('');
        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');
        this.$noteDetailsInputButton.text('');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        const data = JSON.parse(dataset.content);

        this.$title.text('Viewing Immunization Record');

        this.$subtitle.text(this.folder.title);

        this.$noteVaccineInput.val(data.vaccine);
        this.$noteVaccineInput.addClass('d-none');
        this.$noteVaccineInputButton.removeClass('d-none');
        this.$noteVaccineInputButton.text(data.vaccine);

        this.$noteLastDateInput.val(data.lastDate);
        this.$noteLastDateInput.addClass('d-none');
        this.$noteLastDateInputButton.removeClass('d-none');
        this.$noteLastDateInputButton.text(data.lastDate);

        this.$noteNextDateInput.val(data.nextDate);
        this.$noteNextDateInput.addClass('d-none');
        this.$noteNextDateInputButton.removeClass('d-none');
        this.$noteNextDateInputButton.text(data.nextDate);

        this.$noteDetailsInput.val(data.details);
        this.$noteDetailsInput.addClass('d-none');
        this.$noteDetailsInputButton.removeClass('d-none');
        this.$noteDetailsInputButton.text(data.details);

        this.setDeleteVisible(false);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        const jsonContent = {
            vaccine: this.$noteVaccineInput.val(),
            lastDate: this.$noteLastDateInput.val(),
            nextDate: this.$noteNextDateInput.val(),
            details: this.$noteDetailsInput.val()
        };

        return {
            title: this.$noteVaccineInput.val(),
            content: JSON.stringify(jsonContent),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please enter a value for Vaccine"
            };
        }

        return null;
    }
}

class MedicalConditionsNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteNameInput = this.$element.find('.js-note-name');
        this.$noteNameInputButton = this.$element.find('.js-note-name-button');

        this.$noteDateInput = this.$element.find('.js-note-date');
        this.$noteDateInputButton = this.$element.find('.js-note-date-button');

        this.$noteDetailsInput = this.$element.find('.js-note-details');
        this.$noteDetailsInputButton = this.$element.find('.js-note-details-button');
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Immunization Note');
        this.$title.addClass('text-danger');

        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');

        this.$noteDateInput.removeClass('d-none');
        this.$noteDateInputButton.addClass('d-none');

        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Doctor Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val('');
        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');
        this.$noteNameInputButton.text('');

        this.$noteDateInput.val('');
        this.$noteDateInput.removeClass('d-none');
        this.$noteDateInputButton.addClass('d-none');
        this.$noteDateInputButton.text('');

        this.$noteDetailsInput.val('');
        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');
        this.$noteDetailsInputButton.text('');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        const data = JSON.parse(dataset.content);

        this.$title.text('Viewing Immunization Record');

        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val(data.name);
        this.$noteNameInput.addClass('d-none');
        this.$noteNameInputButton.removeClass('d-none');
        this.$noteNameInputButton.text(data.name);

        this.$noteDateInput.val(data.date);
        this.$noteDateInput.addClass('d-none');
        this.$noteDateInputButton.removeClass('d-none');
        this.$noteDateInputButton.text(data.date);

        this.$noteDetailsInput.val(data.details);
        this.$noteDetailsInput.addClass('d-none');
        this.$noteDetailsInputButton.removeClass('d-none');
        this.$noteDetailsInputButton.text(data.details);

        this.setDeleteVisible(false);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        const jsonContent = {
            name: this.$noteNameInput.val(),
            date: this.$noteDateInput.val(),
            details: this.$noteDetailsInput.val()
        };

        return {
            title: this.$noteNameInput.val(),
            content: JSON.stringify(jsonContent),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please enter a value for Name"
            };
        }

        return null;
    }
}

class MedicationListNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteNameInput = this.$element.find('.js-note-name');
        this.$noteNameInputButton = this.$element.find('.js-note-name-button');

        this.$noteDoctorInput = this.$element.find('.js-note-doctor');
        this.$noteDoctorInputButton = this.$element.find('.js-note-doctor-button');

        this.$noteDosageInput = this.$element.find('.js-note-dosage');
        this.$noteDosageInputButton = this.$element.find('.js-note-dosage-button');

        this.$noteDatePrescribedInput = this.$element.find('.js-note-date-prescribed');
        this.$noteDatePrescribedInputButton = this.$element.find('.js-note-date-prescribed-button');

        this.$noteDetailsInput = this.$element.find('.js-note-details');
        this.$noteDetailsInputButton = this.$element.find('.js-note-details-button');
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Medication Note');
        this.$title.addClass('text-danger');

        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');

        this.$noteDoctorInput.removeClass('d-none');
        this.$noteDoctorInputButton.addClass('d-none');

        this.$noteDosageInput.removeClass('d-none');
        this.$noteDosageInputButton.addClass('d-none');

        this.$noteDatePrescribedInput.removeClass('d-none');
        this.$noteDatePrescribedInputButton.addClass('d-none');

        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Medication Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val('');
        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');
        this.$noteNameInputButton.text('');

        this.$noteDoctorInput.val('');
        this.$noteDoctorInput.removeClass('d-none');
        this.$noteDoctorInputButton.addClass('d-none');
        this.$noteDoctorInputButton.text('');

        this.$noteDosageInput.val('');
        this.$noteDosageInput.removeClass('d-none');
        this.$noteDosageInputButton.addClass('d-none');
        this.$noteDosageInputButton.text('');

        this.$noteDatePrescribedInput.val('');
        this.$noteDatePrescribedInput.removeClass('d-none');
        this.$noteDatePrescribedInputButton.addClass('d-none');
        this.$noteDatePrescribedInputButton.text('');

        this.$noteDetailsInput.val('');
        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');
        this.$noteDetailsInputButton.text('');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        const data = JSON.parse(dataset.content);

        this.$title.text('Viewing Medication Note');

        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val(data.name);
        this.$noteNameInput.addClass('d-none');
        this.$noteNameInputButton.removeClass('d-none');
        this.$noteNameInputButton.text(data.name);

        this.$noteDoctorInput.val(data.doctor);
        this.$noteDoctorInput.addClass('d-none');
        this.$noteDoctorInputButton.removeClass('d-none');
        this.$noteDoctorInputButton.text(data.doctor);

        this.$noteDosageInput.val(data.dosage);
        this.$noteDosageInput.addClass('d-none');
        this.$noteDosageInputButton.removeClass('d-none');
        this.$noteDosageInputButton.text(data.dosage);

        this.$noteDatePrescribedInput.val(data.datePrescribed);
        this.$noteDatePrescribedInput.addClass('d-none');
        this.$noteDatePrescribedInputButton.removeClass('d-none');
        this.$noteDatePrescribedInputButton.text(data.datePrescribed);

        this.$noteDetailsInput.val(data.details);
        this.$noteDetailsInput.addClass('d-none');
        this.$noteDetailsInputButton.removeClass('d-none');
        this.$noteDetailsInputButton.text(data.details);

        this.setDeleteVisible(false);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        const jsonContent = {
            name: this.$noteNameInput.val(),
            doctor: this.$noteDoctorInput.val(),
            dosage: this.$noteDosageInput.val(),
            datePrescribed: this.$noteDatePrescribedInput.val(),
            details: this.$noteDetailsInput.val()
        };

        return {
            title: this.$noteNameInput.val(),
            content: JSON.stringify(jsonContent),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please enter a value for Name"
            };
        }

        return null;
    }
}

class AppointmentDetailsNoteModal extends NoteModalBase {
    openSetVariables(element, mode, data) {
        super.openSetVariables(element, mode, data);

        this.$noteNameInput = this.$element.find('.js-note-name');
        this.$noteNameInputButton = this.$element.find('.js-note-name-button');

        this.$noteDateInput = this.$element.find('.js-note-date');
        this.$noteDateInputButton = this.$element.find('.js-note-date-button');

        this.$noteReasonInput = this.$element.find('.js-note-reason');
        this.$noteReasonInputButton = this.$element.find('.js-note-reason-button');

        this.$noteDetailsInput = this.$element.find('.js-note-details');
        this.$noteDetailsInputButton = this.$element.find('.js-note-details-button');
    }

    transitionToEditMode(dataset) {
        this.data = dataset;
        this.$editLabel.addClass('invisible');
        this.$title.text('Editing Appointment Note');
        this.$title.addClass('text-danger');

        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');

        this.$noteDateInput.removeClass('d-none');
        this.$noteDateInputButton.addClass('d-none');

        this.$noteReasonInput.removeClass('d-none');
        this.$noteReasonInputButton.addClass('d-none');

        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');

        this.setDeleteVisible(true);
        this.actionButton.off('click');
        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.update(dataset.token);
        })
    }

    openCreateNote() {
        this.actionButton.off();

        this.$title.text('New Appointment Note');
        this.$title.removeClass('text-danger');
        this.$title.removeClass('text-success');
        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val('');
        this.$noteNameInput.removeClass('d-none');
        this.$noteNameInputButton.addClass('d-none');
        this.$noteNameInputButton.text('');

        this.$noteDateInput.val('');
        this.$noteDateInput.removeClass('d-none');
        this.$noteDateInputButton.addClass('d-none');
        this.$noteDateInputButton.text('');

        this.$noteReasonInput.val('');
        this.$noteReasonInput.removeClass('d-none');
        this.$noteReasonInputButton.addClass('d-none');
        this.$noteReasonInputButton.text('');

        this.$noteDetailsInput.val('');
        this.$noteDetailsInput.removeClass('d-none');
        this.$noteDetailsInputButton.addClass('d-none');
        this.$noteDetailsInputButton.text('');

        this.actionButton.setText('SAVE');
        this.actionButton.on('click', () => {
            this.save();
        });
    }

    openViewNote(dataset) {
        super.openViewNote(dataset);

        const data = JSON.parse(dataset.content);

        this.$title.text('Viewing Appointment Note');

        this.$subtitle.text(this.folder.title);

        this.$noteNameInput.val(data.name);
        this.$noteNameInput.addClass('d-none');
        this.$noteNameInputButton.removeClass('d-none');
        this.$noteNameInputButton.text(data.name);

        this.$noteDateInput.val(data.date);
        this.$noteDateInput.addClass('d-none');
        this.$noteDateInputButton.removeClass('d-none');
        this.$noteDateInputButton.text(data.date);

        this.$noteReasonInput.val(data.reason);
        this.$noteReasonInput.addClass('d-none');
        this.$noteReasonInputButton.removeClass('d-none');
        this.$noteReasonInputButton.text(data.reason);

        this.$noteDetailsInput.val(data.details);
        this.$noteDetailsInput.addClass('d-none');
        this.$noteDetailsInputButton.removeClass('d-none');
        this.$noteDetailsInputButton.text(data.details);

        this.setDeleteVisible(false);

        this.actionButton.setText('EDIT');
        this.actionButton.on('click', () => {
            this.transitionToEditMode(dataset);
        });
    }

    getData() {
        const jsonContent = {
            name: this.$noteNameInput.val(),
            date: this.$noteDateInput.val(),
            reason: this.$noteReasonInput.val(),
            details: this.$noteDetailsInput.val()
        };

        return {
            title: this.$noteNameInput.val(),
            content: JSON.stringify(jsonContent),
            folderToken: this.folder.token
        };
    }

    validate(data) {
        if (data.title.length === 0) {
            return {
                type: "title",
                message: "Please enter a value for Name"
            };
        }

        return null;
    }
}