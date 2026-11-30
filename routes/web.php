<?php

use App\Http\Controllers\UiChatifyController;
use App\Models\Attendance;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ParentsController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\AnnouncesController;
use App\Http\Controllers\ExamPointController;
use App\Http\Controllers\TestItemsController;
use App\Http\Controllers\AdvertisesController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ResultFormController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ReedemItemsController;
use App\Http\Controllers\ReedemPointController;
use App\Http\Controllers\birthdayPoinController;
use App\Http\Controllers\BookCollectionController;
use App\Http\Controllers\CalendarAcademicController;
use App\Http\Controllers\EcertificateController;
use App\Http\Controllers\historyCertificateController;
use App\Http\Controllers\ScheduleClassController;
use App\Http\Controllers\StudentBiodataController;
use App\Http\Controllers\ParentStudentsController;
use App\Http\Controllers\PointCategoriesController;
use App\Http\Controllers\ReviewTestPaperController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [UsersController::class, 'viewLogin']);
Route::post('/login', [UsersController::class, 'login']);
Route::get('/logout', [UsersController::class, 'logout']);
// Route::get('/tes', [UsersController::class, 'tes']);


Route::get('/print', [UsersController::class, 'print']);
Route::get('/printInvoice/{paymentId}', [PaymentController::class, 'printInvoice']);
Route::prefix('landing-page')->group(
    function () {
        Route::get('/redeem-point', [LandingPageController::class, 'redeemPoint']);
        Route::get('/redeem-point/{studentId}', [LandingPageController::class, 'redeemPointStudent']);
        Route::post('/store-redeem-point', [LandingPageController::class, 'storeReedemPoint']);
        Route::get('/e-certificate/{id}', [LandingPageController::class, 'eCertificate']);
        Route::get('/extra-point', [LandingPageController::class, 'extraPoint']);
        Route::post('/extra-point/store', [LandingPageController::class, 'storeExtraPoint'])->name('landing-page.extra-point.store');
    }
);

Route::get('generate', function () {
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    echo 'ok';
});

Route::middleware(['web'])->group(function () {
    Route::get('/user', [UsersController::class, 'profile']);
    Route::post('/user/{user}', [UsersController::class, 'update']);
    Route::get('/dashboard', [UsersController::class, 'index']);
    Route::resource('/advertise', AdvertisesController::class);
    Route::resource('/announces', AnnouncesController::class);
    Route::resource('/reedemItems', ReedemItemsController::class);
    Route::resource('/pointCategories', PointCategoriesController::class);
    Route::resource('/tests', TestItemsController::class);
    Route::resource('/parents', ParentsController::class);
    Route::delete('/schedule-class/delete', [ScheduleClassController::class, 'delete']);
    Route::resource('/schedule-class', ScheduleClassController::class);
    Route::post('/parentStudent', [ParentsController::class, 'storeParentStudents']);
    Route::delete('/parentStudent/{id}', [ParentsController::class, 'deleteParentStudents']);
    Route::get('/update-otp/{id}', [ParentsController::class, 'updateOtp']);
    Route::prefix('score')->group(function () {
        Route::get('/form', [ScoreController::class, 'index']);
        Route::get('/form-create', [ScoreController::class, 'formCreate']);
        Route::get('/form-last/{priceId}', [ScoreController::class, 'createLast']);
        Route::get('/ajax-last-class', [ScoreController::class, 'ajaxLastClass']);
        Route::get('/create', [ScoreController::class, 'create']);
        Route::get('/create-last', [ScoreController::class, 'createLastFrom']);
        Route::get('/last', [ScoreController::class, 'lastForm']);
        Route::get('/students/filter', [ScoreController::class, 'filterStudent']);
        Route::get('/filterScore', [ScoreController::class, 'filter']);
        Route::post('/store', [ScoreController::class, 'store']);
        Route::post('/update/{score}', [ScoreController::class, 'update']);
    });
    Route::get('/history-test', [ScoreController::class, 'historyTest']);
    Route::prefix('attendance')->group(function () {
        Route::get('/form/{priceId}', [AttendanceController::class, 'create']);
        Route::get('/class', [AttendanceController::class, 'index']);
        Route::post('/store', [AttendanceController::class, 'store']);
        Route::get('/edit/{attendance}', [AttendanceController::class, 'edit']);
        Route::post('/update/{attendance}', [AttendanceController::class, 'update']);
        Route::get('/reminder', [AttendanceController::class, 'reminder']);
        Route::get('/reminder-done', [AttendanceController::class, 'reminderDone']);
        Route::get('/reminder-absen', [AttendanceController::class, 'reminderAbsen']);
        Route::post('/reminder-comment/{id}', [AttendanceController::class, 'addComment']);
        Route::get('/reminder-edit/{id}', [AttendanceController::class, 'reminderEdit']);
        Route::post('/reminder-update/{id}', [AttendanceController::class, 'reminderUpdate']);
        Route::get('/get-class', [AttendanceController::class, 'getClass']);
        Route::post('/update-class', [AttendanceController::class, 'updateClass']);
        Route::get('/get-student', [AttendanceController::class, 'ajaxStudent']);
        Route::post('/update-star', [AttendanceController::class, 'updateStar'])->name('update-star');
        Route::post('/set-assistant', [AttendanceController::class, 'setAssistant'])->name('set-assistant');
        Route::post('/remove-assistant', [AttendanceController::class, 'removeAssistant'])->name('remove-assistant');
        Route::post('/remove-star', [AttendanceController::class, 'removeStar'])->name('remove-star');
    });
    Route::get('/mutasi', [AttendanceController::class, 'mutasi']);
    Route::post('/mutasi', [AttendanceController::class, 'storeMutasi']);
    Route::get('/history-attendance', [AttendanceController::class, 'historyAttendance']);
    Route::get('/reedemPoint', [ReedemPointController::class, 'create']);
    Route::post('/reedemPoint', [ReedemPointController::class, 'store']);
    Route::get('/saldo-awal', [ReedemPointController::class, 'saldoAwal']);
    Route::get('/saldo-awal/form/{id}', [ReedemPointController::class, 'createSaldoAwal']);
    Route::post('/saldo-awal', [ReedemPointController::class, 'storeSaldoAwal']);
    Route::post('/pemberian-saldo', [ReedemPointController::class, 'giftPoint']);
    Route::get('/history-point', [ReedemPointController::class, 'histori']);
    Route::get('/history-point/{studentid}', [ReedemPointController::class, 'historiAjax']);
    Route::get('/students/filter', [ScoreController::class, 'filterStudentByName']);
    Route::get('/get-barcode-student', [ParentStudentsController::class, 'student']);
    Route::get('/barcode-student', [ParentStudentsController::class, 'barcode']);
    Route::get('/barcode-download/{id}', [ParentStudentsController::class, 'download']);
    Route::get('/barcode-print/{id}', [ParentStudentsController::class, 'print']);
    Route::get('/barcode-print-all', [ParentStudentsController::class, 'printAll']);
    Route::get('/review', [ReviewTestPaperController::class, 'index']);
    Route::get('/review-done/{id}', [ReviewTestPaperController::class, 'done']);
    Route::post('/review-comment/{id}', [ReviewTestPaperController::class, 'comment']);
    Route::delete('/review/{id}', [ReviewTestPaperController::class, 'destroy']);
    Route::resource('/e-certificate', EcertificateController::class);
    Route::delete('bulk/follow-up', [FollowUpController::class, 'bulkDestroy'])->name('bulk.follow-up');
    Route::resource('/follow-up', FollowUpController::class);

    Route::post('/teacher-transfer', [AttendanceController::class, 'mutasi_class'])->name('mutasi-class');

    Route::get('/result-form', [ResultFormController::class, 'index']);
    Route::post('/result-form/{id}', [ResultFormController::class, 'update'])->name('result-form.update');

    Route::get('/birthday-point', [birthdayPoinController::class, 'index']);
    Route::post('/birthday-point/store', [birthdayPoinController::class, 'store'])->name('birthday-point.store');

    Route::get('/extra-point', [ExamPointController::class, 'index']);
    Route::post('/extra-point/store', [ExamPointController::class, 'store'])->name('extra-point.store');

    Route::get('/history-certificate', [historyCertificateController::class, 'index'])->name('history-certificate.index');

    Route::prefix('students-biodata')->group(function () {
        Route::get('/', [StudentBiodataController::class, 'index'])->name('students-biodata.index');
        Route::get('/search', [StudentBiodataController::class, 'search'])->name('students-biodata.search');
        Route::get('/{studentId}/certificates/download', [\App\Http\Controllers\API\SertificateController::class, 'getNewResult'])
            ->middleware('auth:staff,teacher')
            ->name('students-biodata.certificates.download');
        Route::post('/{student}/notes', [\App\Http\Controllers\StudentNoteController::class, 'store'])->name('students-biodata.notes.store');
        Route::put('/{student}/notes/{note}', [\App\Http\Controllers\StudentNoteController::class, 'update'])->name('students-biodata.notes.update');
        Route::delete('/{student}/notes/{note}', [\App\Http\Controllers\StudentNoteController::class, 'destroy'])->name('students-biodata.notes.destroy');
    });

    Route::prefix('history-chat')->group(function () {
        Route::get('/', [UiChatifyController::class, 'index'])->name('history-chat.index');
        Route::get('/{id}', [UiChatifyController::class, 'show'])->name('history-chat.show');
    });

    Route::prefix('teacher-reminder')->group(function () {
        Route::get('/', [\App\Http\Controllers\TeacherReminderController::class, 'index'])->name('teacher-reminder.index');
        Route::get('/create', [\App\Http\Controllers\TeacherReminderController::class, 'create'])->name('teacher-reminder.create');
        Route::post('/store', [\App\Http\Controllers\TeacherReminderController::class, 'store'])->name('teacher-reminder.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\TeacherReminderController::class, 'edit'])->name('teacher-reminder.edit');
        Route::post('/{id}/update', [\App\Http\Controllers\TeacherReminderController::class, 'update'])->name('teacher-reminder.update');
        Route::delete('/{id}/delete', [\App\Http\Controllers\TeacherReminderController::class, 'destroy'])->name('teacher-reminder.destroy');
        Route::put('/update_status/{id}', [\App\Http\Controllers\TeacherReminderController::class, 'updateStatus'])->name('teacher-reminder.update_status');
    });

    // teacher-notes
    Route::prefix('teacher-notes')->group(function () {
        Route::get('/', [\App\Http\Controllers\TeacherNotesController::class, 'index'])->name('teacher-notes.index');
        Route::get('/create', [\App\Http\Controllers\TeacherNotesController::class, 'create'])->name('teacher-notes.create');
        Route::post('/store', [\App\Http\Controllers\TeacherNotesController::class, 'store'])->name('teacher-notes.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\TeacherNotesController::class, 'edit'])->name('teacher-notes.edit');
        Route::post('/{id}/update', [\App\Http\Controllers\TeacherNotesController::class, 'update'])->name('teacher-notes.update');
        Route::delete('/{id}/delete', [\App\Http\Controllers\TeacherNotesController::class, 'destroy'])->name('teacher-notes.destroy');
    });

    Route::prefix('calendar')->group(function () {
        Route::get('/', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    });

    Route::prefix('class-info')->group(function () {
        Route::get('/', [\App\Http\Controllers\ClassInfoController::class, 'index'])->name('class-info.index');
    });

    Route::get('/calendar-academic', [CalendarAcademicController::class, 'index'])->name('calendar.academic.index');
    Route::get('/calendar-events-json', [CalendarAcademicController::class, 'getEvents'])->name('calendar.events');
    Route::post('/calendar-academic', [CalendarAcademicController::class, 'store'])->name('calendar-academic.store');
    Route::put('/calendar-academic/{id}', [CalendarAcademicController::class, 'update'])->name('calendar-academic.update');
    Route::delete('/calendar-academic/{id}', [CalendarAcademicController::class, 'destroy'])->name('calendar-academic.destroy');

    Route::get('/book-collection', [BookCollectionController::class, 'index'])->name('book-collection.index');
    Route::post('/book-collection/take', [BookCollectionController::class, 'markAsTaken'])->name('book-collection.mark-as-taken');

    Route::prefix('lesson-plan')->group(function () {
        Route::get('/', [\App\Http\Controllers\LessonPlanController::class, 'index'])->name('lesson-plan.index');
        Route::get('/create', [\App\Http\Controllers\LessonPlanController::class, 'create'])->name('lesson-plan.create');
        Route::post('/store', [\App\Http\Controllers\LessonPlanController::class, 'store'])->name('lesson-plan.store');
        Route::get('/get-classes', [\App\Http\Controllers\LessonPlanController::class, 'getClassesByDay'])->name('lesson-plan.get-classes');
        Route::get('/get-last-agenda', [\App\Http\Controllers\LessonPlanController::class, 'getLastAgenda'])->name('lesson-plan.get-last-agenda');
        Route::get('/{id}', [\App\Http\Controllers\LessonPlanController::class, 'show'])->name('lesson-plan.show');
        Route::get('/{id}/edit', [\App\Http\Controllers\LessonPlanController::class, 'edit'])->name('lesson-plan.edit');
        Route::put('/{id}/update', [\App\Http\Controllers\LessonPlanController::class, 'update'])->name('lesson-plan.update');
        Route::delete('/{id}/delete', [\App\Http\Controllers\LessonPlanController::class, 'destroy'])->name('lesson-plan.destroy');
    });

    // print out
    Route::prefix('print-out')->group(function () {
        Route::get('/', [\App\Http\Controllers\PrintOutController::class, 'index'])->name('print-out.index');
        Route::get('/create', [\App\Http\Controllers\PrintOutController::class, 'create'])->name('print-out.create');
        Route::post('/store', [\App\Http\Controllers\PrintOutController::class, 'store'])->name('print-out.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\PrintOutController::class, 'edit'])->name('print-out.edit');
        Route::post('/{id}/update', [\App\Http\Controllers\PrintOutController::class, 'update'])->name('print-out.update');
        Route::delete('/{id}/delete', [\App\Http\Controllers\PrintOutController::class, 'destroy'])->name('print-out.destroy');
    });
});
