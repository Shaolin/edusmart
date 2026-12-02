<?php

use App\Http\Controllers\Admin\ClassSubjectTeacherController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\LogoController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\TeacherClassController;
use App\Http\Controllers\Teacher\TeacherResultController;
use App\Http\Controllers\Teacher\TeacherStudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TermController;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/



Route::get('/', function () {
    return view('welcome');
});

Route::view('/about', 'about')->name('about');

Route::view('/features', 'features')->name('features');

Route::view('/contact', 'contact')->name('contact');

Route::view('/pricing', 'pricing')->name('pricing');




// Redirect root → students list
// Route::get('/', function () {
//     return redirect()->route('students.index');
// })->middleware(['auth'])->name('home');



// ===============================
// Students
// ===============================

// View (teachers + admins)
Route::middleware(['auth'])->group(function () {
    Route::get('students', [StudentController::class, 'index'])->name('students.index');
    // Inactive student management (admin only)
Route::get('students/inactive', [StudentController::class, 'inactive'])
    ->middleware('admin')
    ->name('students.inactive');

Route::patch('students/{student}/reactivate', [StudentController::class, 'reactivate'])
    ->middleware('admin')
    ->name('students.reactivate');

    // Put static routes before dynamic ones
    Route::get('students/create', [StudentController::class, 'create'])
        ->middleware('admin')
        ->name('students.create');
    Route::post('students', [StudentController::class, 'store'])
        ->middleware('admin')
        ->name('students.store');

        //    create students from whatsapp list


    

   
    Route::get('/students/bulk-create', [StudentController::class, 'bulkCreate'])
    ->name('students.bulkCreate');

Route::post('/students/bulk-store', [StudentController::class, 'bulkStore'])
    ->name('students.bulkStore');

    Route::get('/students/bulk', [StudentController::class, 'bulk'])
    ->name('students.bulk');


    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('students/{student}/edit', [StudentController::class, 'edit'])
        ->middleware('admin')
        ->name('students.edit');
    Route::put('students/{student}', [StudentController::class, 'update'])
        ->middleware('admin')
        ->name('students.update');
    Route::delete('students/{student}', [StudentController::class, 'destroy'])
        ->middleware('admin')
        ->name('students.destroy');

    Route::post('students/promote', [StudentController::class, 'promote'])
        ->middleware('admin')
        ->name('students.promote');

    //     Route::post('/send-result/{student}', [StudentController::class, 'sendResult'])
    //  ->name('send.result');

    //  Route::post('/send-result/{student}', [StudentController::class, 'sendResult'])
    // ->middleware('auth') 
    // ->name('send.result');

    Route::get('/students/{student}/send-whatsapp', [StudentController::class, 'sendResultWhatsapp'])->name('students.sendWhatsapp');

//     Route::get('/students/{student}/send-whatsapp', function ($student) {
//     dd('Route reached', $student);
// })->name('students.sendWhatsapp');


    
});

// ===============================
//  logo
// ===============================


// Route::get('/school_logos/{filename}', [LogoController::class, 'show'])
//     ->name('school.logo');
    // Route::get('/school-logo/{filename}', [LogoController::class, 'show'])
    // ->name('school.logo');


// ===============================
// Guardians
// ===============================

Route::middleware(['auth'])->group(function () {
    Route::get('guardians', [GuardianController::class, 'index'])->name('guardians.index');

    // Static routes first
    Route::get('guardians/create', [GuardianController::class, 'create'])
        ->middleware('admin')
        ->name('guardians.create');
    Route::post('guardians', [GuardianController::class, 'store'])
        ->middleware('admin')
        ->name('guardians.store');

    Route::get('guardians/{guardian}', [GuardianController::class, 'show'])->name('guardians.show');
    Route::get('guardians/{guardian}/edit', [GuardianController::class, 'edit'])
        ->middleware('admin')
        ->name('guardians.edit');
    Route::put('guardians/{guardian}', [GuardianController::class, 'update'])
        ->middleware('admin')
        ->name('guardians.update');
    Route::delete('guardians/{guardian}', [GuardianController::class, 'destroy'])
        ->middleware('admin')
        ->name('guardians.destroy');
});


// ===============================
// Teachers (Admin only)
// ===============================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('teachers', TeacherController::class);
});

// ===============================
// Classes
// ===============================
Route::middleware(['auth'])->group(function () {
    Route::resource('classes', ClassController::class);

    // Promote class (only for admins ideally)
    Route::post('/classes/{id}/promote', [ClassController::class, 'promoteClass'])
        ->name('classes.promote');

      // Show manual student promotion page
    Route::get('/classes/{classId}/promote-manually', [ClassController::class, 'showPromotionForm'])
        ->name('classes.promote-manually');

    
Route::post('/classes/{classId}/promote-manually', [ClassController::class, 'processManualPromotion'])
    ->name('classes.process-manual-promotion');

});


// ===============================
// Dashboard
// ===============================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');

// ===============================
// Fees
// ===============================
    
    Route::resource('fees', FeeController::class)->middleware('auth');
// ===============================
// Payment
// ===============================
    
Route::resource('payments', PaymentController::class);

// ----------------------------
//  Fee Payments (Admin Only)
// ----------------------------
Route::middleware(['auth'])->group(function () {

    // Resource routes for fee_payments
  
        
Route::resource('fee_payments', FeePaymentController::class);

    // AJAX: get students by class
    Route::get('students/by-class/{classId}', [FeePaymentController::class, 'getStudentsByClass'])
        ->name('students.byClass');
});

// Receipt


Route::middleware(['auth'])->group(function () {
    // View a specific student's receipt (web)
    Route::get('/receipts/view', [ReceiptController::class, 'view'])->name('receipts.view');

    // Download receipt as PDF
    Route::get('/receipts/{payment}/download', [ReceiptController::class, 'download'])->name('receipts.download');

    // Existing show method
    Route::get('/receipts/{payment}', [ReceiptController::class, 'show'])->name('receipts.show');


    Route::get('students/{student}/fees/download', [StudentController::class, 'downloadReceipt'])->name('students.fees.download');
Route::get('students/{student}/fees/sendWhatsapp', [StudentController::class, 'sendReceiptWhatsapp'])->name('students.fees.sendWhatsapp');

});



/// Schools

Route::resource('schools', SchoolController::class);

/// Results
// Route::resource('results', ResultController::class);






Route::prefix('results')->group(function () {
    Route::get('/', [ResultController::class, 'index'])->name('results.index');

    Route::get('/select-class', [ResultController::class, 'selectClass'])->name('results.selectClass');

    Route::get('/class/{class_id}/students', [ResultController::class, 'showStudents'])->name('results.showStudents');

    Route::get('/create/{student_id}', [ResultController::class, 'createResult'])->name('results.createResult');
    Route::post('/store', [ResultController::class, 'storeResult'])->name('results.storeResult');

    Route::get('/{id}/edit', [ResultController::class, 'edit'])->name('results.edit');
    Route::put('/{id}', [ResultController::class, 'update'])->name('results.update');
    Route::delete('/{id}', [ResultController::class, 'destroy'])->name('results.destroy');

    Route::get('/view/{student_id}/{term_id}/{session_id}', [ResultController::class, 'view'])->name('results.view');
    Route::get('/{student_id}/{term_id}/{session_id}/generate', [ResultController::class, 'generate'])->name('results.generate');

    // Annual Result
    Route::get('/annual/{student_id}/{session_id}', [ResultController::class, 'annualResult'])
        ->name('results.annual');

    Route::get('/edit-all/{student_id}/{term_id}/{session_id}', [ResultController::class, 'editAll'])->name('results.editAll');

    Route::get('/class/{class_id}/ranking', [ResultController::class, 'classRanking'])->name('results.classRanking');
//Broadsheet
    Route::get('/results/broadsheet/{class_id}', [ResultController::class, 'broadsheet'])
    ->name('results.broadsheet');

  

Route::get('/results/broadsheet/{class_id}/download', [ResultController::class, 'downloadBroadsheet'])
    ->name('results.broadsheet.download');
});

// AcademicSessions

Route::resource('sessions', \App\Http\Controllers\AcademicSessionController::class);

// Terms

Route::resource('terms', TermController::class);

// Subjects

Route::resource('subjects', SubjectController::class);

// Whatsapp

Route::get('/test-whatsapp', function (WhatsAppService $whatsapp) {
    return $whatsapp->sendMessage('2348012345678', 'Hello from mock mode!');
});





Route::middleware(['auth', 'teacher'])
    ->prefix('teacher')
    ->name('teachers.')
    ->group(function () {
       
        Route::get('/students', [TeacherStudentController::class, 'index'])->name('students');
        Route::get('/results', [TeacherResultController::class, 'index'])->name('results');
        Route::get('/classes', [TeacherClassController::class, 'index'])->name('classes');
        Route::get('/classes/{class}/students', [ClassController::class, 'students'])
    ->name('classes.students');

        // Annual Result
        Route::get('/results/annual/{student_id}/{session_id}', [TeacherResultController::class, 'annualResult'])
            ->name('results.annual');
            

         // New Attendance Routes
         Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
         Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    });

    // Teacher routes
Route::prefix('teacher')->name('teachers.')->middleware(['auth', 'teacher'])->group(function () {
    Route::get('/students', [TeacherStudentController::class, 'index'])->name('students');

      // Send result route for teachers
  

Route::get('/send-result/{student}', [TeacherResultController::class, 'sendResultWhatsapp'])
    ->name('results.send');

    


});

    

// ===============================
// Teacher Result Controller
// ===============================





Route::prefix('teacher')->middleware(['auth'])->group(function () {
    // Show all students assigned to teacher’s class
    Route::get('results', [TeacherResultController::class, 'index'])->name('teachers.results.index');

    // Enter/edit results for one student
    Route::get('students/{student}/results', [TeacherResultController::class, 'edit'])->name('teachers.results.edit');
    // Enter/ results for one student
    Route::get('students/{student}/results', [TeacherResultController::class, 'edit'])->name('teachers.results.edit');

    // Save result entries
    Route::put('students/{student}/results', [TeacherResultController::class, 'update'])->name('teachers.results.update');
    //Create
    Route::get('/teacher/results/{student}/create', [TeacherResultController::class, 'create'])
    ->name('teachers.results.create');
     // View Result 
    Route::get('/teacher/results/{student}/view', [TeacherResultController::class, 'show'])
     ->name('teachers.results.show');
//     Route::get('/teachers/results/{student_id}/{term_id}/{session_id}', 
//     [TeacherResultController::class, 'show']
// )->name('teachers.results.show');
         // Student  Result 
     Route::get('/teacher/results/{student}/report', [TeacherResultController::class, 'report'])
    ->name('teachers.results.report');
        // Student  Result  download
    Route::get('/teacher/results/{student}/download', [TeacherResultController::class, 'download'])
    ->name('teachers.results.download');

    Route::get(
    '/teachers/results/annual/{student}/{session_id}/download',
    [TeacherResultController::class, 'downloadAnnualResult']
)->name('teachers.results.annual.download');


// Annual result

Route::get(
    '/teachers/results/annual/{student}/{session_id}/send-whatsapp',
    [TeacherStudentController::class, 'sendAnnualResultWhatsapp']
)->name('teachers.results.annual.sendWhatsapp');

});


// ===============================
// Class Subject Controller
// ===============================



// Show all assignments
Route::get('/admin/class-subject-teacher', [ClassSubjectController::class, 'index'])
    ->name('class_subject_teacher.index');

// Show form to assign a subject to a class
Route::get('/admin/class-subject-teacher/create', [ClassSubjectController::class, 'create'])
    ->name('class_subject_teacher.create');

// Store the assignment
Route::post('/admin/class-subject-teacher', [ClassSubjectController::class, 'store'])
    ->name('class_subject_teacher.store');

// Optional: edit an existing assignment
Route::get('/admin/class-subject-teacher/{assignment}/edit', [ClassSubjectController::class, 'edit'])
    ->name('class_subject_teacher.edit');

// Optional: update an existing assignment
Route::put('/admin/class-subject-teacher/{assignment}', [ClassSubjectController::class, 'update'])
    ->name('class_subject_teacher.update');

// Optional: delete an assignment
Route::delete('/admin/class-subject-teacher/{assignment}', [ClassSubjectController::class, 'destroy'])
    ->name('class_subject_teacher.destroy');

  

// Attendance


// Route::middleware(['auth', 'teacher'])->group(function () {
//     Route::get('/teacher/attendance', [AttendanceController::class, 'index'])->name('teachers.attendance.index');
//     Route::post('/teacher/attendance', [AttendanceController::class, 'store'])->name('teachers.attendance.store');
// });





// ===============================
// Forget Password
// ===============================

// ===============================
// School Setting
// ===============================

Route::get('/school-settings', [SchoolSettingController::class, 'edit'])
    ->name('school-settings.edit');

Route::put('/school-settings', [SchoolSettingController::class, 'update'])
    ->name('school-settings.update');


// ===============================
// Profile
// ===============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/test-wa', function () {
    return redirect('https://wa.me/2348012345678?text=Hello');
});


Route::get(
    'results/results/board-excel/{class_id}/page',
    [ResultController::class, 'boardExcelPage']
)->name('results.board.excel.page');
Route::get(
    'results/results/board-excel/{class_id}',
    [ResultController::class, 'boardExcel']
)->name('results.board.excel');



require __DIR__.'/auth.php';
