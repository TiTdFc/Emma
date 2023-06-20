// Sills Quiz walkthrough 
// steps defiend in functions broken up by what page they occur on

// Declare global variable timeOut so the rest of the timer logic can use it
var timeOut = 0;

/**
 * waitForExistence will go through all of the data.selectors and wait until
 * they are found in the DOM. Once they are all found in the DOM, the onReady callback will be called.
 *
 * properties:
 * data.selectors - an array of strings that are used to identify an element
 * onReady - a function that will be called when all data.selectors exist in the DOM.
 * @param data
 * @param onReady
 */
function waitForExistence(data, onReady) {
    for(const selector of data.selectors) {
        if ($(selector).length === 0) {
            setTimeout(() => {
                waitForExistence(data, onReady);
            }, 100)

            return;
        }
    }

    onReady();
}

// Timer functions 
function startTimer(elem_id) {
    // Make sure we clear any previous timeout so that we don't have it run later
    // this assumes that we only have one timeOut at any point in the program
    if (timeOut) {
        clearTimeout(timeOut);
    }

    timeOut = window.setTimeout(function(){ // wait 30 seconds before showing hint
        $("#enjoyhint_label").addClass("enjoyhint_hide");
        $("#enjoyhint_label").addClass("enjoyhint_show");
        $("#" + elem_id).addClass("highlight");
        logClick("Skills Quiz 30 second Hint", '30time');
        //$("#enjoyhint_label").textContent
    }, 30000);
}

function clearTimer() {
    clearTimeout(timeOut);
}

function resetTimer(elem_id) {
    $("#" + elem_id).removeClass("highlight");
    clearTimeout(timeOut);
    startTimer(elem_id);
}

// Incorrect click handling function 
function logClick(activity, action) { // activity = SQ + Step # + status, action = event.target.innerText
    var path = "/api/user-log/add?page=0&object=" + action + "&action=" + activity;
    $.post(path, null, function(data){});
}

function incorrectClick(elem_id, step_num, quiz_num) { // immediately loads hint, stores step num and element clicked
    var status; // holds whether the click was correct or incorrect

    $("body").on("click." + step_num, function(event) {
        // Sometimes the target is a generated element like a <path> for an svg
        // in that case, the parent has the id, not the element.
        var targetId = event.target.id;
        if (!targetId) {
            targetId = $(event.target).parent().attr('id');
        }

        console.log(targetId);
        let innerText = event.target.innerText;
        if (!innerText) {
            innerText = targetId;
        }

        if (targetId == elem_id) {
            $("body").off("click." + step_num);
            $("#" + elem_id).removeClass("highlight");
            status = "Correct";
            logClick("Skills Quiz-" + quiz_num + " Step-" + step_num + " " + status, innerText);
            return;
        } else if (targetId != elem_id) {
            event.preventDefault();
            clearTimer();
            $("#" + elem_id).addClass("highlight");
            $("#enjoyhint_label").removeClass("enjoyhint_hide");
            $("#enjoyhint_label").addClass("enjoyhint_show");
            status = "Incorrect";
            logClick("Skills Quiz-" + quiz_num + " Step-" + step_num + " " + status, innerText);
        } else {
            alert("Something went wrong, please reload the page");
        }
    })
}

// PAGE FUNCTION ORDER
// notesView()
// healthView()
// dayView()
// dayView2()
// calendarView()
// createEvent()

// NOTES VIEW PAGE
function notesView(quiz_num, folderNotes) {
    // array of step(s)

    switch (quiz_num) {
        case 1: case 2: case 3: case 4: // SKILLS QUIZ 1,2,3,4 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").prop("disabled",true);
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#add-new-folder").prop("disabled",true);
                        })
                        startTimer("today-link");
                        setTimeout( function() {
                            incorrectClick("today-link", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#today-link',
                    event: 'click',
                    description: 'We need to access the Today Page in order to add an event. This step allows you to add an event.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
        break;

        // Page 210
        case 11:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        startTimer("add-new-folder");
                        setTimeout( function() {
                            incorrectClick("add-new-folder", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-folder',
                    event: 'click',
                    description: 'We need to click on the Add New Folder button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    description: 'We need to click in the title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 3
                    onBeforeStart: function(){
                        // i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-folder-title").on("input", function() {
                                if (this.value.length < 8){
                                    // $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    // $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Enter the title ("Book List") and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    //step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        resetTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click save to store the data.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-folder-close");
                        setTimeout( function() {
                            incorrectClick("modal-folder-close", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: 'We need to click close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        startTimer("folder-edit-3");
                        setTimeout( function() {
                            incorrectClick("folder-edit-3", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-edit-3',
                    event: 'click',
                    description: 'We need to click the Edit button on new folder.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        startTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click the Edit button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-title").prop("disabled",false);
                        })
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    description: 'We need to click in the title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function(){
                        // i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-folder-title").on("input", function() {
                                if (this.value.length < 12){
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Edit the title ("Book Club List") and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    //step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        resetTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click save to store the data.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 11
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-folder-close");
                        setTimeout( function() {
                            incorrectClick("modal-folder-close", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: 'We need to click close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 213
        case 12:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        startTimer("add-new-folder");
                        setTimeout( function() {
                            incorrectClick("add-new-folder", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-folder',
                    event: 'click',
                    description: 'We need to click on the Add New Folder button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    description: 'We need to click in the title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 3
                    onBeforeStart: function(){
                        // i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-folder-title").on("input", function() {
                                if (this.value.length < 15){
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Enter the title ("Holiday Shopping") and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    //step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        resetTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click save to store the data.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-folder-close");
                        setTimeout( function() {
                            incorrectClick("modal-folder-close", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: 'We need to click close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        startTimer("folder-edit-3");
                        setTimeout( function() {
                            incorrectClick("folder-edit-3", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-edit-3',
                    event: 'click',
                    description: 'We need to click the Edit button on new folder.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        startTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click the Edit button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                            $("#modal-folder-title").prop("disabled",false);
                        })
                        startTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    description: 'We need to click in the title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function(){
                        // i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-folder-title").on("input", function() {
                                if (this.value.length < 22){
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-folder-title");
                        setTimeout( function() {
                            incorrectClick("modal-folder-title", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Edit the title ("Jim’s Birthday Shopping") and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    //step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-folder-save").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-title").prop("disabled",true);
                        })
                        startTimer("modal-folder-save");
                        setTimeout( function() {
                            incorrectClick("modal-folder-save", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-save',
                    event: 'click',
                    description: 'We need to click save to store the data.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    //step 11
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-folder-close").css("cssText", "pointer-events: auto !important;");
                            $("#modal-folder-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-folder-close");
                        setTimeout( function() {
                            incorrectClick("modal-folder-close", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: 'We need to click close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#modal-folder-close',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 220
        case 13:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                        })
                        startTimer("folder-2");
                        setTimeout( function() {
                            incorrectClick("folder-2", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-2',
                    event: 'click',
                    description: 'We need to click on the Lists folder.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: auto !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        resetTimer("add-new-note");
                        setTimeout( function() {
                            incorrectClick("add-new-note", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-note',
                    event: 'click',
                    description: 'We need to click on the Add New Note button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-note-title");
                        setTimeout( function() {
                            incorrectClick("modal-note-title", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-title',
                    event: 'click',
                    description: 'We need to click in the Title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 4
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#modal-note-content").prop("disabled",true);

                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-note-title").on("input", function() {
                                if (this.value.length < 11){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-note-title");
                    },
                    selector: '#modal-note-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Add the title ("Grocery List") and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                // Something is breaking here, allowing to click outside the field to skip the step
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-content").prop("disabled",false);
                            $("#modal-note-title").prop("disabled",true);
                        })
                        resetTimer("modal-note-content");
                        setTimeout( function() {
                            incorrectClick("modal-note-content", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-content',
                    event: 'click',
                    description: 'We need to click in the Content field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-note-content").on("input", function() {
                                if (this.value.length < 11){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-note-content");
                    },
                    selector: '#modal-note-content',
                    event: 'click',
                    event_type: 'next',
                    description:'Add the content and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-title").prop("disabled",true);
                            $("#modal-note-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("modal-note-save");
                        setTimeout( function() {
                            incorrectClick("modal-note-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-save',
                    event: 'click',
                    description: 'We need to click Save to store the data.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-close").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("modal-note-close");
                        setTimeout( function() {
                            incorrectClick("modal-note-close", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-close',
                    event: 'click',
                    description: 'We need to click Close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#sort-button',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 223
        case 14:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                        })
                        startTimer("folder-2");
                        setTimeout( function() {
                            incorrectClick("folder-2", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-2',
                    event: 'click',
                    description: 'We need to click on the Lists folder.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: auto !important;");
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                        })
                        resetTimer("add-new-note");
                        setTimeout( function() {
                            incorrectClick("add-new-note", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-note',
                    event: 'click',
                    description: 'We need to click on the Add New Note button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-close").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-note-title");
                        setTimeout( function() {
                            incorrectClick("modal-note-title", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-title',
                    event: 'click',
                    description: 'We need to click in the Title field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 4
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#modal-note-content").prop("disabled",true);

                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-note-title").on("input", function() {
                                if (this.value.length < 7){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-note-title");
                    },
                    selector: '#modal-note-title',
                    event: 'click',
                    event_type: 'next',
                    description:'Add the title ("DMV List") and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-content").prop("disabled",false);
                            $("#modal-note-title").prop("disabled",true);
                        })
                        resetTimer("modal-note-content");
                        setTimeout( function() {
                            incorrectClick("modal-note-content", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-content',
                    event: 'click',
                    description: 'We need to click in the Content field.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            console.log("Step 6");
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#modal-note-content").on("input", function() {
                                if (this.value.length < 15){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("modal-note-content");
                    },
                    selector: '#modal-note-content',
                    event: 'click',
                    event_type: 'next',
                    description:'Add the content and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            // parent.hideHint();
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-title").prop("disabled",true);
                            $("#modal-note-save").css("cssText", "pointer-events: auto !important;");
                            console.log("Step 7");
                        })
                        resetTimer("modal-note-save");
                        setTimeout( function() {
                            incorrectClick("modal-note-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-save',
                    event: 'click',
                    description: 'We need to click Save to store the data.',
                    shape: 'rectangle',
                    timeout: 100,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            console.log("Step 8");
                            parent.hideHint();
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-close").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("modal-note-close");
                        setTimeout( function() {
                            incorrectClick("modal-note-close", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-close',
                    event: 'click',
                    description: 'We need to click Close.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#sort-button',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 230
        case 15:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#folder-3").prop("disabled",true);
                            $("#folder-edit-3").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("sort-button");
                        setTimeout( function() {
                            incorrectClick("sort-button", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#sort-button',
                    event: 'click',
                    description: 'We need to click in the Sort By box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#sort-relevant").css("cssText", "pointer-events: none !important;");
                            $("#sort-modal-close").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("sort-alphabetical");
                        setTimeout( function() {
                            incorrectClick("sort-alphabetical", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#sort-alphabetical',
                    event: 'click',
                    description: 'We need to click A-Z (alphabetical order).',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#folder-2").prop("disabled",false);
                            $("#sort-button").prop("disabled",true);
                            // This doesn't seem to be working
                            $("#folder-edit-2").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            // $("#folder-edit-2").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("folder-2");
                        setTimeout( function() {
                            incorrectClick("folder-2", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-2',
                    event: 'click',
                    description: 'We need to click on Lawn Ideas folder.',
                    shape: 'rectangle',
                    waitForExistence: '#folder-2',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#note-search").prop("disabled",false);
                            $("#sort-button").prop("disabled",true);
                            $("#note-list").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#folder-3").prop("disabled",true);
                            $("#note-view-1").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-view-2").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-view-3").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-view-4").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-1").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-2").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-3").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                            $("#note-4").prop("disabled",true).css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("note-search");
                        setTimeout( function() {
                            incorrectClick("note-search", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: 'We need to click in the search box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#note-search").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("note-search");
                    },
                    selector: '#note-search',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Tree" into the search box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 233
        case 16:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#note-search").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#folder-3").prop("disabled",true);
                            $("#folder-edit-3").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("sort-button");
                        setTimeout( function() {
                            incorrectClick("sort-button", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#sort-button',
                    event: 'click',
                    description: 'We need to click in the Sort By box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#sort-relevant").css("cssText", "pointer-events: none !important;");
                            $("#sort-modal-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("sort-alphabetical");
                        setTimeout( function() {
                            incorrectClick("sort-alphabetical", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#sort-alphabetical',
                    event: 'click',
                    description: 'We need to click A-Z (alphabetical order).',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#folder-2").prop("disabled",false);
                            // This doesn't seem to be working
                            $("#folder-edit-2").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("folder-2");
                        setTimeout( function() {
                            incorrectClick("folder-2", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#folder-2',
                    event: 'click',
                    description: 'We need to click on Holiday Gifts folder.',
                    shape: 'rectangle',
                    waitForExistence: '#folder-2',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#sort-button").prop("disabled",true);
                            $("#note-search").prop("disabled",false);
                            $("#note-view-1").prop("disabled",false);
                            $("#note-view-2").prop("disabled",false);
                            $("#note-view-3").prop("disabled",false);
                            $("#note-view-4").prop("disabled",false);
                            $("#note-1").prop("disabled",false);
                            $("#note-2").prop("disabled",false);
                            $("#note-3").prop("disabled",false);
                            $("#note-4").prop("disabled",false);
                        })
                        startTimer("note-search");
                        setTimeout( function() {
                            incorrectClick("note-search", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: 'We need to click in the search box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#note-search").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("note-search");
                    },
                    selector: '#note-search',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Lori" into the search box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 239
        case 17:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#note-search").prop("disabled",true);
                            $("#sort-button").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#folder-3").prop("disabled",true);
                            $("#folder-edit-3").css("cssText", "pointer-events: none !important;");
                            $("#note-1").prop("disabled",true);
                            $("#note-view-1").css("cssText", "pointer-events: none !important;");
                            $("#note-2").css("cssText", "pointer-events: none !important;");
                            $("#note-view-2").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("note-view-2");
                        setTimeout( function() {
                            incorrectClick("note-view-2", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#note-view-2',
                    event: 'click',
                    description: 'Click View on "Post Office Trip" note.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-title").prop("disabled",true);
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-move-note").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-save");
                        setTimeout( function() {
                            incorrectClick("modal-note-save", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-save',
                    event: 'click',
                    description: 'We need to click on Edit button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-delete");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-delete',
                    event: 'click',
                    description: 'We need to click Delete button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-delete-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-delete-close");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete-close", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-delete-close',
                    event: 'click',
                    description: 'We need to click Confirm button.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){

                        })
                        startTimer("modal-note-delete-delete");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete-delete", 5, quiz_num);
                        }, 10);

                        $("#modal-note-delete-delete").on("click", () => {
                            // Rename the id, because we want to start the next step
                            // when the network request finishes and displays the updated notes
                            // otherwise, the next step will start because of the old `note-1` already
                            // being in the UI
                            $("#note-1").attr("id", "note-1-old");
                        });
                    },
                    selector: '#modal-note-delete-delete',
                    event: 'click',
                    description: 'We need to click Delete button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#note-1").css("cssText", "pointer-events: none !important;");
                            $("#note-view-1").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("note-view-1");
                        setTimeout( function() {
                            incorrectClick("note-view-1", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#note-view-1',
                    event: 'click',
                    description: 'We need to click View on "Chocolate Chip Cookies" note.',
                    shape: 'rectangle',
                    waitForExistence: '#note-1',
                    timeout: 2000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-move-note").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("modal-note-move-note");
                        setTimeout( function() {
                            incorrectClick("modal-note-move-note", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-move-note',
                    event: 'click',
                    description: 'We need to click Move Note button.',
                    shape: 'rectangle',
                    timeout: 500,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-move-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("test-folder-list");
                        setTimeout( function() {
                            incorrectClick("test-folder-list", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#test-folder-list',
                    event: 'click',
                    description: 'Click on Cookie Recipes folder',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                        })
                        startTimer("modal-note-move-move");
                        setTimeout( function() {
                            incorrectClick("modal-note-move-move", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-move-move',
                    event: 'click',
                    description: 'We need to click on Move button',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',

                }
            ];
            break;

        // Page 242
        case 18:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#note-search").prop("disabled",true);
                            $("#sort-button").prop("disabled",true);
                            $("#folder-1").prop("disabled",true);
                            $("#folder-2").prop("disabled",true);
                            $("#folder-3").prop("disabled",true);
                            $("#folder-edit-3").css("cssText", "pointer-events: none !important;");
                            $("#note-1").prop("disabled",true);
                            $("#note-view-1").css("cssText", "pointer-events: none !important;");
                            $("#note-2").css("cssText", "pointer-events: none !important;");
                            $("#note-view-2").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("note-view-2");
                        setTimeout( function() {
                            incorrectClick("note-view-2", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#note-view-2',
                    event: 'click',
                    description: 'Click View on "Tree Farm" note.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-title").prop("disabled",true);
                            $("#modal-note-content").prop("disabled",true);
                            $("#modal-note-move-note").css("cssText", "pointer-events: none !important;");
                            $("#modal-note-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-save");
                        setTimeout( function() {
                            incorrectClick("modal-note-save", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-save',
                    event: 'click',
                    description: 'We need to click on Edit button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-delete");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-delete',
                    event: 'click',
                    description: 'We need to click Delete button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-delete-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("modal-note-delete-close");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete-close", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-delete-close',
                    event: 'click',
                    description: 'We need to click Confirm button.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){

                        })
                        startTimer("modal-note-delete-delete");
                        setTimeout( function() {
                            incorrectClick("modal-note-delete-delete", 5, quiz_num);
                        }, 10);

                        $("#modal-note-delete-delete").on("click", () => {
                            $("#note-1").attr("id", "note-1-old");
                        });
                    },
                    selector: '#modal-note-delete-delete',
                    event: 'click',
                    description: 'We need to click Delete button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#note-1").css("cssText", "pointer-events: none !important;");
                            $("#note-view-1").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("note-view-1");
                        setTimeout( function() {
                            incorrectClick("note-view-1", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#note-view-1',
                    event: 'click',
                    description: 'We need to click View on "Ginger Snap Cookies" note.',
                    shape: 'rectangle',
                    waitForExistence: '#note-1',
                    timeout: 2000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#modal-note-move-note").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("modal-note-move-note");
                        setTimeout( function() {
                            incorrectClick("modal-note-move-note", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-move-note',
                    event: 'click',
                    description: 'We need to click Move Note button.',
                    shape: 'rectangle',
                    timeout: 500,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                            $("#modal-note-move-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("test-folder-list");
                        setTimeout( function() {
                            incorrectClick("test-folder-list", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#test-folder-list',
                    event: 'click',
                    description: 'Click on Cookie Recipes folder',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            parent.hideHint();
                        })
                        startTimer("modal-note-move-move");
                        setTimeout( function() {
                            incorrectClick("modal-note-move-move", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-note-move-move',
                    event: 'click',
                    description: 'We need to click on Move button',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#note-search',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 405
        case 19:
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").css("cssText", "pointer-events: none !important;");
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                            $("#note-search").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").css("cssText", "pointer-events: none !important;");
                            $("#folder-2").css("cssText", "pointer-events: none !important;");
                            $("#folder-3").css("cssText", "pointer-events: none !important;");
                            $("#folder-4").css("cssText", "pointer-events: none !important;");
                            $("#folder-5").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("add-new-note");
                        setTimeout( function() {
                            incorrectClick("add-new-note", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-note',
                    event: 'click',
                    description: 'We need to click on Add New Note.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#noteName").css("cssText", "pointer-events: none !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: none !important;");
                            $("#doctors-modal-note-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteSpecialty");
                        setTimeout( function() {
                            incorrectClick("noteSpecialty", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#noteSpecialty',
                    event: 'click',
                    description: 'We need to click in the Specialty text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".highlight").removeClass("highlight");
                            $("#noteSpecialty").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteSpecialty");
                    },
                    selector: '#noteSpecialty',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Cardiologist" into the text box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#noteName").css("cssText", "pointer-events: auto !important;");
                            $("#noteSpecialty").css("cssText", "pointer-events: none !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteName");
                        setTimeout( function() {
                            incorrectClick("noteName", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#noteName',
                    event: 'click',
                    description: 'We need to click in the Name text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 7
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".highlight").removeClass("highlight");
                            $("#noteName").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteName");
                    },
                    selector: '#noteName',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Dr. Eve" into the Name text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#notePhone").css("cssText", "pointer-events: auto !important;");
                            $("#noteName").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("notePhone");
                        setTimeout( function() {
                            incorrectClick("notePhone", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#notePhone',
                    event: 'click',
                    description: 'We need to click in the Phone Number text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".highlight").removeClass("highlight");
                            $("#notePhone").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("notePhone");
                    },
                    selector: '#notePhone',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type in "555-5555" in phone number box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#noteAddress").css("cssText", "pointer-events: auto !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteAddress");
                        setTimeout( function() {
                            incorrectClick("noteAddress", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#noteAddress',
                    event: 'click',
                    description: 'We need to click in the Address text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".highlight").removeClass("highlight");
                            $("#noteAddress").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteAddress");
                    },
                    selector: '#noteAddress',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type in "2022 Market Street" in Address box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#noteDetails").css("cssText", "pointer-events: auto !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteDetails");
                        setTimeout( function() {
                            incorrectClick("noteDetails", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#noteDetails',
                    event: 'click',
                    description: 'We need to click in the Details text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 13
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".highlight").removeClass("highlight");
                            $("#noteDetails").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteDetails");
                    },
                    selector: '#noteDetails',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type in "This doctor reviews my daily blood pressure log" in Details box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: auto !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("doctors-modal-note-save");
                        setTimeout( function() {
                            incorrectClick("doctors-modal-note-save", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#doctors-modal-note-save',
                    event: 'click',
                    description: 'We need to click the Save button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $(".highlight").removeClass("highlight");
                            $("#doctors-modal-note-close").css("cssText", "pointer-events: auto !important;");
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("doctors-modal-note-close");
                        setTimeout( function() {
                            incorrectClick("doctors-modal-note-close", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#doctors-modal-note-close',
                    event: 'click',
                    description: 'We need to click the Close button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#folder-1',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 408
        case 20:
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").css("cssText", "pointer-events: none !important;");
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                            $("#note-search").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").css("cssText", "pointer-events: none !important;");
                            $("#folder-2").css("cssText", "pointer-events: none !important;");
                            $("#folder-3").css("cssText", "pointer-events: none !important;");
                            $("#folder-4").css("cssText", "pointer-events: none !important;");
                            $("#folder-5").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("add-new-note");
                        setTimeout( function() {
                            incorrectClick("add-new-note", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#add-new-note',
                    event: 'click',
                    description: 'We need to click on Add New Note.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#noteName").css("cssText", "pointer-events: none !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: none !important;");
                            $("#doctors-modal-note-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteSpecialty");
                        setTimeout( function() {
                            incorrectClick("noteSpecialty", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#noteSpecialty',
                    event: 'click',
                    description: 'We need to click in the Specialty text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#noteSpecialty").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteSpecialty");
                    },
                    selector: '#noteSpecialty',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Optometrist" into the text box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#noteName").css("cssText", "pointer-events: auto !important;");
                            $("#noteSpecialty").css("cssText", "pointer-events: none !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteName");
                        setTimeout( function() {
                            incorrectClick("noteName", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#noteName',
                    event: 'click',
                    description: 'We need to click in the Name text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 7
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#noteName").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteName");
                    },
                    selector: '#noteName',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Dr. Brown" into the Name text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#notePhone").css("cssText", "pointer-events: auto !important;");
                            $("#noteName").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("notePhone");
                        setTimeout( function() {
                            incorrectClick("notePhone", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#notePhone',
                    event: 'click',
                    description: 'We need to click in the Phone Number text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#notePhone").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("notePhone");
                    },
                    selector: '#notePhone',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type in "444-4444" in phone number box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#noteAddress").css("cssText", "pointer-events: auto !important;");
                            $("#notePhone").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteAddress");
                        setTimeout( function() {
                            incorrectClick("noteAddress", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#noteAddress',
                    event: 'click',
                    description: 'We need to click in the Address text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#noteAddress").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteAddress");
                    },
                    selector: '#noteAddress',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type in "2023 Main Street" in Address box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#noteDetails").css("cssText", "pointer-events: auto !important;");
                            $("#noteAddress").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("noteDetails");
                        setTimeout( function() {
                            incorrectClick("noteDetails", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#noteDetails',
                    event: 'click',
                    description: 'We need to click in the Details text box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 13
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#noteDetails").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("noteDetails");
                    },
                    selector: '#noteDetails',
                    event: 'click',
                    event_type: 'next',
                    description: 'Type notes in the Details box.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: auto !important;");
                            $("#noteDetails").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("doctors-modal-note-save");
                        setTimeout( function() {
                            incorrectClick("doctors-modal-note-save", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#doctors-modal-note-save',
                    event: 'click',
                    description: 'We need to click the Save button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#doctors-modal-note-close").css("cssText", "pointer-events: auto !important;");
                            $("#doctors-modal-note-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("doctors-modal-note-close");
                        setTimeout( function() {
                            incorrectClick("doctors-modal-note-close", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#doctors-modal-note-close',
                    event: 'click',
                    description: 'We need to click the Close button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#folder-1',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 507
        case 25:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                            $("#note-search").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").css("cssText", "pointer-events: none !important;");
                            $("#folder-2").css("cssText", "pointer-events: none !important;");
                            $("#folder-1").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("today-link");
                        setTimeout( function() {
                            incorrectClick("today-link", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#today-link',
                    event: 'click',
                    description: 'We need to click on the Today link.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 510
        case 26:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                            $("#note-search").css("cssText", "pointer-events: none !important;");
                            $("#sort-button").css("cssText", "pointer-events: none !important;");
                            $("#folder-2").css("cssText", "pointer-events: none !important;");
                            $("#folder-1").css("cssText", "pointer-events: none !important;");
                            $("#add-new-folder").css("cssText", "pointer-events: none !important;");
                            $("#add-new-note").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("today-link");
                        setTimeout( function() {
                            incorrectClick("today-link", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#today-link',
                    event: 'click',
                    description: 'We need to click on the Today link.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        default:
            break;
    }

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
    })
}

// HEALTH VIEW PAGE
function healthView(quiz_num) {

    switch (quiz_num) {
        case 19:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").css("cssText", "pointer-events: none !important;");
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("medicalInfo");
                        setTimeout( function() {
                            incorrectClick("medicalInfo", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#medicalInfo',
                    event: 'click',
                    description: 'We need to click on Medical Information.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 20:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").css("cssText", "pointer-events: none !important;");
                            $("#calendar-link").css("cssText", "pointer-events: none !important;");
                            $("#health-link").css("cssText", "pointer-events: none !important;");
                            $("#notes-link").css("cssText", "pointer-events: none !important;");
                            $("#help-link").css("cssText", "pointer-events: none !important;");
                            $("#healthActivities").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("medicalInfo");
                        setTimeout( function() {
                            incorrectClick("medicalInfo", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#medicalInfo',
                    event: 'click',
                    description: 'We need to click on Medical Information.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 419
        case 21:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#medicalInfo").removeAttr("onclick");
                        })
                        startTimer("healthActivities");
                        setTimeout( function() {
                            incorrectClick("healthActivities", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#healthActivities',
                    event: 'click',
                    description: 'We need to click on Tracked Health Activities.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#weightButton").removeAttr("onclick");
                            $("#bpButton").removeAttr("onclick");
                            $("#physicalButton").removeAttr("onclick");
                            $("#cognitiveButton").removeAttr("onclick");
                            $("#wbButton").removeAttr("onclick");
                            $("#ctButton").removeAttr("onclick");
                            $("#hrButton").removeAttr("onclick");
                            $("#erButton").removeAttr("onclick");
                            $("#trackedModalCancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("medicationsButton");
                        setTimeout( function() {
                            incorrectClick("medicationsButton", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#medicationsButton',
                    event: 'click',
                    description: 'We need to click on Daily Medications.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#time-input-1").prop("disabled",true);
                            $("#time-input-2").prop("disabled",true);
                            $("#time-input-3").prop("disabled",true);
                            $("#time-input-4").prop("disabled",true);
                            $("#titleMorning").prop("disabled",true);
                            $("#titleNoon").prop("disabled",true);
                            $("#titleEvening").prop("disabled",true);
                            $("#titleNight").prop("disabled",true);
                            $("#descriptionNoon").css("cssText", "pointer-events: none !important;");
                            $("#descriptionEvening").css("cssText", "pointer-events: none !important;");
                            $("#descriptionNight").css("cssText", "pointer-events: none !important;");
                            $("#medicationsModalClose").css("cssText", "pointer-events: none !important;");
                            $("#medicationsModalSave").css("cssText", "pointer-events: none !important;");
                            $("#checkMorning").css("cssText", "pointer-events: none !important;");
                            $("#checkNoon").css("cssText", "pointer-events: none !important;");
                            $("#checkEvening").css("cssText", "pointer-events: none !important;");
                            $("#checkNight").css("cssText", "pointer-events: none !important;");
                            $("#descriptionMorning").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("descriptionMorning");
                        setTimeout( function() {
                            incorrectClick("descriptionMorning", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#descriptionMorning',
                    event: 'click',
                    description: 'We need to click Description in 8:00am column.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){

                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#descriptionMorning").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("descriptionMorning");
                    },
                    selector: '#descriptionMorning',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Daily Vitamins" into the description box and press Next',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#time-input-1").prop("disabled",false);
                        })
                        resetTimer("time-input-1");
                        setTimeout( function() {
                            incorrectClick("time-input-1", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#time-input-1',
                    event: 'click',
                    description: 'We need to click the Morning time (8:00am).',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#hourRowOne").css("cssText", "pointer-events: none !important;");
                            $("#hourRowThree").css("cssText", "pointer-events: none !important;");
                            $("#minRowOne").css("cssText", "pointer-events: none !important;");
                            $("#minRowTwo").css("cssText", "pointer-events: none !important;");
                            $("#minRowThree").css("cssText", "pointer-events: none !important;");
                            $("#timeAM").css("cssText", "pointer-events: none !important;");
                            $("#timePM").css("cssText", "pointer-events: none !important;");
                            $("#hourFive").css("cssText", "pointer-events: none !important;");
                            $("#hourSix").css("cssText", "pointer-events: none !important;");
                            $("#hourEight").css("cssText", "pointer-events: none !important;");
                            $(".modal-backdrop").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("hourSeven");
                        setTimeout( function() {
                            incorrectClick("hourSeven", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#hourSeven',
                    event: 'click',
                    description: 'We need to click the Hour 7.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#minRowOne").css("cssText", "pointer-events: auto !important;");
                            $("#hourRowTwo").css("cssText", "pointer-events: none !important;");
                            $("#minFive").css("cssText", "pointer-events: none !important;");
                            $("#minTen").css("cssText", "pointer-events: none !important;");
                            $("#minFifteen").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("minZero");
                        setTimeout( function() {
                            incorrectClick("minZero", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#minZero',
                    event: 'click',
                    description: 'We need to click the Min 00.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#timeAMLabel").css("cssText", "pointer-events: auto !important;");
                            $("#timeAM").css("cssText", "pointer-events: auto !important;");
                            $("#minRowOne").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("timeAMLabel");
                        setTimeout( function() {
                            incorrectClick("timeAMLabel", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#timeAM',
                    event: 'click',
                    description: 'We need to click on AM.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#timeSave").css("cssText", "pointer-events: auto !important;");
                            $("#timeAMLabel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("timeSave");
                        setTimeout( function() {
                            incorrectClick("timeSave", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#timeSave',
                    event: 'click',
                    description: 'We need to click the Save button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#checkMorning").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("checkMorning");
                        setTimeout( function() {
                            incorrectClick("checkMorning", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#checkMorning',
                    event: 'click',
                    description: 'We need to click the Morning Turn On switch.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#medicationsModalSave").css("cssText", "pointer-events: auto !important;");
                            $("#checkMorning").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("medicationsModalSave");
                        setTimeout( function() {
                            incorrectClick("medicationsModalSave", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#medicationsModalSave',
                    event: 'click',
                    description: 'We need to Save the Medication Schedule.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#medicationsModalClose',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        // Page 422
        case 22:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#today-link").removeAttr("onclick");
                            $("#calendar-link").removeAttr("onclick");
                            $("#health-link").removeAttr("onclick");
                            $("#notes-link").removeAttr("onclick");
                            $("#help-link").removeAttr("onclick");
                            $("#medicalInfo").removeAttr("onclick");
                        })
                        startTimer("healthActivities");
                        setTimeout( function() {
                            incorrectClick("healthActivities", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#healthActivities',
                    event: 'click',
                    description: 'We need to click on Tracked Health Activities.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#weightButton").removeAttr("onclick");
                            $("#bpButton").removeAttr("onclick");
                            $("#physicalButton").removeAttr("onclick");
                            $("#cognitiveButton").removeAttr("onclick");
                            $("#wbButton").removeAttr("onclick");
                            $("#ctButton").removeAttr("onclick");
                            $("#hrButton").removeAttr("onclick");
                            $("#erButton").removeAttr("onclick");
                            $("#trackedModalCancel").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("medicationsButton");
                        setTimeout( function() {
                            incorrectClick("medicationsButton", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#medicationsButton',
                    event: 'click',
                    description: 'We need to click on Daily Medications.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#time-input-1").prop("disabled",true);
                            $("#time-input-2").prop("disabled",true);
                            $("#time-input-3").prop("disabled",true);
                            $("#time-input-4").prop("disabled",true);
                            $("#titleMorning").prop("disabled",true);
                            $("#titleNoon").prop("disabled",true);
                            $("#titleEvening").prop("disabled",true);
                            $("#titleNight").prop("disabled",true);
                            $("#descriptionNoon").css("cssText", "pointer-events: none !important;");
                            $("#descriptionEvening").css("cssText", "pointer-events: none !important;");
                            $("#descriptionNight").css("cssText", "pointer-events: none !important;");
                            $("#medicationsModalClose").css("cssText", "pointer-events: none !important;");
                            $("#medicationsModalSave").css("cssText", "pointer-events: none !important;");
                            $("#checkMorning").css("cssText", "pointer-events: none !important;");
                            $("#checkNoon").css("cssText", "pointer-events: none !important;");
                            $("#checkEvening").css("cssText", "pointer-events: none !important;");
                            $("#checkNight").css("cssText", "pointer-events: none !important;");
                            $("#descriptionMorning").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("descriptionMorning");
                        setTimeout( function() {
                            incorrectClick("descriptionMorning", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#descriptionMorning',
                    event: 'click',
                    description: 'We need to click Description in 8:00am column.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){

                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#descriptionMorning").on("input", function() {
                                if (this.value.length < 4){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block;");
                                }
                            });
                        });
                        resetTimer("descriptionMorning");
                    },
                    selector: '#descriptionMorning',
                    event: 'click',
                    event_type: 'next',
                    description:'Type "Fiber Supplement" into the description box and press Next',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#time-input-1").prop("disabled",false);
                        })
                        resetTimer("time-input-1");
                        setTimeout( function() {
                            incorrectClick("time-input-1", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#time-input-1',
                    event: 'click',
                    description: 'We need to click the Morning time (8:00am).',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#hourRowOne").css("cssText", "pointer-events: none !important;");
                            $("#hourRowTwo").css("cssText", "pointer-events: none !important;");
                            $("#minRowOne").css("cssText", "pointer-events: none !important;");
                            $("#minRowTwo").css("cssText", "pointer-events: none !important;");
                            $("#minRowThree").css("cssText", "pointer-events: none !important;");
                            $("#timeAM").css("cssText", "pointer-events: none !important;");
                            $("#timePM").css("cssText", "pointer-events: none !important;");
                            $("#hourFive").css("cssText", "pointer-events: none !important;");
                            $("#hourSix").css("cssText", "pointer-events: none !important;");
                            $("#hourEight").css("cssText", "pointer-events: none !important;");
                            $(".modal-backdrop").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("hourNine");
                        setTimeout( function() {
                            incorrectClick("hourNine", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#hourNine',
                    event: 'click',
                    description: 'We need to click the Hour 9.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#minRowOne").css("cssText", "pointer-events: auto !important;");
                            $("#hourRowThree").css("cssText", "pointer-events: none !important;");
                            $("#minFive").css("cssText", "pointer-events: none !important;");
                            $("#minTen").css("cssText", "pointer-events: none !important;");
                            $("#minFifteen").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("minZero");
                        setTimeout( function() {
                            incorrectClick("minZero", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#minZero',
                    event: 'click',
                    description: 'We need to click the Min 00.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#timeAMLabel").css("cssText", "pointer-events: auto !important;");
                            $("#timeAM").css("cssText", "pointer-events: auto !important;");
                            $("#minRowOne").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("timeAMLabel");
                        setTimeout( function() {
                            incorrectClick("timeAMLabel", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#timeAM',
                    event: 'click',
                    description: 'We need to click on AM.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#timeSave").css("cssText", "pointer-events: auto !important;");
                            $("#timeAMLabel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("timeSave");
                        setTimeout( function() {
                            incorrectClick("timeSave", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#timeSave',
                    event: 'click',
                    description: 'We need to click the Save button.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#checkMorning").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("checkMorning");
                        setTimeout( function() {
                            incorrectClick("checkMorning", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#checkMorning',
                    event: 'click',
                    description: 'We need to click the Morning Turn On switch.',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#medicationsModalSave").css("cssText", "pointer-events: auto !important;");
                            $("#checkMorning").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("medicationsModalSave");
                        setTimeout( function() {
                            incorrectClick("medicationsModalSave", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#medicationsModalSave',
                    event: 'click',
                    description: 'We need to Save the Medication Schedule.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#medicationsModalClose',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;


    }


    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
    })
}


// DAY VIEW PAGE
function dayView(quiz_num) { 

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {
        case 1: case 2: case 3: case 4: // SKILLS QUIZ 1,2,3,4 -----------------------------------------------------------------------------------------------------------------
            // array of step(s)
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                        })
                        startTimer("p-add");
                        setTimeout( function() {
                            incorrectClick("p-add", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#p-add',
                    event: 'click',
                    description: 'We need to select the Add Entry/Event button in order to create the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 5: case 6: // SKILLS QUIZ 5,6 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1 
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                        })
                        startTimer("day-p-2");
                        setTimeout( function() {
                            incorrectClick("day-p-2", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#day-p-2',
                    event: 'click',
                    description: 'We need to access the Calendar Page. This step allows you to search for the date of the event.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;

        case 7: // SKILLS QUIZ 7 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $("#new-event-link").removeAttr("onclick");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 8: // SKILLS QUIZ 8 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        case 9: // SKILLS QUIZ 9 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                                $("iframe").contents().find("#event-2-view").css("cssText", "pointer-events: none !important;");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Laundry \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                                $("iframe").contents().find("#event-2-view").css("cssText", "pointer-events: none !important;");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Empty Dishwasher \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        case 19:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#p-add").removeAttr("onclick");
                        })
                        startTimer("day-a-3");
                        setTimeout( function() {
                            incorrectClick("day-a-3", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#day-a-3',
                    event: 'click',
                    description: 'We need to access the Health Page.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        case 20:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#p-add").removeAttr("onclick");
                        })
                        startTimer("day-a-3");
                        setTimeout( function() {
                            incorrectClick("day-a-3", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#day-a-3',
                    event: 'click',
                    description: 'We need to access the Health Page.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;

        case 21:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#p-add").removeAttr("onclick");
                        })
                        startTimer("day-a-3");
                        setTimeout( function() {
                            incorrectClick("day-a-3", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#day-a-3',
                    event: 'click',
                    description: 'We need to access the Health Page.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        case 22:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#p-add").removeAttr("onclick");
                        })
                        startTimer("day-a-3");
                        setTimeout( function() {
                            incorrectClick("day-a-3", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#day-a-3',
                    event: 'click',
                    description: 'We need to access the Health Page.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;

        // Page 429
        case 23:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        // Page 432
        case 24:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 507
        case 25:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onAfterLoad: function() {
                        $("#todo-view-2 .js-view").on("click", (event) => {
                            return false;
                        });

                        $("#day-div-1").css("cssText", "pointer-events: none !important;");
                        $("#day-div-2").css("cssText", "pointer-events: none !important;");
                        $("#day-div-3").css("cssText", "pointer-events: none !important;");
                        $("#day-div-4").css("cssText", "pointer-events: none !important;");
                        $("#day-help").css("cssText", "pointer-events: none !important;");
                        $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                        $("#todo-view-1").css("cssText", "pointer-events: none !important;");
                        $("#todo-view-3").css("cssText", "pointer-events: none !important;");

                        startTimer("todo-view-2");
                        setTimeout( function() {
                            incorrectClick("todo-view-2", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#todo-view-2',
                    event: 'click',
                    description: 'We need to select \"Walk to Library\"',
                    shape: 'rectangle',
                    timeout: 0,
                    waitForExistence: '#todo-view-2',
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#goalInputCancel").css("cssText", "pointer-events: none !important;");
                            $("#goalInputSaveAndView").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("goalInput");
                        setTimeout( function() {
                            incorrectClick("goalInput", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#goalInput',
                    event: 'click',
                    description: 'We need to click on the \"Tap Here\" input',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("keypad-three");
                        setTimeout( function() {
                            incorrectClick("keypad-three", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-three',
                    event: 'click',
                    description: 'We need to click on the 3 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'We need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#goalInputCancel").css("cssText", "pointer-events: none !important;");
                            $("#goalInputSaveAndView").css("cssText", "pointer-events: none !important;");
                            $("#goalInput").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("goalInputSave");
                        setTimeout( function() {
                            incorrectClick("goalInputSave", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#goalInputSave',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onAfterLoad: function() {
                        $("#todo-container").on("reload", () => {
                            console.log("reloaded");
                            $("#todo-view-3 .js-view").on("click", (event) => {
                                return false;
                            });

                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                            $("#todo-view-1").css("cssText", "pointer-events: none !important;");
                            $("#todo-view-2").css("cssText", "pointer-events: none !important;");
                            $("#todo-view-3").css("cssText", "pointer-events: auto !important;");

                            startTimer("todo-view-3");
                            setTimeout( function() {
                                incorrectClick("todo-view-3", 8, quiz_num);
                            }, 10);
                        })
                    },
                    selector: '#todo-view-3',
                    event: 'click',
                    description: 'We need to click on \"Gratitude Journal\"',
                    shape: 'rectangle',
                    timeout: 2000,
                    waitForExistence: '#todo-view-3',
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#goalInputCancel").css("cssText", "pointer-events: none !important;");
                            $("#goalInputSave").css("cssText", "pointer-events: none !important;");
                            $("#goalInput").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("goalInput");
                        setTimeout( function() {
                            incorrectClick("goalInput", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#goalInput',
                    event: 'click',
                    description: 'We need to click on \"Tap Here\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                            $("#keypad-one").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("keypad-one");
                        setTimeout( function() {
                            incorrectClick("keypad-one", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-one',
                    event: 'click',
                    description: 'We need to click on the 1 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#goalInputCancel").css("cssText", "pointer-events: none !important;");
                            $("#goalInput").css("cssText", "pointer-events: none !important;");
                            $("#goalInputSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("goalInputSave");
                        setTimeout( function() {
                            incorrectClick("goalInputSave", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#goalInputSave',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#todo-view-2',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }


            ];
            break;
        // Page 510
        case 26:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onAfterLoad: function() {
                        $("#todo-view-2 .js-view").on("click", (event) => {
                            return false;
                        });

                        $("#day-div-1").css("cssText", "pointer-events: none !important;");
                        $("#day-div-2").css("cssText", "pointer-events: none !important;");
                        $("#day-div-3").css("cssText", "pointer-events: none !important;");
                        $("#day-div-4").css("cssText", "pointer-events: none !important;");
                        $("#day-help").css("cssText", "pointer-events: none !important;");
                        $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                        $("#todo-view-1").css("cssText", "pointer-events: none !important;");
                        $("#todo-view-3").css("cssText", "pointer-events: none !important;");

                        startTimer("todo-view-2");
                        setTimeout( function() {
                            incorrectClick("todo-view-2", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#todo-view-2',
                    event: 'click',
                    description: 'We need to select \"Blood Pressure Reading\" on the right hand side',
                    shape: 'rectangle',
                    timeout: 0,
                    waitForExistence: '#todo-view-2',
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: none !important;");
                            $("#blood-pressure-cancel").css("cssText", "pointer-events: none !important;");
                            $("#blood-pressure-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("input-blood-pressure-systolic");
                        setTimeout( function() {
                            incorrectClick("input-blood-pressure-systolic", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#input-blood-pressure-systolic',
                    event: 'click',
                    description: 'We need to click on the \"Tap Here\" under Systolic',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("keypad-one");
                        setTimeout( function() {
                            incorrectClick("keypad-one", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-one',
                    event: 'click',
                    description: 'We need to click on the 1 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-three").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("keypad-three");
                        setTimeout( function() {
                            incorrectClick("keypad-three", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-three',
                    event: 'click',
                    description: 'We need to click on the 3 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'We need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#blood-pressure-cancel").css("cssText", "pointer-events: none !important;");
                            $("#input-blood-pressure-systolic").css("cssText", "pointer-events: none !important;");
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("input-blood-pressure-diastolic");
                        setTimeout( function() {
                            incorrectClick("input-blood-pressure-diastolic", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#input-blood-pressure-diastolic',
                    event: 'click',
                    description: 'We need to click on the \"Tap Here\" under Diastolic',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: auto !important;");
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("keypad-eight");
                        setTimeout( function() {
                            incorrectClick("keypad-eight", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-eight',
                    event: 'click',
                    description: 'We need to click on the 8 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'We need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#blood-pressure-cancel").css("cssText", "pointer-events: none !important;");
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: none !important;");
                            $("#blood-pressure-save-and-view").css("cssText", "pointer-events: none !important;");
                            $("#blood-pressure-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("blood-pressure-save");
                        setTimeout( function() {
                            incorrectClick("blood-pressure-save", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#blood-pressure-save',
                    event: 'click',
                    description: 'We need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 13
                    onAfterLoad: function() {
                        $("#todo-container").on("reload", () => {
                            console.log("reloaded");
                            $("#todo-view-1 .js-view").on("click", (event) => {
                                return false;
                            });

                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");
                            $("#todo-view-1").css("cssText", "pointer-events: auto !important;");
                            $("#todo-view-2").css("cssText", "pointer-events: none !important;");
                            $("#todo-view-3").css("cssText", "pointer-events: none !important;");

                            startTimer("todo-view-1");
                            setTimeout( function() {
                                incorrectClick("todo-view-1", 13, quiz_num);
                            }, 10);
                        })
                    },
                    selector: '#todo-view-1',
                    event: 'click',
                    description: 'We need to click on \"Morning Medications\"',
                    shape: 'rectangle',
                    timeout: 2000,
                    waitForExistence: '#todo-view-1',
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#health-tracking-modal-save").css("cssText", "pointer-events: none !important;");
                            $("#health-tracking-modal-cancel").css("cssText", "pointer-events: none !important;");
                            $("#health-tracking-modal-save-and-view").css("cssText", "pointer-events: none !important;");
                            $("#health-tracking-yes").css("cssText", "pointer-events: auto !important;");

                            $("#health-tracking-yes-label").click(function(){
                                $('#health-tracking-yes-label').addClass('active');
                                $('#health-tracking-no-label').removeClass('active');
                            });

                        })
                        resetTimer("health-tracking-yes-label");
                        setTimeout( function() {
                            incorrectClick("health-tracking-yes-label", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#health-tracking-yes-label',
                    event: 'click',
                    description: 'We need to click on \"Yes\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#health-tracking-modal-save").css("cssText", "pointer-events: auto !important;");
                            $("#health-tracking-yes").css("cssText", "pointer-events: none !important;");
                            $("#health-tracking-no").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("health-tracking-modal-save");
                        setTimeout( function() {
                            incorrectClick("health-tracking-modal-save", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#health-tracking-modal-save',
                    event: 'click',
                    description: 'We need to click on \"Save\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#todo-view-2',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }


            ];
            break;

        // Page 526
        case 27:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                            waitForExistence({selectors: ["#todo-view-1"]}, () => {
                                // Listen for clicks on the event row
                                $("#todo-view-1").on("click", (event) => {
                                    // If it is the view button that was clicked
                                    if (event.target.id === "event-1-view") {
                                        // Allow normal event handling
                                        return true;
                                    } else {
                                        // Otherwise, don't let anything else handle the event
                                        // same as event.preventDefault()
                                        return false;
                                    }
                                });
                            });
                        })
                        startTimer("event-1-view");
                        setTimeout( function() {
                            incorrectClick("event-1-view", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#event-1-view',
                    event: 'click',
                    description: 'We need to select \"Optimism Rating\" View button',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#eventViewCancel").css("cssText", "pointer-events: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'click',
                    description: 'We need to click on the \"Edit\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;
        // Page 529
        case 28:
            var enjoyhint_script_data = [
                {
                    // Step 1
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                            waitForExistence({selectors: ["#todo-view-1"]}, () => {
                                $("#todo-view-1").on("click", (event) => {
                                    if (event.target.id === "event-1-view") {
                                        return true;
                                    } else {
                                        return false;
                                    }
                                });
                            });

                        })
                        startTimer("event-1-view");
                        setTimeout( function() {
                            incorrectClick("event-1-view", 1, quiz_num);
                        }, 10);
                    },
                    selector: '#event-1-view',
                    event: 'click',
                    description: 'We need to select \"Loneliness Rating\" View button',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#eventViewCancel").css("cssText", "pointer-events: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'click',
                    description: 'We need to click on the \"Edit\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;

    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
    })
}

// DAY VIEW 2
function dayView2(quiz_num) {

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {

        case 5: case 6: // SKILLS QUIZ 5,6 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-2").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 9: case 10: // SKILLS QUIZ 9,10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").removeClass("highlight");
                            });
                        })
                        startTimer("day-p-2");
                        setTimeout( function() {
                            incorrectClick("day-p-2", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#day-p-2',
                    event: 'click',
                    description: 'We need to access the Calendar Page',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 526
        case 27:
            var enjoyhint_script_data = [
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");

                            $("#todo-view-1").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("todo-view-1");
                        setTimeout( function() {
                            incorrectClick("todo-view-1", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#todo-view-1',
                    event: 'click',
                    description: 'We need to click on \"Optimism Rating\"',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#rating-1").css("cssText", "pointer-events: none !important;");
                            $("#rating-2").css("cssText", "pointer-events: none !important;");
                            $("#rating-3").css("cssText", "pointer-events: none !important;");
                            $("#rating-5").css("cssText", "pointer-events: none !important;");
                            $("#rating-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("rating-4");
                        setTimeout( function() {
                            incorrectClick("rating-4", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#rating-4',
                    event: 'click',
                    description: 'We need to click on \"4\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#rating-save").css("cssText", "pointer-events: none !important;");
                            $("#rating-cancel").css("cssText", "pointer-events: none !important;");
                            $("#rating-2").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("rating-save-and-view");
                        setTimeout( function() {
                            incorrectClick("rating-save-and-view", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#rating-save-and-view',
                    event: 'click',
                    description: 'We need to click on \"Save and View Graph\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;
        // Page 529
        case 28:
            var enjoyhint_script_data = [
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-div-1").css("cssText", "pointer-events: none !important;");
                            $("#day-div-2").css("cssText", "pointer-events: none !important;");
                            $("#day-div-3").css("cssText", "pointer-events: none !important;");
                            $("#day-div-4").css("cssText", "pointer-events: none !important;");
                            $("#day-help").css("cssText", "pointer-events: none !important;");
                            $("#add-entry-event").css("cssText", "pointer-events: none !important;");
                            
                            $("#todo-view-1").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("todo-view-1");
                        setTimeout( function() {
                            incorrectClick("todo-view-1", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#todo-view-1',
                    event: 'click',
                    description: 'We need to click on \"Loneliness Rating\"',
                    shape: 'rectangle',
                    timeout: 1000,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#rating-1").css("cssText", "pointer-events: none !important;");
                            $("#rating-4").css("cssText", "pointer-events: none !important;");
                            $("#rating-3").css("cssText", "pointer-events: none !important;");
                            $("#rating-5").css("cssText", "pointer-events: none !important;");
                            $("#rating-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("rating-2");
                        setTimeout( function() {
                            incorrectClick("rating-2", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#rating-2',
                    event: 'click',
                    description: 'We need to click on \"2\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#rating-save").css("cssText", "pointer-events: none !important;");
                            $("#rating-cancel").css("cssText", "pointer-events: none !important;");
                            $("#rating-2").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("rating-save-and-view");
                        setTimeout( function() {
                            incorrectClick("rating-save-and-view", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#rating-save-and-view',
                    event: 'click',
                    description: 'We need to click on \"Save and View Graph\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;

    } // end of switch 

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
};

// DAY VIEW 3
function dayView3(quiz_num) {

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {
        case 9: // SKILLS QUIZ 9 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Mail Letter to Sarah \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").addClass("highlight");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Pick up Perscription \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// DAY VIEW 4
function dayView4(quiz_num) {

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {
        case 9: case 10:
            var enjoyhint_script_data = [
                {
                    // Step 24
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-1-view").removeClass("highlight");
                            });
                        })
                        startTimer("day-p-2");
                        setTimeout( function() {
                            incorrectClick("day-p-2", 24, quiz_num);
                        }, 10);
                    },
                    selector: '#day-p-2',
                    event: 'click',
                    description: 'We need to access the Calendar Page',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
    } // end of switch 

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// DAY VIEW 5
function dayView5(quiz_num) {

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {
        case 9: // SKILLS QUIZ 9 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 26
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-3-view").addClass("highlight");
                                $("iframe").contents().find("#event-2-view").css("cssText", "pointer-events: none !important;");
                                $("iframe").contents().find("#event-1-view").css("cssText", "pointer-events: none !important;");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 26, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Bake Apple Pie \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 26
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#day-a-1").removeAttr("onclick");
                            $("#day-a-3").removeAttr("onclick");
                            $("#day-a-4").removeAttr("onclick");
                            $("#new-event-link").removeAttr("onclick");
                            $("#day-help").removeAttr("onclick");
                            $("#time-frame").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#eventViewDelete").css("cssText", "pointer-events: none !important;");
                            $('iframe').load(function() {
                                $("iframe").contents().find("#event-3-view").addClass("highlight");
                                $("iframe").contents().find("#event-2-view").css("cssText", "pointer-events: none !important;");
                                $("iframe").contents().find("#event-1-view").css("cssText", "pointer-events: none !important;");
                            });
                        })
                        startTimer("eventViewEdit");
                        setTimeout( function() {
                            incorrectClick("eventViewEdit", 26, quiz_num);
                        }, 10);
                    },
                    selector: '#eventViewEdit',
                    event: 'next',
                    event_type: 'next',
                    description: 'Select the Bake Cookies \"View\" button and then click \"Edit\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// CALENDAR PAGE
function calendarView(quiz_num) {

    // switch statement to determine steps based off quiz_num
    switch (quiz_num) {
        case 5: // SKILLS QUIZ 5 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2 
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#cal-page-body").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#right-arrow',
                    event: 'click',
                    description: 'We need to get to July on the calendar. Select the Arrow to do so.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3 
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#right-arrow").addClass("no-highlight");
                            $("#cal-page-body").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("6-3-2021");
                        setTimeout( function() {
                            incorrectClick("6-3-2021", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#6-3-2021',
                    event: 'click',
                    description: 'Select July 3rd to navigate to that day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        case 6: // SKILLS QUIZ 6 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2 
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#cal-page-body").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#right-arrow',
                    event: 'click',
                    description: 'We need to get to August on the calendar. Select the Arrow to do so.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 2-1 
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#right-arrow").removeClass("highlight");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#right-arrow',
                    event: 'click',
                    description: 'We need to get to August on the calendar. Select the Arrow to do so.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3 
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#right-arrow").removeClass("highlight");
                            $("#cal-page-body").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("7-3-2021");
                        setTimeout( function() {
                            incorrectClick("7-3-2021", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#7-3-2021',
                    event: 'click',
                    description: 'Select August 3rd to navigate to that day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
};

// CALENDAR VIEW 2
function calendarView2(quiz_num) {

    // switch statement to determine which steps to load based off which quiz is called
    switch (quiz_num) {
        case 9: case 10: // SKILLS QUIZ 9,10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#cal-page-body").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("5-9-2021");
                        setTimeout( function() {
                            incorrectClick("5-9-2021", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#5-9-2021',
                    event: 'click',
                    description: 'Select June 9th to navigate to yesterday',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// CALENDAR VIEW 3
function calendarView3(quiz_num) {

    // switch statement to determine which steps to load based off which quiz is called
    switch (quiz_num) {
        case 9: case 10: // SKILLS QUIZ 6 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 25
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#cal-page-body").css("cssText", "pointer-events: auto !important;");
                        })
                        startTimer("5-10-2021");
                        setTimeout( function() {
                            incorrectClick("5-10-2021", 25, quiz_num);
                        }, 10);
                    },
                    selector: '#5-10-2021',
                    event: 'click',
                    description: 'Select June 10th to navigate to today',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
    } // end of switch

    // run the array of step(s)
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// CREATE EVENT PAGE
function createEvent(quiz_num) { // requires parameter to determine which steps to load

    // switch statement to determine which steps to load based of which quiz is called
    switch (quiz_num) {
        case 1: // SKILLS QUIZ 1 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 3, quiz_num);
                        }, 10);
                    },
                    //'click #event-date' : 'Step 3: We need to select the Date box to be able to select the date of the event we are adding',
                    event: 'click',
                    selector: '#event-date',
                    description: 'We need to select the Date box to be able to select the date of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#l-event-date").css("cssText", "pointer-events: none !important;");
                            $("#l-start-time").css("cssText", "pointer-events: none !important;");
                            $("#l-end-time").css("cssText", "pointer-events: none !important;");
                            $("#l-event-title").css("cssText", "pointer-events: none !important;");
                            $("#l-event-description").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 4, quiz_num);
                        }, 10);
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to July 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("July-14-2021");
                        setTimeout( function() {
                            incorrectClick("July-14-2021", 5, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '.vanilla-calendar-body div:nth-child(14)',
                    event: 'click',
                    description: 'We need to select the Date of the event, July 14th, 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'We need to select the OK button to save our event in the calendar',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 2: // SKILLS QUIZ 2 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 3, quiz_num);
                        }, 10);
                    },
                    //'click #event-date' : 'Step 3: We need to select the Date box to be able to select the date of the event we are adding',
                    event: 'click',
                    selector: '#event-date',
                    description: 'We need to select the Date box to be able to select the date of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#l-event-date").css("cssText", "pointer-events: none !important;");
                            $("#l-start-time").css("cssText", "pointer-events: none !important;");
                            $("#l-end-time").css("cssText", "pointer-events: none !important;");
                            $("#l-event-title").css("cssText", "pointer-events: none !important;");
                            $("#l-event-description").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 4, quiz_num);
                        }, 10);
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to July 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-2
                    onBeforeStart: function() {
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 0, quiz_num); // step set to zero to avoid removing listener in previous step
                        }, 10);
                        
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to August 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("August-21-2021");
                        setTimeout( function() {
                            incorrectClick("August-21-2021", 5, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '.vanilla-calendar-body div:nth-child(21)',
                    event: 'click',
                    description: 'We need to select the Date of the event, August 21st, 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'We need to select the OK button to save our event in the calendar',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 3: // SKILLS QUIZ 3 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {   // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 3, quiz_num);
                        }, 10);
                    },
                    //'click #event-date' : 'Step 3: We need to select the Date box to be able to select the date of the event we are adding',
                    event: 'click',
                    selector: '#event-date',
                    description: 'We need to select the Date box to be able to select the date of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 4
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#l-event-date").css("cssText", "pointer-events: none !important;");
                            $("#l-start-time").css("cssText", "pointer-events: none !important;");
                            $("#l-end-time").css("cssText", "pointer-events: none !important;");
                            $("#l-event-title").css("cssText", "pointer-events: none !important;");
                            $("#l-event-description").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 4, quiz_num);
                        }, 10);
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to July 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("July-14-2021");
                        setTimeout( function() {
                            incorrectClick("July-14-2021", 5, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '.vanilla-calendar-body div:nth-child(14)',
                    event: 'click',
                    description: 'We need to select the Date of the event, July 14th, 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'We need to select the OK button to save our event in the calendar',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'We need to select the Start Time box to be able to select the start time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol7");
                    },
                    //selector: '#hour-2 td:nth-child(3)',
                    selector: '#l-hourCol7',
                    event: 'click',
                    description: 'Select the 7 box under Hour to indicate the event starts at 7',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol7").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    //selector: '#min-1 td:nth-child(1)',
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 7:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event starts at 7:00AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'We need to select the End Time box to be able to select the End time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol10");
                    },
                    //selector: '#hour-3 td:nth-child(2)',
                    selector: '#l-hourCol10',
                    event: 'click',
                    description: 'Select the 10 box under Hour to indicate the event ends at 10',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol10").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol7");
                    },
                    //selector: '#min-2 td:nth-child(3)',
                    selector: '#l-minuteCol7',
                    event: 'click',
                    description: 'Select the 30 box under Minute to indicate the event ends at 10:30',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol7").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event ends at 10:30AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                            $("#event-title").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            
                        });
                        resetTimer("event-title");
                        setTimeout( function() {
                            incorrectClick("event-title", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#event-title',
                    event: 'click',
                    description: 'Click the Title box to add an event title',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 14
                    onBeforeStart: function(){
                        i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-title").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                          });
                          resetTimer("event-title");
                    },
                    selector: '#event-title',
                    event: 'next',
                    event_type: 'next',
                    description:'Enter the title for this event and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {   // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-title").removeClass("highlight");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click the Description box to add an event description',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the description for this event and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {   // Step 17
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-description").removeClass("highlight");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 17, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 4: // SKILLS QUIZ 4 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {   // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 3, quiz_num);
                        }, 10);
                    },
                    'click #event-date' : 'We need to select the Date box to be able to select the date of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 4-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#l-event-date").css("cssText", "pointer-events: none !important;");
                            $("#l-start-time").css("cssText", "pointer-events: none !important;");
                            $("#l-end-time").css("cssText", "pointer-events: none !important;");
                            $("#l-event-title").css("cssText", "pointer-events: none !important;");
                            $("#l-event-description").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 4, quiz_num);
                        }, 10);
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to August 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 4-2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                        })
                        resetTimer("right-arrow");
                        setTimeout( function() {
                            incorrectClick("right-arrow", 0, quiz_num); // step set to zero to avoid removing listener in previous step
                        }, 10);
                        
                    },
                    'click #right-arrow' : 'We need to select the arrow button to navigate to August 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 5
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("August-21-2021");
                        setTimeout( function() {
                            incorrectClick("August-21-2021", 5, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '.vanilla-calendar-body div:nth-child(21)',
                    event: 'click',
                    description: 'We need to select the Date of the event, August 21st, 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 6
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'We need to select the OK button to save our event in the calendar',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'We need to select the Start Time box to be able to select the start time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol3");
                    },
                    //selector: '#hour-1 td:nth-child(3)',
                    selector: '#l-hourCol3',
                    event: 'click',
                    description: 'Select the 3 box under Hour to indicate the event starts at 3',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol3").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    //selector: '#min-1 td:nth-child(1)',
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 3:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 8-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apPM");
                    },
                    selector: '#apPM',
                    event: 'click',
                    description: 'Select the PM box to indicate the event starts at 3:00PM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'We need to select the End Time box to be able to select the End time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol5");
                    },
                    //selector: '#hour-2 td:nth-child(1)',
                    selector: '#l-hourCol5',
                    event: 'click',
                    description: 'Select the 5 box under Hour to indicate the event ends at 5',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol5").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol7");
                    },
                    //selector: '#min-2 td:nth-child(3)',
                    selector: '#l-minuteCol7',
                    event: 'click',
                    description: 'Select the 30 box under Minute to indicate the event ends at 5:30',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 11-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol7").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("apPM");
                    },
                    selector: '#apPM',
                    event: 'click',
                    description: 'Select the PM box to indicate the event ends at 5:30PM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-title");
                        setTimeout( function() {
                            incorrectClick("event-title", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#event-title',
                    event: 'click',
                    description: 'Click the Title box to add an event title',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 14
                    onBeforeStart: function(){
                        i = 0;
                        $(document).ready(function(){
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-title").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                          });
                          resetTimer("event-title");
                    },
                    selector: '#event-title',
                    event: 'next',
                    event_type: 'next',
                    description:'Enter the title for this event and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {   // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-title").removeClass("highlight");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click the Description box to add an event description',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {   // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the description for this event and then press the Next button to the right',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {   // Step 17
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint()
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-description").removeClass("highlight");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 17, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 5: case 6: // SKILLS QUIZ 5,6 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#hiPriYes").css("cssText", "pointer-events: auto !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("p-hiPriYes");
                        setTimeout( function() {
                            incorrectClick("p-hiPriYes", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#p-hiPriYes',
                    event: 'click',
                    description: 'Click Yes to change this event to a high priority',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-hiPriYes").addClass("radio-border");
                            $("#l-hiPriYes").css("cssText", "pointer-events: none !important;");
                            $("#l-hiPriNo").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-reminderSpanSixty");
                        setTimeout( function() {
                            incorrectClick("p-reminderSpanSixty", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#p-reminderSpanSixty',
                    event: 'click',
                    description: 'Click 60 min in the Reminder row to add a reminder an hour before the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-reminderSpanSixty").addClass("radio-border");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                            $("#reminder-options").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click Save to save your changes to this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 7: // SKILLS QUIZ 7 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click on the Description box in order to enter the address of the event.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the address of the event in the task description box and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-description").removeClass("highlight");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                        });
                        resetTimer("p-repeatTypeWeek");
                        setTimeout( function() {
                            incorrectClick("p-repeatTypeWeek", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatTypeWeek',
                    event: 'click',
                    description: 'Select the Weekly option for the Repeat setting',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-save").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-repeatDaysTu");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysTu", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysTu',
                    event: 'click',
                    description: 'Select \"Tue\" to indicate the first repeat day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeatDaysTu").css("cssText", "pointer-events: none !important;");
                            $("#p-repeatDaysTu").css("cssText", "pointer-events: none !important;");
                            $("#l-repeatDaysTu").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-repeatDaysTh");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysTh", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysTh',
                    event: 'click',
                    description: 'Select \"Thu\" to indicate the second repeat day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: auto !important;");
                            $("#repeatDaysTh").css("cssText", "pointer-events: none !important;");
                            $("#p-repeatDaysTh").css("cssText", "pointer-events: none !important;");
                            $("#l-repeatDaysTh").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("repeat-end-date");
                        setTimeout( function() {
                            incorrectClick("repeat-end-date", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-end-date',
                    event: 'click',
                    description: 'Select the box that says \"Repeat Forever (tap to change)\" to choose how long this event repeats',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("end-right-arrow");
                        setTimeout( function() {
                            incorrectClick("end-right-arrow", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#end-right-arrow',
                    event: 'click',
                    description: 'We need to select the arrow button to navigate to July 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("end-July-31-2021");
                        setTimeout( function() {
                            incorrectClick("end-July-31-2021", 9, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '#end-July-31-2021',
                    event: 'click',
                    description: 'We need to select July 31st as the end of the repeat',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-ok").css("cssText", "pointer-events: auto !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("end-calendar-ok");
                        setTimeout( function() {
                            incorrectClick("end-calendar-ok", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#end-calendar-ok',
                    event: 'click',
                    description: 'Click OK',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-calendarHideYes");
                        setTimeout( function() {
                            incorrectClick("p-calendarHideYes", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#p-calendarHideYes',
                    event: 'click',
                    description: 'Hide the repeated event from your calendar',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-save").css("cssText", "pointer-events: auto !important;");
                            $("#calendarHideYes").css("cssText", "pointer-events: none !important;");
                            $("#p-calendarHideYes").css("cssText", "pointer-events: none !important;");
                            $("#l-calendarHideYes").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("repeat-popup-save");
                        setTimeout( function() {
                            incorrectClick("repeat-popup-save", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-popup-save',
                    event: 'click',
                    description: 'Click Save to save the repeat options',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click Save to save your changes to this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 8: // SKILLS QUIZ 8 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click on the Description box in order to enter the address of the event.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the address of the event in the task description box and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-description").removeClass("highlight");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                        });
                        resetTimer("p-repeatTypeWeek");
                        setTimeout( function() {
                            incorrectClick("p-repeatTypeWeek", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatTypeWeek',
                    event: 'click',
                    description: 'Select the Weekly option for the Repeat setting',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-save").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-repeatDaysMo");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysMo", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysMo',
                    event: 'click',
                    description: 'Select \"Mon\" to indicate the first repeat day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeatDaysMo").css("cssText", "pointer-events: none !important;");
                            $("#p-repeatDaysMo").css("cssText", "pointer-events: none !important;");
                            $("#l-repeatDaysMo").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-repeatDaysWe");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysWe", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysWe',
                    event: 'click',
                    description: 'Select \"Wed\" to indicate the second repeat day',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: auto !important;");
                            $("#repeatDaysWe").css("cssText", "pointer-events: none !important;");
                            $("#p-repeatDaysWe").css("cssText", "pointer-events: none !important;");
                            $("#l-repeatDaysWe").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("repeat-end-date");
                        setTimeout( function() {
                            incorrectClick("repeat-end-date", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-end-date',
                    event: 'click',
                    description: 'Select the box that says \"Repeat Forever (tap to change)\" to choose how long this event repeats',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("end-right-arrow");
                        setTimeout( function() {
                            incorrectClick("end-right-arrow", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#end-right-arrow',
                    event: 'click',
                    description: 'We need to select the arrow button to navigate to August 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8-2
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                        })
                        resetTimer("end-right-arrow");
                        setTimeout( function() {
                            incorrectClick("end-right-arrow", 0, quiz_num); // step set to zero to avoid removing listener in previous step
                        }, 10);
                        
                    },
                    selector: '#end-right-arrow',
                    event: 'click',
                    description: 'We need to select the arrow button to navigate to August 2021',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("end-August-31-2021");
                        setTimeout( function() {
                            incorrectClick("end-August-31-2021", 9, quiz_num);
                        }, 10);
                    },
                    // shorthand syntax couldnt handle finding the 4th child div
                    //'click .vanilla-calendar-body div:nth-child(4)' : 'We need to select the date of the event, July 4th, 2021',
                    selector: '#end-August-31-2021',
                    event: 'click',
                    description: 'We need to select August 31st as the end of the repeat',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("end-calendar-ok");
                        setTimeout( function() {
                            incorrectClick("end-calendar-ok", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#end-calendar-ok',
                    event: 'click',
                    description: 'Click OK',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-end-date").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("p-calendarHideYes");
                        setTimeout( function() {
                            incorrectClick("p-calendarHideYes", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#p-calendarHideYes',
                    event: 'click',
                    description: 'Hide the repeated event from your calendar',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#repeat-popup-save").css("cssText", "pointer-events: auto !important;");
                            $("#calendarHideYes").css("cssText", "pointer-events: none !important;");
                            $("#p-calendarHideYes").css("cssText", "pointer-events: none !important;");
                            $("#l-calendarHideYes").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("repeat-popup-save");
                        setTimeout( function() {
                            incorrectClick("repeat-popup-save", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-popup-save',
                    event: 'click',
                    description: 'Click Save to save the repeat options',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click Save to save your changes to this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: '',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 9: // SKILLS QUIZ 9 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("nos-time-check");
                        setTimeout( function() {
                            incorrectClick("nos-time-check", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#nos-time-check',
                    event: 'click',
                    description: 'In order to add a start and end time, you must unselect the No specific time button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'We need to select the Start Time box to be able to select the start time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol9");
                    },
                    selector: '#l-hourCol9',
                    event: 'click',
                    description: 'Select the 9 box under Hour to indicate the event starts at 9',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol9").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 9:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event starts at 9:00AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").removeClass("highlight");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'We need to select the End Time box to be able to select the End time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol11");
                    },
                    selector: '#l-hourCol11',
                    event: 'click',
                    description: 'Select the 11 box under Hour to indicate the event ends at 11',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol11").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                            $("#td-minuteCol1").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event ends at 11:00',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event ends at 11:00',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("nos-time-check");
                        setTimeout( function() {
                            incorrectClick("nos-time-check", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#nos-time-check',
                    event: 'click',
                    description: 'In order to add a start and end time, you must unselect the No specific time button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'We need to select the Start Time box to be able to select the start time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol10");
                    },
                    selector: '#l-hourCol10',
                    event: 'click',
                    description: 'Select the 10 box under Hour to indicate the event starts at 10',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol10").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 10:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event starts at 10:00AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").removeClass("highlight");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'We need to select the End Time box to be able to select the End time of the event we are adding',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#td-hourCol10").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol10");
                    },
                    selector: '#l-hourCol10',
                    event: 'click',
                    description: 'Select the 10 box under Hour to indicate the event ends at 10',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol10").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol7");
                    },
                    selector: '#l-minuteCol7',
                    event: 'click',
                    description: 'Select the 30 box under Minute to indicate the event ends at 10:30',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol7").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event starts at 10:30AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;

        // Page 429
        case 23:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("p-repeatTypeWeek");
                        setTimeout( function() {
                            incorrectClick("p-repeatTypeWeek", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatTypeWeek',
                    event: 'click',
                    description: 'Need to click on the Repeat: Weekly button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#repeat-popup-save").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-cancel").css("cssText", "pointer-events: none !important;");
                            $("#p-repeatDaysTh").css("cssText", "pointer-events: auto !important;");
                            $("#p-repeatDaysMo").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("p-repeatDaysTh");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysTh", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysTh',
                    event: 'click',
                    description: 'Need to click on the Weekdays: Thursday button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {

                        });
                        resetTimer("repeat-end-date");
                        setTimeout( function() {
                            incorrectClick("repeat-end-date", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-end-date',
                    event: 'click',
                    description: 'Need to click on the Stop Repeat button (tap to change)',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-right-arrow");
                        setTimeout( function() {
                            incorrectClick("end-right-arrow", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#end-right-arrow',
                    event: 'click',
                    description: 'Need to Navigate to July using the next page button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-July-8-2021");
                        setTimeout( function() {
                            incorrectClick("end-July-8-2021", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#end-July-8-2021',
                    event: 'click',
                    description: 'Need to click on the 8th of July',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: auto !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-calendar-ok");
                        setTimeout( function() {
                            incorrectClick("end-calendar-ok", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#end-calendar-ok',
                    event: 'click',
                    description: 'Need to click on the OK button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#repeat-popup-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("repeat-popup-save");
                        setTimeout( function() {
                            incorrectClick("repeat-popup-save", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-popup-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#p-healthTrackYes").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("p-healthTrackYes");
                        setTimeout( function() {
                            incorrectClick("p-healthTrackYes", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#p-healthTrackYes',
                    event: 'click',
                    description: 'Need to click on the Health Tracking: Yes button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#modal-weight").css("cssText", "pointer-events: none !important;");
                            $("#health-activities-modal-cancel").css("cssText", "pointer-events: none !important;");
                            $("#modal-physical-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-cognitive-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-wellbeing").css("cssText", "pointer-events: none !important;");
                            $("#modal-health-rating").css("cssText", "pointer-events: none !important;");
                            $("#modal-emotion-rating").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("modal-blood-pressure");
                        setTimeout( function() {
                            incorrectClick("modal-blood-pressure", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-blood-pressure',
                    event: 'click',
                    description: 'Need to click on the Blood Pressure button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#blood-pressure-modal-save").css("cssText", "pointer-events: none !important;");
                            $("#blood-pressure-modal-cancel").css("cssText", "pointer-events: none !important;");
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("input-blood-pressure-systolic");
                        setTimeout( function() {
                            incorrectClick("input-blood-pressure-systolic", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#input-blood-pressure-systolic',
                    event: 'click',
                    description: 'Need to click on Systolic (Tap Here)',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("keypad-one");
                        setTimeout( function() {
                            incorrectClick("keypad-one", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-one',
                    event: 'click',
                    description: 'Need to click on the 1 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("keypad-two");
                        setTimeout( function() {
                            incorrectClick("keypad-two", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-two',
                    event: 'click',
                    description: 'Need to click on the 2 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'Need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: auto !important;");
                            $("#input-blood-pressure-systolic").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("input-blood-pressure-diastolic");
                        setTimeout( function() {
                            incorrectClick("input-blood-pressure-diastolic", 16, quiz_num);
                        }, 10);
                    },
                    selector: '#input-blood-pressure-diastolic',
                    event: 'click',
                    description: 'Need to click on Diastolic (Tap Here)',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 17
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: auto !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("keypad-eight");
                        setTimeout( function() {
                            incorrectClick("keypad-eight", 17, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-eight',
                    event: 'click',
                    description: 'Need to click on the 8 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 18, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'Need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 19
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#input-blood-pressure-diastolic").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 19, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 20
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#blood-pressure-modal-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("blood-pressure-modal-save");
                        setTimeout( function() {
                            incorrectClick("blood-pressure-modal-save", 20, quiz_num);
                        }, 10);
                    },
                    selector: '#blood-pressure-modal-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 21, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#p-add',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }

            ];
            break;
        // Page 432
        case 24:
            var enjoyhint_script_data = [
                {
                    // Step 2
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("p-repeatTypeWeek");
                        setTimeout( function() {
                            incorrectClick("p-repeatTypeWeek", 2, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatTypeWeek',
                    event: 'click',
                    description: 'Need to click on the Repeat: Weekly button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#repeat-popup-save").css("cssText", "pointer-events: none !important;");
                            $("#repeat-popup-cancel").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("p-repeatDaysMo");
                        setTimeout( function() {
                            incorrectClick("p-repeatDaysMo", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#p-repeatDaysMo',
                    event: 'click',
                    description: 'Need to click on the Weekdays: Monday button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {

                        });
                        resetTimer("repeat-end-date");
                        setTimeout( function() {
                            incorrectClick("repeat-end-date", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-end-date',
                    event: 'click',
                    description: 'Need to click on the Stop Repeat button (tap to change)',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-right-arrow");
                        setTimeout( function() {
                            incorrectClick("end-right-arrow", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#end-right-arrow',
                    event: 'click',
                    description: 'Need to Navigate to July using the next page button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-July-29-2021");
                        setTimeout( function() {
                            incorrectClick("end-July-29-2021", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#end-July-29-2021',
                    event: 'click',
                    description: 'Need to click on the 29th of July',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#end-calendar-ok").css("cssText", "pointer-events: auto !important;");
                            $("#end-calendar-cancel").css("cssText", "pointer-events: none !important;");
                            $("#end-left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#end-right-arrow").css("cssText", "pointer-events: none !important;");

                        });
                        resetTimer("end-calendar-ok");
                        setTimeout( function() {
                            incorrectClick("end-calendar-ok", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#end-calendar-ok',
                    event: 'click',
                    description: 'Need to click on the OK button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 8
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#repeat-popup-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("repeat-popup-save");
                        setTimeout( function() {
                            incorrectClick("repeat-popup-save", 8, quiz_num);
                        }, 10);
                    },
                    selector: '#repeat-popup-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 9
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#p-healthTrackYes").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("p-healthTrackYes");
                        setTimeout( function() {
                            incorrectClick("p-healthTrackYes", 9, quiz_num);
                        }, 10);
                    },
                    selector: '#p-healthTrackYes',
                    event: 'click',
                    description: 'Need to click on the Health Tracking: Yes button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 10
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#modal-blood-pressure").css("cssText", "pointer-events: none !important;");
                            $("#health-activities-modal-cancel").css("cssText", "pointer-events: none !important;");
                            $("#modal-physical-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-cognitive-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-wellbeing").css("cssText", "pointer-events: none !important;");
                            $("#modal-health-rating").css("cssText", "pointer-events: none !important;");
                            $("#modal-emotion-rating").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("modal-weight");
                        setTimeout( function() {
                            incorrectClick("modal-weight", 10, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-weight',
                    event: 'click',
                    description: 'Need to click on the Weight button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#weight-modal-cancel").css("cssText", "pointer-events: none !important;");
                            $("#weight-modal-save").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("goalInput");
                        setTimeout( function() {
                            incorrectClick("goalInput", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#goalInput',
                    event: 'click',
                    description: 'Need to click on the Goal Weight input',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#numpad-save").css("cssText", "pointer-events: none !important;");
                            $("#numpad-cancel").css("cssText", "pointer-events: none !important;");
                            $("#keypad-two").css("cssText", "pointer-events: none !important;");
                            $("#keypad-three").css("cssText", "pointer-events: none !important;");
                            $("#keypad-four").css("cssText", "pointer-events: none !important;");
                            $("#keypad-five").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-seven").css("cssText", "pointer-events: none !important;");
                            $("#keypad-eight").css("cssText", "pointer-events: none !important;");
                            $("#keypad-nine").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#keypad-backspace").css("cssText", "pointer-events: none !important;");
                            $("#keypad-cancel").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("keypad-one");
                        setTimeout( function() {
                            incorrectClick("keypad-one", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-one',
                    event: 'click',
                    description: 'Need to click on the 1 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-one").css("cssText", "pointer-events: none !important;");
                            $("#keypad-six").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("keypad-six");
                        setTimeout( function() {
                            incorrectClick("keypad-six", 13, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-six',
                    event: 'click',
                    description: 'Need to click on the 6 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-six").css("cssText", "pointer-events: none !important;");
                            $("#keypad-zero").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("keypad-zero");
                        setTimeout( function() {
                            incorrectClick("keypad-zero", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#keypad-zero',
                    event: 'click',
                    description: 'Need to click on the 0 button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#keypad-zero").css("cssText", "pointer-events: none !important;");
                            $("#numpad-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("numpad-save");
                        setTimeout( function() {
                            incorrectClick("numpad-save", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#numpad-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#goalInput").css("cssText", "pointer-events: none !important;");
                            $("#weight-modal-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("weight-modal-save");
                        setTimeout( function() {
                            incorrectClick("weight-modal-save", 16, quiz_num);
                        }, 10);
                    },
                    selector: '#weight-modal-save',
                    event: 'click',
                    description: 'Need to click on the Save button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#p-add',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }

            ];
            break;

        // Page 526
        case 27:
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#hiPriNo").css("cssText", "pointer-events: none !important;");
                            $("#hiPriYes").css("cssText", "pointer-events: none !important;");
                            $("#td-1").css("cssText", "pointer-events: none !important;");
                            $("#td-2").css("cssText", "pointer-events: none !important;");
                            $("#td-3").css("cssText", "pointer-events: none !important;");
                            $("#td-4").css("cssText", "pointer-events: none !important;");
                            $("#td-5").css("cssText", "pointer-events: none !important;");
                            $("#td-6").css("cssText", "pointer-events: none !important;");
                            $("#repeat-options").css("cssText", "pointer-events: none !important;");
                            $("#healthTrackNo").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("p-healthTrackYes");
                        setTimeout( function() {
                            incorrectClick("p-healthTrackYes", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#p-healthTrackYes',
                    event: 'click',
                    description: 'We need to click Yes for \"Health Tracking\"',
                    shape: 'rectangle',
                    timeout: 100,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#modal-weight").css("cssText", "pointer-events: none !important;");
                            $("#modal-blood-pressure").css("cssText", "pointer-events: none !important;");
                            $("#modal-blood-medications").css("cssText", "pointer-events: none !important;");
                            $("#modal-physical-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-cognitive-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-wellbeing").css("cssText", "pointer-events: none !important;");
                            $("#modal-health-rating").css("cssText", "pointer-events: none !important;");
                            $("#health-activities-modal-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-emotion-rating");
                        setTimeout( function() {
                            incorrectClick("modal-emotion-rating", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-emotion-rating',
                    event: 'click',
                    description: 'We need to click on \"Emotion Rating\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-cancel").css("cssText", "pointer-events: none !important;");
                            $("#emotion-select").css("cssText", "pointer-events: none !important;");
                            $("#emotion-happiness").css("cssText", "pointer-events: none !important;");
                            $("#emotion-stress").css("cssText", "pointer-events: none !important;");
                            $("#emotion-loneliness").css("cssText", "pointer-events: none !important;");
                            $("#emotion-other").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("emotion-optimism-label");
                        setTimeout( function() {
                            incorrectClick("emotion-optimism-label", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-optimism-label',
                    event: 'click',
                    description: 'We need to click on \"Optimism\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-optimism").css("cssText", "pointer-events: none !important;");
                            $("#emotion-select").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("emotion-select");
                        setTimeout( function() {
                            incorrectClick("emotion-select", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-select',
                    event: 'click',
                    description: 'We need to click on \"Select\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#p-healthTrackYes").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'We need to click on \"Save\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;
        // Page 529
        case 28:
            var enjoyhint_script_data = [
                {
                    // Step 3
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#hiPriNo").css("cssText", "pointer-events: none !important;");
                            $("#hiPriYes").css("cssText", "pointer-events: none !important;");
                            $("#td-1").css("cssText", "pointer-events: none !important;");
                            $("#td-2").css("cssText", "pointer-events: none !important;");
                            $("#td-3").css("cssText", "pointer-events: none !important;");
                            $("#td-4").css("cssText", "pointer-events: none !important;");
                            $("#td-5").css("cssText", "pointer-events: none !important;");
                            $("#td-6").css("cssText", "pointer-events: none !important;");
                            $("#repeat-options").css("cssText", "pointer-events: none !important;");
                            $("#healthTrackNo").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("p-healthTrackYes");
                        setTimeout( function() {
                            incorrectClick("p-healthTrackYes", 3, quiz_num);
                        }, 10);
                    },
                    selector: '#p-healthTrackYes',
                    event: 'click',
                    description: 'We need to click Yes for \"Health Tracking\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 4
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#modal-weight").css("cssText", "pointer-events: none !important;");
                            $("#modal-blood-pressure").css("cssText", "pointer-events: none !important;");
                            $("#modal-blood-medications").css("cssText", "pointer-events: none !important;");
                            $("#modal-physical-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-cognitive-exercise").css("cssText", "pointer-events: none !important;");
                            $("#modal-wellbeing").css("cssText", "pointer-events: none !important;");
                            $("#modal-health-rating").css("cssText", "pointer-events: none !important;");
                            $("#health-activities-modal-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("modal-emotion-rating");
                        setTimeout( function() {
                            incorrectClick("modal-emotion-rating", 4, quiz_num);
                        }, 10);
                    },
                    selector: '#modal-emotion-rating',
                    event: 'click',
                    description: 'We need to click on \"Emotion Rating\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 5
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-cancel").css("cssText", "pointer-events: none !important;");
                            $("#emotion-select").css("cssText", "pointer-events: none !important;");
                            $("#emotion-happiness").css("cssText", "pointer-events: none !important;");
                            $("#emotion-stress").css("cssText", "pointer-events: none !important;");
                            $("#emotion-optimism").css("cssText", "pointer-events: none !important;");
                            $("#emotion-other").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("emotion-loneliness-label");
                        setTimeout( function() {
                            incorrectClick("emotion-loneliness-label", 5, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-loneliness-label',
                    event: 'click',
                    description: 'We need to click on \"Loneliness\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 6
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-loneliness").css("cssText", "pointer-events: none !important;");
                            $("#emotion-select").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("emotion-select");
                        setTimeout( function() {
                            incorrectClick("emotion-select", 6, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-select',
                    event: 'click',
                    description: 'We need to click on \"Select\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 7
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#p-healthTrackYes").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 7, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'We need to click on \"Save\" button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
            ];
            break;

    } // end of switch
    
    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// CREATE EVENT PAGE 2
function createEvent2(quiz_num) {

    // switch statement to determine which steps to load based of which quiz is called
    switch(quiz_num) {
        case 9: // SKILLS QUIZ 9 ------------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 13, quiz_num);
                        }, 10);
                    },
                    event: 'click',
                    selector: '#event-date',
                    description: 'Change the date of the event by selecting the date box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("June-10-2021");
                        setTimeout( function() {
                            incorrectClick("June-10-2021", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#June-10-2021',
                    event: 'click',
                    description: 'Move this event to todays To Do list by selecting today\'s date, June 10th',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'Save your new date by selecting OK',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("nos-time-check");
                        setTimeout( function() {
                            incorrectClick("nos-time-check", 16, quiz_num);
                        }, 10);
                    },
                    selector: '#nos-time-check',
                    event: 'click',
                    description: 'In order to add a start and end time, unselect No specific time button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 17
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 17, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'Select the Start Time box to set the start time of the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol12");
                    },
                    selector: '#l-hourCol12',
                    event: 'click',
                    description: 'Select the 12 box under Hour to indicate the event starts at 12',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol12").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 12:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apPM");
                    },
                    selector: '#apPM',
                    event: 'click',
                    description: 'Select the PM box to indicate the event starts at 12:00PM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 19
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 20
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").removeClass("highlight");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 20, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'Select the End Time box to set the End time of the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol1");
                    },
                    selector: '#l-hourCol1',
                    event: 'click',
                    description: 'Select the 1 box under Hour to indicate the event ends at 1',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol10").css("cssText", "pointer-events: none !important;");
                            $("#td-minuteCol1").css("cssText", "pointer-events: auto !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event ends at 1:00',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apPM");
                    },
                    selector: '#apPM',
                    event: 'click',
                    description: 'Select the PM box to indicate the event ends at 1:00PM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 22
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 23
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 23, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }

            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 13
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: none !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("event-date");
                        setTimeout( function() {
                            incorrectClick("event-date", 13, quiz_num);
                        }, 10);
                    },
                    event: 'click',
                    selector: '#event-date',
                    description: 'Change the date of the event by selecting the date box',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 14
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#right-arrow").css("cssText", "pointer-events: none !important;");
                            $("#left-arrow").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: none !important;");
                            $("#calendar-cancel").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("June-10-2021");
                        setTimeout( function() {
                            incorrectClick("June-10-2021", 14, quiz_num);
                        }, 10);
                    },
                    selector: '#June-10-2021',
                    event: 'click',
                    description: 'Move this event to todays To Do list by selecting today\'s date, June 10th',
                    shape: 'circle',
                    radius: 30,
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 15
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#van-cal-body").css("cssText", "pointer-events: none !important;");
                            $("#calendar-ok").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("calendar-ok");
                        setTimeout( function() {
                            incorrectClick("calendar-ok", 15, quiz_num);
                        }, 10);
                    },
                    selector: '#calendar-ok',
                    event: 'click',
                    description: 'Save your new date by selecting OK',
                    shape: 'circle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 16
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("nos-time-check");
                        setTimeout( function() {
                            incorrectClick("nos-time-check", 16, quiz_num);
                        }, 10);
                    },
                    selector: '#nos-time-check',
                    event: 'click',
                    description: 'In order to add a start and end time, unselect No specific time button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 17
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#nos-time-check").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("start-time");
                        setTimeout( function() {
                            incorrectClick("start-time", 17, quiz_num);
                        }, 10);
                    },
                    selector: '#start-time',
                    event: 'click',
                    description: 'Select the Start Time box to set the start time of the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#timeEditCancel").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        })
                        resetTimer("l-hourCol11");
                    },
                    selector: '#l-hourCol11',
                    event: 'click',
                    description: 'Select the 11 box under Hour to indicate the event starts at 11',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol11").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event starts at 11:00 on the dot',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 18-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: auto !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apAM");
                    },
                    selector: '#apAM',
                    event: 'click',
                    description: 'Select the AM box to indicate the event starts at 11:00AM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 19
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the start time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 20
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").removeClass("highlight");
                        })
                        resetTimer("end-time");
                        setTimeout( function() {
                            incorrectClick("end-time", 20, quiz_num);
                        }, 10);
                    },
                    selector: '#end-time',
                    event: 'click',
                    description: 'Select the End Time box to set the End time of the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-1
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: auto !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                        });
                        resetTimer("l-hourCol12");
                    },
                    selector: '#l-hourCol12',
                    event: 'click',
                    description: 'Select the 12 box under Hour to indicate the event ends at 12',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-2
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-hourCol12").css("cssText", "pointer-events: none !important;");
                            $("#td-minuteCol1").css("cssText", "pointer-events: auto !important;");
                            $("#twelve-hour").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("l-minuteCol1");
                    },
                    selector: '#l-minuteCol1',
                    event: 'click',
                    description: 'Select the 00 box under Minute to indicate the event ends at 12:00',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 21-3
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#td-minuteCol1").css("cssText", "pointer-events: none !important;");
                            $("#twelve-minute").css("cssText", "pointer-events: none !important;");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("apPM");
                    },
                    selector: '#apPM',
                    event: 'click',
                    description: 'Select the PM box to indicate the event ends at 12:00PM',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 22
                    onBeforeStart: function() {
                        $(document).ready(function(){
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-apAM").css("cssText", "pointer-events: none !important;");
                            $("#l-apPM").css("cssText", "pointer-events: none !important;");
                            $("#timeEditSave").css("cssText", "pointer-events: auto !important;");
                        })
                        resetTimer("timeEditSave");
                    },
                    selector: '#timeEditSave',
                    event: 'click',
                    description: 'Select Save to save the end time',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 23
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 23, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
    } // end of switch 

    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// CREATE EVENT PAGE 3
function createEvent3(quiz_num) {

    // switch statement to determine which steps to load based of which quiz is called
    switch(quiz_num) {
        case 9: // SKILLS QUIZ 9 ------------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 27
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 27, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click on the Description box in order to enter details.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 28
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the details of the event in the task description box and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 29
                    onBeforeStart: function() {
                        $(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-hiPriYes").css("cssText", "pointer-events: none !important;");
                            $("#l-hiPriNo").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#event-description").removeClass("highlight");
                        });
                        resetTimer("p-reminderSpanSixty");
                        setTimeout( function() {
                            incorrectClick("p-reminderSpanSixty", 29, quiz_num);
                        }, 10);
                    },
                    selector: '#p-reminderSpanSixty',
                    event: 'click',
                    description: 'Click 60 min in the Reminder row to add a reminder an hour before the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 30
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 30, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
        case 10: // SKILLS QUIZ 10 -----------------------------------------------------------------------------------------------------------------
            var enjoyhint_script_data = [
                {
                    // Step 27
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $("#event-title").css("cssText", "pointer-events: none !important;");
                            $("#event-description").css("cssText", "pointer-events: auto !important;");
                            $("#event-save").css("cssText", "pointer-events: none !important;");
                            $("#event-cancel").css("cssText", "pointer-events: none !important;");
                            $("#start-time").css("cssText", "pointer-events: none !important;");
                            $("#end-time").css("cssText", "pointer-events: none !important;");
                            $("#event-date").css("cssText", "pointer-events: none !important;");
                        });
                        startTimer("event-description");
                        setTimeout( function() {
                            incorrectClick("event-description", 27, quiz_num);
                        }, 10);
                    },
                    selector: '#event-description',
                    event: 'click',
                    description: 'Click on the Description box in order to enter details.',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 28
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            parent.showHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-description").on("input", function() {
                                if (this.value.length < 5){
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                                } else {
                                    $(".enjoyhint_next_btn").css("cssText", "pointer-events: auto !important;");
                                    $(".enjoyhint_next_btn").css("cssText", "display: inline-block !important;");
                                }
                            });
                        });
                        resetTimer("event-description");
                    },
                    selector: '#event-description',
                    event: 'next',
                    event_type: 'next',
                    description: 'Enter the details of the event in the task description box and then press the Next button',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: true,
                    arrowColor: 'transparent',
                },
                {
                    // Step 29
                    onBeforeStart: function() {
                        $(function() {
                            parent.hideHint();
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#l-hiPriYes").css("cssText", "pointer-events: none !important;");
                            $("#l-hiPriNo").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "pointer-events: none !important;");
                            $(".enjoyhint_next_btn").css("cssText", "display: none !important;");
                            $("#event-description").removeClass("highlight");
                        });
                        resetTimer("p-reminderSpanSixty");
                        setTimeout( function() {
                            incorrectClick("p-reminderSpanSixty", 29, quiz_num);
                        }, 10);
                    },
                    selector: '#p-reminderSpanSixty',
                    event: 'click',
                    description: 'Click 60 min in the Reminder row to add a reminder an hour before the event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // Step 30
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#enjoyhint_label").addClass("enjoyhint_hide");
                            $("#event-save").css("cssText", "pointer-events: auto !important;");
                        });
                        resetTimer("event-save");
                        setTimeout( function() {
                            incorrectClick("event-save", 30, quiz_num);
                        }, 10);
                    },
                    selector: '#event-save',
                    event: 'click',
                    description: 'Click the Save button to save this event',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    showNext: false,
                    arrowColor: 'transparent',
                }
            ];
            break;
    } // end of switch 

    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({
            onEnd:function(){
                parent.nextPage();
            }
        });
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
     });
}

// Emotion Report
function emotionReport(quiz_num) {

    // switch statement to determine which steps to load based of which quiz is called
    switch(quiz_num) {
        case 27:
            var enjoyhint_script_data = [
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("emotion-view-progress");
                        setTimeout( function() {
                            incorrectClick("emotion-view-progress", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-view-progress',
                    event: 'click',
                    description: 'We need to click on \"View Progress\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;
        case 28:
            var enjoyhint_script_data = [
                {
                    // Step 11
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            $("#emotion-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("emotion-view-progress");
                        setTimeout( function() {
                            incorrectClick("emotion-view-progress", 11, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-view-progress',
                    event: 'click',
                    description: 'We need to click on \"View Progress\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },

            ];
            break;
    } // end of switch

    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
    });
}

// Emotion Progress Report
function emotionProgressReport(quiz_num) {

    // switch statement to determine which steps to load based of which quiz is called
    switch(quiz_num) {
        case 27:
            var enjoyhint_script_data = [
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            // $("#emotion-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("emotion-graph-close");
                        setTimeout( function() {
                            incorrectClick("emotion-graph-close", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-graph-close',
                    event: 'click',
                    description: 'We need to click on \"Close\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#emotion-close',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }

            ];
            break;
        case 28:
            var enjoyhint_script_data = [
                {
                    // Step 12
                    onBeforeStart: function() {
                        $(document).ready(function() {
                            // $("#emotion-close").css("cssText", "pointer-events: none !important;");
                        })
                        startTimer("emotion-graph-close");
                        setTimeout( function() {
                            incorrectClick("emotion-graph-close", 12, quiz_num);
                        }, 10);
                    },
                    selector: '#emotion-graph-close',
                    event: 'click',
                    description: 'We need to click on \"Close\"',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    arrowColor: 'transparent',
                },
                {
                    // End Step
                    onBeforeStart: function(){
                        $(document).ready(function(){
                            parent.nextPage();
                        });
                    },
                    selector: '#emotion-close',
                    event: 'click',
                    description: '',
                    shape: 'rectangle',
                    timeout: 0,
                    showSkip: false,
                    showPrev: false,
                    arrowColor: 'transparent',
                }

            ];
            break;
    } // end of switch

    $(document).ready(function() {
        enjoyhint_instance = new EnjoyHint({});
        enjoyhint_instance.setScript(enjoyhint_script_data);
        enjoyhint_instance.runScript();
    });
}