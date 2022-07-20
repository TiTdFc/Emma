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
    onFolderSelected(folder, force) {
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
            console.log("loaded");
            this.notesLoadedHook();
        })

        if (this.interactions) {
            createTapInteraction(this.elements.elementSelectFolder, folder.token, 'folder');
        }
    }

    onSearch(query) {
        this.query = query;

        this.loadFolders();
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

    loadFolders() {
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
                this.onFolderSelected($first[0].dataset, true);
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