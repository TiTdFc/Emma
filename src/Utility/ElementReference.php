<?php

declare(strict_types=1);

namespace App\Utility;

/**
 * ElementReference keeps track of ids for elements. These are in the database,
 * but they are static and we need to know what they are to be consistent with the mobile app.
 */
class ElementReference
{
    const viewLogin = 1; // not recorded, no participantId yet
    const viewSettings = 2; // not recorded, no participantId yet
    const viewMainToday = 3;
    const viewMainCalendar = 4;
    const viewMainProfile = 5;
    const viewMainNotes = 6;
    const viewHelp = 7;
    const buttonMainToday = 8;
    const buttonMainCalendar = 9;
    const buttonMainProfile = 10;
    const buttonMainNotes = 11;
    const buttonMainHelp = 12;
    const buttonMainTodayAddEntryEvent = 13;
    const itemMainTodaySchedule = 14;
    const itemMainTodayTodo = 15;
    const buttonMainTodayDeleteTodo = 16;
    const itemMainTodayCheckbox = 17;
    const buttonMainCalendarPreviousMonth = 18;
    const buttonMainCalendarNextMonth = 19;
    const itemMainCalendarDay = 20;
    const buttonMainCalendarGotoToday = 21;
    const fieldMainProfile = 22;
    const buttonMainProfileSave = 23;
    const buttonMainNotesNewNote = 24;
    const buttonMainNotesNewFolder = 25;
    const buttonMainNotesDeleteNote = 26;
    const buttonMainNotesDeleteFolder = 27;
    const itemMainNotesNote = 28;
    const itemMainNotesFolder = 29;
    const buttonHelpBack = 30;
    const buttonHelpCreatingEvent = 31;
    const buttonHelpOverlappingEvents = 32;
    const buttonHelpEditingEvent = 33;
    const buttonHelpProfilePage = 34;
    const buttonHelpAlarms = 35;
    const buttonHelpCalendarPage = 36;
    const buttonHelpNotesPage = 37;
    const buttonHelpFolderPage = 38;
    const viewEditEntryEvent = 39;
    const fieldEditEntryEvent = 40;
    const itemEditEntryEvent = 41;
    const buttonEditEntryEventHelp = 42;
    const buttonEditEntryEventCancel = 43;
    const buttonEditEntryEventSave = 44;
    const alertEditEntryEventEnterDescription = 45;
    const buttonEditEntryEventEnterDescriptionAlertOkay = 46;
    const alertEditEntryEventEnterStartTime = 47;
    const buttonEditEntryEventEnterStartTimeAlertOkay = 48;
    const alertEditEntryEventSchedulingConflict = 49; // several
    const buttonEditEntryEventSchedulingConflictAlertOkay = 50; // several
    const alertEditEntryEventEnterEndTime = 51;
    const buttonEditEntryEventEnterEndTimeAlertOkay = 52;
    const alertProfileInvalidBirthday = 53;
    const buttonProfileInvalidBirthdayAlertOkay = 54;
    const fieldMainNotesSearchNotes = 55;
    const fieldMainNotesSearchFolder = 56;
    const viewEditNoteFolderEntry = 57;
    const viewViewNoteFolderEntry = 58;
    const fieldEditNoteFolderEntry = 59;
    const buttonEditNoteFolderEntryClose = 60;
    const buttonEditNoteFolderEntryPicture = 61;
    const buttonEditNoteFolderEntrySave = 62;
    const buttonViewNoteFolderEntryClose = 63;
    const buttonViewNoteFolderEntryDelete = 64;
    const buttonViewNoteFolderEntryEdit = 65;
    const itemViewNoteFolderEntryPicture = 66;
    const buttonViewNoteFolderEntryPictureClose = 67;
    const fieldLogin = 68; // not recorded, no participantId yet
    const buttonLoginLogin = 69; // assumes user successfully logged in
    const buttonLoginForgotUserName = 70; // not recorded, no participantId yet
    const buttonLoginNewUser = 71; // not used
    const buttonLoginSettings = 72; // not recorded, no participantId yet
    const fieldSettings = 73; // not used, no participantId yet
    const buttonSettingsDone = 74; // not used, no participantId yet
    const alertMilestone = 75;
    const buttonMilestoneAlertDismiss = 76;
    const buttonMilestoneAlertRecordAccomplishment = 77;
    const alertReminder = 78;
    const alertTraining = 79;
    const buttonReminderAlertOkay = 80;
    const buttonTrainingAlertOkay = 81;
    const buttonEditEntryEventDelete = 82;
    const alertReminderPrior = 83;
    const buttonReminderPriorAlertOkay = 84;
    const alertLoginReentry = 85;
    const buttonLoginReentryAlertOkay = 86;
    const alertSave = 87;
    const buttonSaveAlertSave = 88;
    const buttonSaveAlertDontSave = 89;
    const alertTimeSelect = 90;
    const buttonTimeSelectAlertCancel = 91;
    const buttonTimeSelectAlertSave = 92;
    const alertCalendarSelect = 93;
    const buttonCalendarSelectAlertCancel = 94;
    const buttonCalendarSelectAlertOkay = 95;
    const buttonCalendarSelectAlertRepeatForever = 96;
    const alertRecurringEvent = 97;
    const buttonRecurringEventAlertCancel = 98;
    const buttonRecurringEventAlertAllFutureEvents = 99;
    const buttonRecurringEventAlertOnlyThisEvent = 100;
    const viewEvent = 101;
    const buttonViewEventClose = 102;
    const buttonViewEventDelete = 103;
    const buttonViewEventEdit = 104;
    const buttonViewNoteFolderEntryPictureDelete = 105;
    const itemNoteFolderEntryPicture = 106;

    // SmartHome element interactions
    const itemMainTodayAddRecognized = 110; // Recognized activity displayed (present)
    const itemMainTodayAddPredicted = 111; // Predicted activity displayed (present)
    const itemMainTodayRemoveRecognized = 112; // Recognized activity removed (present)
    const itemMainTodayRemovePredicted = 113; // Predicted activity removed (present)
    const buttonMainTodayDeleteRecognized = 114; // Swipe to delete recognized activity (tap)
    const buttonMainTodayDeletePredicted = 115; // Swipe to delete predicted activity (tap)
    const itemMainTodayCompleteRecognized = 116; // Check to confirm recognized activity completed (tap)
    const itemMainTodayCompletePredicted = 117; // Check to confirm predicted activity completed (tap)
    const alertPrompt = 118; // Prompt displayed (present)
    const buttonPromptAlertOkay = 119; // Prompt okay tapped (tap)

    // Added by DLR for added buttons:
    const buttonMainHealthGoals = 201;
    const buttonHealthGoalSetPhysical = 202;
    const buttonHealthGoalSetCognitive = 203;
    const buttonHealthGoalSetStress = 204;
    const buttonHealthGoalsCancel = 205;
    const buttonHealthGoalsAddToCalendar = 206;
    const buttonHealthGoalTrackerPhysical = 207;
    const buttonHealthGoalTrackerCognitive = 208;
    const buttonHealthGoalTrackerStress = 209;
    const buttonHealthGoalTrackerEnterAccomplishment = 210;
    const buttonHealthGoalTrackerGoBack = 211;
    const buttonHealthGoalTrackActivitySubmit = 212;
    const buttonHealthGoalTrackActivityCancel = 213;

    // added by DLR during audit:
    const buttonEventTimeHour = 214;
    const buttonEventTimeMinute = 215;
    const buttonEventTimeAmPm = 216;
    const fieldStopRepeatDate = 217;
    const fieldRepeatFrequency = 218;
    const fieldHideRepeatFromCalendar = 219;
    const buttonViewNote = 220;
    const buttonViewFolder = 221;
    const checkboxToDo = 223;
    const checkboxSmarthomePredicted = 224;
    const checkboxSmarthomeRecognized = 225;
    const buttonViewEvent = 226;
    const checkboxEvent = 227;
    const buttonClearSearch = 228;
    const buttonSelectSort = 229;
    const buttonEmaTest = 230;
    const buttonHelpRepeatingEvents = 231;
    const buttonHelpSettingReminders = 232;
    const buttonHelpAddingTracking = 233;
    const buttonHelpViewingGraphs = 234;
    const buttonHelpWellbeingJournal = 235;
    const buttonHelpTestingViewController = 236;
    const checkboxEventNoSpecificTime = 237;
    const fieldEventStartTime = 238;
    const fieldEventEndTime = 239;
    const fieldEventDate = 240;
    const buttonDismissTestingViewController = 241;
    const buttonLogoutTestingViewController = 242;
    const buttonGenMilestTestingViewController = 243;
    const buttonSchedNotiTestingViewController = 244;
    const buttonGetEventsTestingViewController = 245;
    const buttonWellbeingJournal = 246;
    const buttonChangeGoal = 247;
    const buttonShowProgress = 248;
    const buttonNumPadCancel = 249;
    const buttonNumPadSave = 250;
    const buttonNumPadBackspace = 251;
    const buttonNumPadclear = 252;
    const buttonNumPadNumeral = 253;
    const buttonTrackSelectWeight = 254;
    const buttonTrackSelectBP = 255;
    const buttonTrackSelectMeds = 256;
    const buttonTrackSelectPhysEx = 257;
    const buttonTrackSelectCognit = 258;
    const buttonTrackSelectWellbeing = 259;
    const buttonTrackSelectMental = 260;
    const buttonTrackSelectSurvey = 261;
    const buttonTrackSelectOther = 262;
    const buttonTrackSelectCancel = 263;
    const buttonWeightGoalCancel = 264;
    const buttonWeightGoalSpecify = 265;
    const buttonWeightGoalSave = 266;
    const buttonWeightTrackCancel = 267;
    const buttonWeightTrackSpecify = 268;
    const buttonWeightTrackSave = 269;
    const buttonBpGoalCancel = 270;
    const buttonBpGoalSpecifyS = 271;
    const buttonBpGoalSpecifyD = 272;
    const buttonBpTrackCancel = 273;
    const buttonBpTrackSpecifyS = 274;
    const buttonBpTrackSpecifyD = 275;
    const buttonBpTrackSave = 276;
    const buttonMexGoalCancel = 277;
    const buttonMexGoalSpecify = 278;
    const buttonMexGoalSave = 279;
    const buttonMexTrackCancel = 280;
    const buttonMexTrackSpecify = 281;
    const buttonMexTrackSave = 282;
    const buttonMexTrackSaveViewGraph = 283;
    const buttonBpGoalSave = 284;

    const buttonPexGoalCancel = 288;
    const buttonPexGoalSpecify = 289;
    const buttonPexGoalSave = 290;
    const buttonPexTrackCancel = 291;
    const buttonPexTrackSpecify = 292;
    const buttonPexTrackSave = 293;
    const buttonPexTrackSaveViewGraph = 294;
    const buttonWexGoalCancel = 295;
    const buttonWexGoalSpecify = 296;
    const buttonWexGoalSave = 297;
    const buttonWexTrackCancel = 298;
    const buttonWexTrackSpecify = 299;
    const buttonWexTrackSave = 300;
    const buttonWexTrackSaveViewGraph = 301;
    const buttonNoteMove = 302;
    const buttonEditNoteFolderEntryEdit = 304;
    const buttonNoteMoveExecute = 305;
    const buttonNoteMoveCancel = 306;
    const buttonViewNoteFolderEntrySave = 307;
    const buttonHelpContentBack = 308;
    const buttonSearchClearMedInfo = 309;
    const buttonSearchClearWellbeing = 310;
    const buttonSelectSortMedInfo = 311;
    const buttonSelectSortWellbeing = 312;
    const buttonNewNoteMedInfo = 313;
    const buttonNewNoteWellbeing = 314;
    const buttonNewFolderMedInfo = 315;
    const buttonNewFolderWellbeing = 316;
    const viewNotesMedInfo = 317; // "present"
    const viewNotesWellbeing = 318; // "present"
    const buttonNewNote = 319;
    const buttonViewFolderMedInfo = 320;
    const buttonViewFolderWellbeing = 321;
    const buttonSelectFolder = 322;
    const buttonSelectFolderMedInfo = 323;
    const buttonSelectFolderWellbeing = 324;
    const buttonDeleteNoteMedInfo = 325;
    const buttonDeleteNoteWellbeing = 326;
    const buttonDeleteFolderMedInfo = 327;
    const buttonDeleteFolderWellbeing = 328;
    const fieldSearchNotesMedInfo = 329;
    const fieldSearchNotesWellbeing = 330;

    const editEventTitle = 333;
    const editEventDescription = 334;
    const selectEventHighPriYes = 335;
    const selectEventHighPriNo = 336;
    const selectEventRemindNone = 337;
    const selectEventRemindStart = 338;
    const selectEventRemindTen = 339;
    const selectEventRemindFifteen = 340;
    const selectEventRemindThirty = 341;
    const selectEventRemindSixty = 342;
    const selectEventRepeatNone = 343;
    const selectEventRepeatDaily = 344;
    const selectEventRepeatWeekly = 345;
    const selectEventRepeatMonthly = 346;
    const selectEventRepeatYearly = 347;
    const selectEventHealthTrackYes = 348;
    const selectEventHealthTrackNo = 349;
    const selectEventRepeatPopUpYearly = 350;
    const selectEventRepeatPopUpMonthly = 351;
    const selectEventRepeatPopUpWeekly = 352;
    const selectEventRepeatPopUpDaily = 353;
    const selectEventRepeatPopUpHideYes = 354;
    const selectEventRepeatPopUpHideNo = 355;
    const selectEventRepeatPopUpSun = 356;
    const selectEventRepeatPopUpMon = 357;
    const selectEventRepeatPopUpTue = 358;
    const selectEventRepeatPopUpWed = 359;
    const selectEventRepeatPopUpThu = 360;
    const selectEventRepeatPopUpFri = 361;
    const selectEventRepeatPopUpSat = 362;
    const selectEventRepeatPopUpSave = 363;
    const selectEventRepeatPopUpCancel = 364;
    const buttonShowGraph = 365;
    const buttonHealthTrackingActivities = 366;

    // added by DLR 13; Oct 2021;:
    const buttonMedGoalsCancel = 367;
    const buttonMedGoalsSave = 368;
    const fieldMedGoalsTime1 = 369;
    const fieldMedGoalsTime2 = 370;
    const fieldMedGoalsTime3 = 371;
    const fieldMedGoalsTime4 = 372;
    const fieldFolderNameBeginEdit = 373;
    const fieldFolderNameEndEdit = 374;
    const fieldNoteNameBeginEdit = 375;
    const fieldNoteNameEndEdit = 376;
    const fieldNoteContentBeginEdit = 377;
    const fieldNoteContentEndEdit = 378;
    const buttonViewEventFromToDoList = 379;
    const checkboxCheckHealthTrackingEvent = 380;
    const checkboxCheckGenericEvent = 381;

    // added by DLR 14; Oct 2021;:
    const buttonViewNoteMedInfo = 382;
    const buttonViewNoteWellbeing = 383;
    const buttonViewScheduledEventFromToDoList = 384;

    // added by DLR 01; Nov 2021;:
    const buttonTrackMedsNo = 385;
    const buttonTrackMedsYes = 386;
    const buttonTrackMedsCancel = 387;
    const buttonTrackMedsSave = 388;
    const buttonTrackMedsSaveViewGraph = 389;

    // added by DLR 09; Nov 2021;:
    const buttonCogTestGoalCancel = 390;
    const buttonCogTestGoalSpecify = 391;
    const buttonCogTestGoalSave = 392;
    const buttonCogTestGoalStart = 393;

    // added by DLR 16; Nov 2021;:
    const buttonTrackSelectEmotionSurvey = 394; // box 9;
    const buttonSurveyCancel = 395;
    const buttonSurveySave = 396;
    const buttonSurveyLevel1 = 397;
    const buttonSurveyLevel2 = 398;
    const buttonSurveyLevel3 = 399;
    const buttonSurveyLevel4 = 400;
    const buttonSurveyLevel5 = 401;
    const buttonSurveyQuestionSelectSave = 402; // save the question goal
    const buttonSurveyQuestionSelectCancel = 403; // cancel question goal setting
    const buttonSurveyQuestionSelectChoose = 404; // choose a question from list

    // added by DLR 19; Nov 2021;:
    const buttonSurveySaveAndViewGraph = 405;

    const buttonWeightSaveAndViewGraph = 406;
    const buttonBloodPressureTrackSaveAndViewGraph = 407;

    // added by DLR 01; Dec 2021;:
    const buttonCogTestingHelp = 408;

    // added by DLR 09; Dec 2021;:
    const alertEditEventEnterTitle = 409;
    const buttonEditEventEnterTitleOK = 410;

    // added by DLR 10; Dec 2021;:
    const buttonHelpMedInfo = 411;

    const alertEditMedsError = 413;
    const buttonEditMedsErrorOkay = 414;
    const buttonMainProfileCancel = 415;

    const alertNetworkError = 416; // Shows when network error shows swiping to refresh
    const alertNetworkErrorOkay = 417; // Confirm button for network error, swipe to refresh

    const buttonPromptAlertReminderOkay = 418; // Reminder usage alert - okay click
    const reminderAlertPrompt = 419; // Shows when the "use app" reminder shows

    const buttonConfirmDeleteNoteCancel = 420;

    const buttonSurveyLevel1Health = 421;
    const buttonSurveyLevel2Health = 422;
    const buttonSurveyLevel3Health = 423;
    const buttonSurveyLevel4Health = 424;
    const buttonSurveyLevel5Health = 425;

    const buttonSurveyLevel1Emotion = 426;
    const buttonSurveyLevel2Emotion = 427;
    const buttonSurveyLevel3Emotion = 428;
    const buttonSurveyLevel4Emotion = 429;
    const buttonSurveyLevel5Emotion = 430;

    const buttonMedicalInformation = 431;

    const buttonGraphOneCloseWeight = 432;
    const buttonGraphOneCloseBloodPressure = 433;
    const buttonGraphOneCloseDailyMedications = 434;
    const buttonGraphOneClosePhysicalExercise = 435;
    const buttonGraphOneCloseCognitiveExercise = 436;
    const buttonGraphOneCloseWellbeingExercise = 437;
    const buttonGraphOneCloseCognitiveTesting = 438;
    const buttonGraphOneCloseHealthRating = 439;
    const buttonGraphOneCloseEmotionRating = 440;

    const buttonGraphTwoCloseWeight = 441;
    const buttonGraphTwoCloseBloodPressure = 442;
    const buttonGraphTwoCloseDailyMedications = 443;
    const buttonGraphTwoClosePhysicalExercise = 444;
    const buttonGraphTwoCloseCognitiveExercise = 445;
    const buttonGraphTwoCloseWellbeingExercise = 446;
    const buttonGraphTwoCloseCognitiveTesting = 447;
    const buttonGraphTwoCloseHealthRating = 448;
    const buttonGraphTwoCloseEmotionRating = 449;
    const buttonLogOut = 450;

    const buttonConfirmNoteDeleteConfirm = 451;
    // The element below was added earlier. It is commented out below
    // so you can see all of these elements as a group
//    const buttonConfirmDeleteNoteCancel = 420
    const buttonConfirmNoteDeleteDelete = 452;

    const buttonConfirmFolderDeleteConfirm = 453;
    const buttonConfirmFolderDeleteCancel = 454;
    const buttonConfirmFolderDeleteDelete = 455;

    const buttonCognitiveExerciseTestClose = 456;

    const buttonMedicationEditTitle = 457;
    const buttonMedicationEditDescription = 458;
    const buttonMedicationEditToggleOn = 459;
    const buttonMedicationEditToggleOff = 460;
    const buttonCognitiveExerciseSaveAndViewGraph = 461;
    const buttonCognitiveExerciseSave = 462;
    const buttonCognitiveExerciseViewGraph = 463;
    const buttonGraphTwoStartDateSelected = 464;
    const buttonGraphTwoEndDateSelected = 465;

    // 8
    public function getButtonMainToday(): int
    {
        return self::buttonMainToday;
    }

    // 9
    public function getButtonMainCalendar(): int
    {
        return self::buttonMainCalendar;
    }

    // 10
    public function getButtonMainProfile(): int
    {
        return self::buttonMainProfile;
    }

    // 11
    public function getButtonMainNotes(): int
    {
        return self::buttonMainNotes;
    }

    // 12
    public function getButtonMainHelp(): int
    {
        return self::buttonMainHelp;
    }

    // 13
    public function getButtonMainTodayAddEntryEvent(): int
    {
        return self::buttonMainTodayAddEntryEvent;
    }

    // 14
    public function getItemMainTodaySchedule(): int
    {
        return self::itemMainTodaySchedule;
    }

    // 18
    public function getButtonMainCalendarPreviousMonth(): int
    {
        return self::buttonMainCalendarPreviousMonth;
    }

    // 19
    public function getButtonMainCalendarNextMonth(): int
    {
        return self::buttonMainCalendarNextMonth;
    }

    // 20
    public function getItemMainCalendarDay(): int
    {
        return self::itemMainCalendarDay;
    }

    // 30
    public function getButtonHelpBack(): int
    {
        return self::buttonHelpBack;
    }

    // 31
    public function getButtonHelpCreatingEvent(): int
    {
        return self::buttonHelpCreatingEvent;
    }

    // 32
    public function getButtonHelpOverlappingEvents(): int
    {
        return self::buttonHelpOverlappingEvents;
    }

    // 33
    public function getButtonHelpEditingEvent(): int
    {
        return self::buttonHelpEditingEvent;
    }

    // 34
    public function getButtonHelpProfilePage(): int
    {
        return self::buttonHelpProfilePage;
    }

    // 35
    public function getButtonHelpAlarms(): int
    {
        return self::buttonHelpAlarms;
    }

    // 36
    public function getButtonHelpCalendarPage(): int
    {
        return self::buttonHelpCalendarPage;
    }

    // 37
    public function getButtonHelpNotesPage(): int
    {
        return self::buttonHelpNotesPage;
    }

    // 38
    public function getButtonHelpFolderPage(): int
    {
        return self::buttonHelpFolderPage;
    }

    // 39
    public function getViewEditEntryEvent(): int
    {
        return self::viewEditEntryEvent;
    }

    // 40
    public function getFieldEditEntryEvent(): int
    {
        return self::fieldEditEntryEvent;
    }

    // 41
    public function getItemEditEntryEvent(): int
    {
        return self::itemEditEntryEvent;
    }

    // 42
    public function getButtonEditEntryEventHelp(): int
    {
        return self::buttonEditEntryEventHelp;
    }

    // 43
    public function getButtonEditEntryEventCancel(): int
    {
        return self::buttonEditEntryEventCancel;
    }

    // 44
    public function getButtonEditEntryEventSave(): int
    {
        return self::buttonEditEntryEventSave;
    }

    // 55
    public function getFieldMainNotesSearchNotes(): int
    {
        return self::fieldMainNotesSearchNotes;
    }

    // 58
    public function getViewViewNoteFolderEntry(): int
    {
        return self::viewViewNoteFolderEntry;
    }

    // 63
    public function getButtonViewNoteFolderEntryClose(): int
    {
        return self::buttonViewNoteFolderEntryClose;
    }

    // 91
    public function getButtonTimeSelectAlertCancel(): int
    {
        return self::buttonTimeSelectAlertCancel;
    }

    // 92
    public function getButtonTimeSelectAlertSave(): int
    {
        return self::buttonTimeSelectAlertSave;
    }

    // 93
    public function getAlertCalendarSelect(): int
    {
        return self::alertCalendarSelect;
    }

    // 94;
    public function getButtonCalendarSelectAlertCancel(): int
    {
        return self::buttonCalendarSelectAlertCancel;
    }

    // 95;
    public function getButtonCalendarSelectAlertOkay(): int
    {
        return self::buttonCalendarSelectAlertOkay;
    }

    // 96;
    public function getButtonCalendarSelectAlertRepeatForever(): int
    {
        return self::buttonCalendarSelectAlertRepeatForever;
    }

    // 102
    public function getButtonViewEventClose(): int
    {
        return self::buttonViewEventClose;
    }

    // 103
    public function getButtonViewEventDelete(): int
    {
        return self::buttonViewEventDelete;
    }

    // 104
    public function getButtonViewEventEdit(): int
    {
        return self::buttonViewEventEdit;
    }

    // 105
    public function getButtonViewNoteFolderEntryPictureDelete(): int
    {
        return self::buttonViewNoteFolderEntryPictureDelete;
    }

    // 106
    public function getItemNoteFolderEntryPicture(): int
    {
        return self::itemNoteFolderEntryPicture;
    }

    // 214
    public function getButtonEventTimeHour(): int
    {
        return self::buttonEventTimeHour;
    }

    // 215
    public function getButtonEventTimeMinute(): int
    {
        return self::buttonEventTimeMinute;
    }

    // 216
    public function getButtonEventTimeAmPm(): int
    {
        return self::buttonEventTimeAmPm;
    }

    // 217
    public function getFieldStopRepeatDate(): int
    {
        return self::fieldStopRepeatDate;
    }

    // 220
    public function getButtonViewNote(): int
    {
        return self::buttonViewNote;
    }

    // 221
    public function getButtonViewFolder(): int
    {
        return self::buttonViewFolder;
    }

    // 228
    public function getButtonClearSearch(): int
    {
        return self::buttonClearSearch;
    }

    // 229
    public function getButtonSelectSort(): int
    {
        return self::buttonSelectSort;
    }

    // 230
    public function getButtonEmaTest(): int
    {
        return self::buttonEmaTest;
    }

    // 231
    public function getButtonHelpRepeatingEvents(): int
    {
        return self::buttonHelpRepeatingEvents;
    }

    // 232
    public function getButtonHelpSettingReminders(): int
    {
        return self::buttonHelpSettingReminders;
    }

    // 233
    public function getButtonHelpAddingTracking(): int
    {
        return self::buttonHelpAddingTracking;
    }

    // 234
    public function getButtonHelpViewingGraphs(): int
    {
        return self::buttonHelpViewingGraphs;
    }

    // 235
    public function getButtonHelpWellbeingJournal(): int
    {
        return self::buttonHelpWellbeingJournal;
    }

    // 236
    public function getButtonHelpTestingViewController(): int
    {
        return self::buttonHelpTestingViewController;
    }

    // 237
    public function getCheckboxEventNoSpecificTime(): int
    {
        return self::checkboxEventNoSpecificTime;
    }

    // 238
    public function getFieldEventStartTime(): int
    {
        return self::fieldEventStartTime;
    }

    // 239
    public function getFieldEventEndTime(): int
    {
        return self::fieldEventEndTime;
    }

    // 240
    public function getFieldEventDate(): int
    {
        return self::fieldEventDate;
    }

    // 246
    public function getButtonWellbeingJournal(): int
    {
        return self::buttonWellbeingJournal;
    }

    // 247
    public function getButtonChangeGoal(): int
    {
        return self::buttonChangeGoal;
    }

    // 249
    public function getButtonNumPadCancel(): int
    {
        return self::buttonNumPadCancel;
    }

    // 250
    public function getButtonNumPadSave(): int
    {
        return self::buttonNumPadSave;
    }

    // 251
    public function getButtonNumPadBackspace(): int
    {
        return self::buttonNumPadBackspace;
    }

    // 252
    public function getButtonNumPadClear(): int
    {
        return self::buttonNumPadclear;
    }

    public function getButtonNumPadNumeral(): int
    {
        return self::buttonNumPadNumeral;
    }

    // 254
    public function getButtonTrackSelectWeight(): int
    {
        return self::buttonTrackSelectWeight;
    }

    // 255
    public function getButtonTrackSelectBP(): int
    {
        return self::buttonTrackSelectBP;
    }

    // 256
    public function getButtonTrackSelectMeds(): int
    {
        return self::buttonTrackSelectMeds;
    }

    // 257
    public function getButtonTrackSelectPhysEx(): int
    {
        return self::buttonTrackSelectPhysEx;
    }

    // 258
    public function getButtonTrackSelectCognit(): int
    {
        return self::buttonTrackSelectCognit;
    }

    // 259
    public function getButtonTrackSelectWellbeing(): int
    {
        return self::buttonTrackSelectWellbeing;
    }

    // 260
    public function getButtonTrackSelectMental(): int
    {
        return self::buttonTrackSelectMental;
    }

    // 261
    public function getButtonTrackSelectSurvey(): int
    {
        return self::buttonTrackSelectSurvey;
    }

    // 262
    public function getButtonTrackSelectOther(): int
    {
        return self::buttonTrackSelectOther;
    }

    // 263
    public function getButtonTrackSelectCancel(): int
    {
        return self::buttonTrackSelectCancel;
    }

    // 264
    public function getButtonWeightGoalCancel(): int
    {
        return self::buttonWeightGoalCancel;
    }

    // 265
    public function getButtonWeightGoalSpecify(): int
    {
        return self::buttonWeightGoalSpecify;
    }

    // 266
    public function getButtonWeightGoalSave(): int
    {
        return self::buttonWeightGoalSave;
    }

    // 267
    public function getButtonWeightTrackCancel(): int
    {
        return self::buttonWeightTrackCancel;
    }

    // 268
    public function getButtonWeightTrackSpecify(): int
    {
        return self::buttonWeightTrackSpecify;
    }

    // 269
    public function getButtonWeightTrackSave(): int
    {
        return self::buttonWeightTrackSave;
    }

    // 273
    public function getButtonBpTrackCancel(): int
    {
        return self::buttonBpTrackCancel;
    }

    // 274
    public function getButtonBpTrackSpecifyS(): int
    {
        return self::buttonBpTrackSpecifyS;
    }

    // 275
    public function getButtonBpTrackSpecifyD(): int
    {
        return self::buttonBpTrackSpecifyD;
    }

    // 276
    public function getButtonBpTrackSave(): int
    {
        return self::buttonBpTrackSave;
    }

    // 277
    public function getButtonMexGoalCancel(): int
    {
        return self::buttonMexGoalCancel;
    }

    // 278
    public function getButtonMexGoalSpecify(): int
    {
        return self::buttonMexGoalSpecify;
    }

    // 279
    public function getButtonMexGoalSave(): int
    {
        return self::buttonMexGoalSave;
    }

    // 280
    public function getButtonMexTrackCancel(): int
    {
        return self::buttonMexTrackCancel;
    }

    // 281
    public function getButtonMexTrackSpecify(): int
    {
        return self::buttonMexTrackSpecify;
    }

    // 282
    public function getButtonMexTrackSave(): int
    {
        return self::buttonMexTrackSave;
    }

    // 283
    public function getButtonMexTrackSaveViewGraph(): int
    {
        return self::buttonMexTrackSaveViewGraph;
    }

    // 288
    public function getButtonPexGoalCancel(): int
    {
        return self::buttonPexGoalCancel;
    }

    // 289
    public function getButtonPexGoalSpecify(): int
    {
        return self::buttonPexGoalSpecify;
    }

    // 290
    public function getButtonPexGoalSave(): int
    {
        return self::buttonPexGoalSave;
    }

    // 291
    public function getButtonPexTrackCancel(): int
    {
        return self::buttonPexTrackCancel;
    }

    // 292
    public function getButtonPexTrackSpecify(): int
    {
        return self::buttonPexTrackSpecify;
    }

    // 293
    public function getButtonPexTrackSave(): int
    {
        return self::buttonPexTrackSave;
    }

    // 294
    public function getButtonPexTrackSaveViewGraph(): int
    {
        return self::buttonPexTrackSaveViewGraph;
    }


    // 295
    public function getButtonWexGoalCancel(): int
    {
        return self::buttonWexGoalCancel;
    }

    // 296
    public function getButtonWexGoalSpecify(): int
    {
        return self::buttonWexGoalSpecify;
    }

    // 297
    public function getButtonWexGoalSave(): int
    {
        return self::buttonWexGoalSave;
    }

    // 298
    public function getButtonWexTrackCancel(): int
    {
        return self::buttonWexTrackCancel;
    }

    // 299
    public function getButtonWexTrackSpecify(): int
    {
        return self::buttonWexTrackSpecify;
    }

    // 300
    public function getButtonWexTrackSave(): int
    {
        return self::buttonWexTrackSave;
    }

    // 301
    public function getButtonWexTrackSaveViewGraph(): int
    {
        return self::buttonWexTrackSaveViewGraph;
    }

    // 308
    public function getButtonHelpContentBack(): int
    {
        return self::buttonHelpContentBack;
    }

    // 309
    public function getButtonSearchClearMedInfo(): int
    {
        return self::buttonSearchClearMedInfo;
    }

    // 310
    public function getButtonSearchClearWellbeing(): int
    {
        return self::buttonSearchClearWellbeing;
    }

    // 311
    public function getButtonSelectSortMedInfo(): int
    {
        return self::buttonSelectSortMedInfo;
    }

    // 312
    public function getButtonSelectSortWellbeing(): int
    {
        return self::buttonSelectSortWellbeing;
    }

    // 320
    public function getButtonViewFolderMedInfo(): int
    {
        return self::buttonViewFolderMedInfo;
    }

    // 321
    public function getButtonViewFolderWellbeing(): int
    {
        return self::buttonViewFolderWellbeing;
    }

    // 322
    public function getButtonSelectFolder(): int
    {
        return self::buttonSelectFolder;
    }

    // 323
    public function getButtonSelectFolderMedInfo(): int
    {
        return self::buttonSelectFolderMedInfo;
    }

    // 324
    public function getButtonSelectFolderWellbeing(): int
    {
        return self::buttonSelectFolderWellbeing;
    }

    // 329
    public function getFieldSearchNotesMedInfo(): int
    {
        return self::fieldSearchNotesMedInfo;
    }

    // 330
    public function getFieldSearchNotesWellbeing(): int
    {
        return self::fieldSearchNotesWellbeing;
    }

    // 333
    public function getEditEventTitle(): int
    {
        return self::editEventTitle;
    }

    // 334
    public function getEditEventDescription(): int
    {
        return self::editEventDescription;
    }

    // 335
    public function getSelectEventHighPriYes()
    {
        return self::selectEventHighPriYes;
    }

    // 336
    public function getSelectEventHighPriNo(): int
    {
        return self::selectEventHighPriNo;
    }

    // 337
    public function getSelectEventRemindNone(): int
    {
        return self::selectEventRemindNone;
    }

    // 338
    public function getSelectEventRemindStart(): int
    {
        return self::selectEventRemindStart;
    }

    // 339
    public function getSelectEventRemindTen(): int
    {
        return self::selectEventRemindTen;
    }

    // 340
    public function getSelectEventRemindFifteen(): int
    {
        return self::selectEventRemindFifteen;
    }

    // 341
    public function getSelectEventRemindThirty(): int
    {
        return self::selectEventRemindThirty;
    }

    // 342
    public function getSelectEventRemindSixty(): int
    {
        return self::selectEventRemindSixty;
    }

    // 343
    public function getSelectEventRepeatNone(): int
    {
        return self::selectEventRepeatNone;
    }

    // 344
    public function getSelectEventRepeatDaily(): int
    {
        return self::selectEventRepeatDaily;
    }

    // 345
    public function getSelectEventRepeatWeekly(): int
    {
        return self::selectEventRepeatWeekly;
    }

    // 346
    public function getSelectEventRepeatMonthly(): int
    {
        return self::selectEventRepeatMonthly;
    }

    // 347
    public function getSelectEventRepeatYearly(): int
    {
        return self::selectEventRepeatYearly;
    }

    // 348
    public function getSelectEventHealthTrackYes(): int
    {
        return self::selectEventHealthTrackYes;
    }

    // 349
    public function getSelectEventHealthTrackNo(): int
    {
        return self::selectEventHealthTrackNo;
    }

    // 350
    public function getSelectEventRepeatPopUpYearly(): int
    {
        return self::selectEventRepeatPopUpYearly;
    }

    // 351
    public function getSelectEventRepeatPopUpMonthly(): int
    {
        return self::selectEventRepeatPopUpMonthly;
    }

    // 352
    public function getSelectEventRepeatPopUpWeekly(): int
    {
        return self::selectEventRepeatPopUpWeekly;
    }

    // 353
    public function getSelectEventRepeatPopUpDaily(): int
    {
        return self::selectEventRepeatPopUpDaily;
    }

    // 354
    public function getSelectEventRepeatPopUpHideYes(): int
    {
        return self::selectEventRepeatPopUpHideYes;
    }

    // 355
    public function getSelectEventRepeatPopUpHideNo(): int
    {
        return self::selectEventRepeatPopUpHideNo;
    }

    // 356
    public function getSelectEventRepeatPopUpSun(): int
    {
        return self::selectEventRepeatPopUpSun;
    }

    // 357
    public function getSelectEventRepeatPopUpMon(): int
    {
        return self::selectEventRepeatPopUpMon;
    }

    // 358
    public function getSelectEventRepeatPopUpTue(): int
    {
        return self::selectEventRepeatPopUpTue;
    }

    // 359
    public function getSelectEventRepeatPopUpWed(): int
    {
        return self::selectEventRepeatPopUpWed;
    }

    // 360
    public function getSelectEventRepeatPopUpThu(): int
    {
        return self::selectEventRepeatPopUpThu;
    }

    // 361
    public function getSelectEventRepeatPopUpFri(): int
    {
        return self::selectEventRepeatPopUpFri;
    }

    // 362
    public function getSelectEventRepeatPopUpSat(): int
    {
        return self::selectEventRepeatPopUpSat;
    }

    // 363
    public function getSelectEventRepeatPopUpSave(): int
    {
        return self::selectEventRepeatPopUpSave;
    }

    // 364
    public function getSelectEventRepeatPopUpCancel(): int
    {
        return self::selectEventRepeatPopUpCancel;
    }

    // 365
    public function getButtonShowGraph(): int
    {
        return self::buttonShowGraph;
    }

    // 366
    public function getButtonHealthTrackingActivities(): int
    {
        return self::buttonHealthTrackingActivities;
    }

    // 379
    public function getButtonViewEventFromToDoList(): int
    {
        return self::buttonViewEventFromToDoList;
    }

    // 380
    public function getCheckboxCheckHealthTrackingEvent(): int
    {
        return self::checkboxCheckHealthTrackingEvent;
    }

    // 382
    public function getButtonViewNoteMedInfo(): int
    {
        return self::buttonViewNoteMedInfo;
    }

    // 383
    public function getButtonViewNoteWellbeing(): int
    {
        return self::buttonViewNoteWellbeing;
    }

    // 384
    public function getButtonViewScheduledEventFromToDoList(): int
    {
        return self::buttonViewScheduledEventFromToDoList;
    }

    // 385
    public function getButtonTrackMedsNo(): int
    {
        return self::buttonTrackMedsNo;
    }

    // 386
    public function getButtonTrackMedsYes(): int
    {
        return self::buttonTrackMedsYes;
    }

    // 387
    public function getButtonTrackMedsCancel(): int
    {
        return self::buttonTrackMedsCancel;
    }

    // 388
    public function getButtonTrackMedsSave(): int
    {
        return self::buttonTrackMedsSave;
    }

    // 389
    public function getButtonTrackMedsSaveViewGraph(): int
    {
        return self::buttonTrackMedsSaveViewGraph;
    }

    // 394
    public function getButtonTrackSelectEmotionSurvey(): int
    {
        return self::buttonTrackSelectEmotionSurvey;
    }

    // 395
    public function getButtonSurveyCancel(): int
    {
        return self::buttonSurveyCancel;
    }

    // 396
    public function getButtonSurveySave(): int
    {
        return self::buttonSurveySave;
    }

    // 397
    public function getButtonSurveyLevel1(): int
    {
        return self::buttonSurveyLevel1;
    }

    // 398
    public function getButtonSurveyLevel2(): int
    {
        return self::buttonSurveyLevel2;
    }

    // 399
    public function getButtonSurveyLevel3(): int
    {
        return self::buttonSurveyLevel3;
    }

    // 400
    public function getButtonSurveyLevel4(): int
    {
        return self::buttonSurveyLevel4;
    }

    // 401
    public function getButtonSurveyLevel5(): int
    {
        return self::buttonSurveyLevel5;
    }

    // 405
    public function getButtonSurveySaveAndViewGraph(): int
    {
        return self::buttonSurveySaveAndViewGraph;
    }

    // 406
    public function getButtonWeightSaveAndViewGraph(): int
    {
        return self::buttonWeightSaveAndViewGraph;
    }

    // 407
    public function getButtonBloodPressureTrackSaveAndViewGraph(): int
    {
        return self::buttonBloodPressureTrackSaveAndViewGraph;
    }

    // 408
    public function getButtonCogTestingHelp(): int
    {
        return self::buttonCogTestingHelp;
    }

    // 411
    public function getButtonHelpMedInfo(): int
    {
        return self::buttonHelpMedInfo;
    }

    // 421
    public function getButtonSurveyLevel1Health(): int
    {
        return self::buttonSurveyLevel1Health;
    }

    // 422
    public function getButtonSurveyLevel2Health(): int
    {
        return self::buttonSurveyLevel2Health;
    }

    // 423
    public function getButtonSurveyLevel3Health(): int
    {
        return self::buttonSurveyLevel3Health;
    }

    // 424
    public function getButtonSurveyLevel4Health(): int
    {
        return self::buttonSurveyLevel4Health;
    }

    // 425
    public function getButtonSurveyLevel5Health(): int
    {
        return self::buttonSurveyLevel5Health;
    }

    // 426
    public function getButtonSurveyLevel1Emotion(): int
    {
        return self::buttonSurveyLevel1Emotion;
    }

    // 427
    public function getButtonSurveyLevel2Emotion(): int
    {
        return self::buttonSurveyLevel2Emotion;
    }

    // 428
    public function getButtonSurveyLevel3Emotion(): int {
        return self::buttonSurveyLevel3Emotion;
    }

    // 429
    public function getButtonSurveyLevel4Emotion(): int {
        return self::buttonSurveyLevel4Emotion;
    }

    // 430
    public function getButtonSurveyLevel5Emotion(): int {
        return self::buttonSurveyLevel5Emotion;
    }

    // 431
    public function getButtonMedicalInformation(): int {
        return self::buttonMedicalInformation;
    }

    // 432
    public function getButtonGraphOneCloseWeight(): int {
        return self::buttonGraphOneCloseWeight;
    }

    // 433
    public function getButtonGraphOneCloseBloodPressure(): int
    {
        return self::buttonGraphOneCloseBloodPressure;
    }

    // 434
    public function getButtonGraphOneCloseDailyMedications(): int {
        return self::buttonGraphOneCloseDailyMedications;
    }

    // 435
    public function getButtonGraphOneClosePhysicalExercise(): int {
        return self::buttonGraphOneClosePhysicalExercise;
    }

    // 436
    public function getButtonGraphOneCloseCognitiveExercise(): int {
        return self::buttonGraphOneCloseCognitiveExercise;
    }

    // 437
    public function getButtonGraphOneCloseWellbeingExercise(): int {
        return self::buttonGraphOneCloseWellbeingExercise;
    }

    // 438
    public function getButtonGraphOneCloseCognitiveTesting(): int {
        return self::buttonGraphOneCloseCognitiveTesting;
    }

    // 439
    public function getButtonGraphOneCloseHealthRating(): int
    {
        return self::buttonGraphOneCloseHealthRating;
    }

    // 440
    public function getButtonGraphOneCloseEmotionRating(): int {
        return self::buttonGraphOneCloseEmotionRating;
    }

    // 441
    public function getButtonGraphTwoCloseWeight(): int {
        return self::buttonGraphTwoCloseWeight;
    }

    // 442
    public function getButtonGraphTwoCloseBloodPressure(): int {
        return self::buttonGraphTwoCloseBloodPressure;
    }

    // 443
    public function getButtonGraphTwoCloseDailyMedications(): int
    {
        return self::buttonGraphTwoCloseDailyMedications;
    }

    // 444
    public function getButtonGraphTwoClosePhysicalExercise(): int
    {
        return self::buttonGraphTwoClosePhysicalExercise;
    }

    // 445
    public function getButtonGraphTwoCloseCognitiveExercise(): int {
        return self::buttonGraphTwoCloseCognitiveExercise;
    }

    // 446
    public function getButtonGraphTwoCloseWellbeingExercise(): int
    {
        return self::buttonGraphTwoCloseWellbeingExercise;
    }

    // 447
    public function getButtonGraphTwoCloseCognitiveTesting(): int {
        return self::buttonGraphTwoCloseCognitiveTesting;
    }

    // 448
    public function getButtonGraphTwoCloseHealthRating(): int
    {
        return self::buttonGraphTwoCloseHealthRating;
    }

    // 449
    public function getButtonGraphTwoCloseEmotionRating(): int
    {
        return self::buttonGraphTwoCloseEmotionRating;
    }

    // 450
    public function getButtonLogOut(): int
    {
        return self::buttonLogOut;
    }

    // 464
    public function buttonGraphTwoStartDateSelected(): int {
        return self::buttonGraphTwoStartDateSelected;
    }

    // 465
    public function buttonGraphTwoEndDateSelected(): int {
        return self::buttonGraphTwoEndDateSelected;
    }

    public function getSelectEventRepeatPopUpDay(int $dayOfWeek): int
    {
        switch ($dayOfWeek) {
            case 0:
                return $this->getSelectEventRepeatPopUpSun();
            case 1:
                return $this->getSelectEventRepeatPopUpMon();
            case 2:
                return $this->getSelectEventRepeatPopUpTue();
            case 3:
                return $this->getSelectEventRepeatPopUpWed();
            case 4:
                return $this->getSelectEventRepeatPopUpThu();
            case 5:
                return $this->getSelectEventRepeatPopUpFri();
            case 6:
                return $this->getSelectEventRepeatPopUpSat();
        }

        return -1;
    }

    public function getSelectEventRepeatPopUpRepeat(string $value): int
    {
        switch ($value) {
            case 'daily':
                return $this->getSelectEventRepeatPopUpDaily();
            case 'weekly':
                return $this->getSelectEventRepeatPopUpWeekly();
            case 'monthly':
                return $this->getSelectEventRepeatPopUpMonthly();
            case 'yearly':
                return $this->getSelectEventRepeatPopUpYearly();
        }

        return -1;
    }

    public function getSelectEventRepeatByWord(string $value): int
    {
        switch ($value) {
            case 'none':
                return $this->getSelectEventRepeatNone();
            case 'daily':
                return $this->getSelectEventRepeatDaily();
            case 'weekly':
                return $this->getSelectEventRepeatWeekly();
            case 'monthly':
                return $this->getSelectEventRepeatMonthly();
            case 'yearly':
                return $this->getSelectEventRepeatYearly();
        }

        return -1;
    }

    public function getSelectEventRemindFromWord(string $value): int
    {
        switch ($value) {
            case 'none':
                return $this->getSelectEventRemindNone();
            case 'start':
                return $this->getSelectEventRemindStart();
            case '10':
                return $this->getSelectEventRemindTen();
            case '15':
                return $this->getSelectEventRemindFifteen();
            case '30':
                return $this->getSelectEventRemindThirty();
            case '60':
                return $this->getSelectEventRemindSixty();
        }

        return -1;
    }
}