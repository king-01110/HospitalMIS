<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;

use App\Http\Controllers\ExampleController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HospitalIncomeController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\InvoiceController;

use App\Http\Controllers\MedicineStockController;

use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryController;

use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffSalaryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
/*use App\Http\Controllers\ChatController;*/


Route::get('/', function () {
    return view('welcome');
});




Route::get('/doctor/create',[DoctorController::class,'create'])->name('do_c');
Route::get('/doctor',[DoctorController::class,'index'])->name('do_l');
Route::post('/doctor',[DoctorController::class,'store']);
Route::get('/doctor/{doctor}/edit',[DoctorController::class,'edit'])->name('doctor.edit');
Route::get('/doctor/{doctor}',[DoctorController::class,'show']);
Route::patch('/doctor/{doctor}',[DoctorController::class,'update']);
Route::delete('/doctor/{doctor}',[DoctorController::class,'destroy'])->name('doctor.destroy');
Route::get('/doctor/{doctor}/print', [DoctorController::class, 'printt'])->name('doctor.print');
Route::delete('/doctors/{id}', [DoctorController::class, 'deleteDoctor'])->name('doctors.delete');


Route::get('/department',[DepartmentController::class,'index'])->name('d_l');
Route::get('/department/create',[DepartmentController::class,'create'])->name('d_c');
Route::post('/department',[DepartmentController::class,'store'])->name('d_s');
Route::get('/department/{department}/edit',[DepartmentController::class,'edit']);
Route::get('/department/{department}',[DepartmentController::class,'show'])->name('department.show');
Route::patch('/department/{department}',[DepartmentController::class,'update'])->name('department.update');
Route::delete('/department/{department}',[DepartmentController::class,'destroy']);



/*Route::resource('patients', PatientController::class);*/
/*Route::delete('/patients/{id}/delete', [PatientController::class, 'destroy'])->name('patients.destroy');*/
/*Route::post('/patients/{id}/repay', [PatientController::class, 'repayFees'])->name('patients.repay');*/
/*Route::post('patients/repay/{id}', [PatientController::class, 'repay'])->name('patients.repay');*/

//Route::resource('patients', PatientController::class);
route::get('/patients/create',[PatientController::class, 'create'])->name('pa_c');
route::get('/patients',[PatientController::class, 'index'])->name('pa_l');
route::post('/patients',[PatientController::class, 'store'])->name('patients.store');
route::get('/patients/{patient}',[PatientController::class, 'show'])->name('patient.show');
/*route::get('/patients/{patient}/edit',[PatientController::class, 'edit'])->name('patients.edit');*/
route::Patch('/patients/{patient}',[PatientController::class, 'update'])->name('patients.update');
route::delete('/patients/{patient}',[PatientController::class, 'destroy']);
// Repay route

// web.php

Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');
//Route::put('/patients/{id}', [PatientController::class, 'update'])->name('patients.update');


/*Route::get('/patients/{id}', [PatientController::class, 'show'])->name('patients.show');
Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');*/

/*Route::get('patients_repay',[PatientController::class,'repayIndex'])->name('patient');*/
/*Route::post('patients/repay/{id}', [PatientController::class, 'repay'])->name('patients.repay');*/


/*Route::get('/patients/repay', [PatientController::class, 'repayIndex'])->name('patients.repay.index');*/

Route::get('patient-repay',[PatientController::class,'repayIndex'])->name('patients.repay.index');
// Route to handle the repayment
Route::patch('/patients/repay/{id}', [PatientController::class, 'repay'])->name('patients.repay');


Route::get('/patients/{id}', [PatientController::class, 'show'])->name('patients.show');
Route::get('/patient/{id}/card', [PatientController::class, 'generatePatientCard'])->name('patient.card');

Route::post('patients/{patient}/prescription', [PatientController::class, 'savePrescription'])->name('patients.prescription.save');
Route::get('patients/{patient}/prescription/pdf', [PatientController::class, 'downloadPrescriptionPdf'])->name('patients.prescription.pdf');

/*Route::get('/prescriptions/{patientId}/{doctorId}/print', [PrescriptionController::class, 'printPrescription'])->name('prescriptions.print');*/
Route::get('/prescriptions/{patientId}/{doctorId}/print', [PrescriptionController::class, 'printPrescription'])
    ->name('prescriptions.print');






Route::get('/reports/daily', [ReportController::class, 'dailyIncome'])->name('reports.daily');
Route::get('/reports/weekly', [ReportController::class, 'weeklyIncome'])->name('reports.weekly');
Route::get('/reports/monthly', [ReportController::class, 'monthlyIncome'])->name('reports.monthly');
Route::get('/reports/yearly', [ReportController::class, 'yearlyIncome'])->name('reports.yearly');


Route::get('/salaries', [SalaryController::class, 'index'])->name('salaries.index');
Route::post('/salaries/pay', [SalaryController::class, 'pay'])->name('salaries.pay');
Route::get('salaries/create', [SalaryController::class, 'create'])->name('salaries.create');



Route::get('/staff-salary', [StaffSalaryController::class, 'index'])->name('staff-salary.index');
Route::post('/staff-salary/pay', [StaffSalaryController::class, 'pay'])->name('staff-salary.pay');
Route::get('staff-salary/create', [StaffSalaryController::class, 'create'])->name('staff-salary.create');



/*
Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
Route::get('/medicines/create', [MedicineController::class, 'create'])->name('medicines.create');
Route::post('/medicines', [MedicineController::class, 'store'])->name('medicines.store');*/


Route::get('/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
Route::post('/prescriptions', [PrescriptionController::class, 'store']);
/*Route::get('/prescriptions/{prescriptions}/print', [PrescriptionController::class, 'prin'])->name('prescriptions.print');*/
/*Route::post('/prescriptions/store', [PrescriptionController::class, 'store'])->name('prescriptions.store');*/

Route::get('/prescriptions/{patient}/print', [PrescriptionController::class, 'printt'])->name('prescriptions_print');


//Route::get('/prescriptions/{patientId}/{doctorId}/print', 'PrescriptionController@printPrescription')->name('prescriptions.print');

/*Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');*/


Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

Route::get('/get-doctors/{department}', [DoctorController::class, 'getDoctorsByDepartment']);


Route::get('/income', [HospitalIncomeController::class, 'index'])->name('income.index');
Route::get('/income/weekly', [HospitalIncomeController::class, 'showWeeklyIncome'])->name('income.weekly');
/*Route::get('/income/{period}', [HospitalIncomeController::class, 'showIncomeReport'])->name('income.report');*/
Route::get('/income/{period}', [HospitalIncomeController::class, 'showIncomeReport'])->name('income.report');
Route::get('/income/weekly', [HospitalIncomeController::class, 'showWeeklyIncome'])->name('income.weekly');
Route::get('/income/monthly', [HospitalIncomeController::class, 'showMonthlyIncome'])->name('income.monthly');



Route::get('/daily-income-report', [IncomeController::class, 'dailyIncomeReport'])->name('income.daily');
Route::get('/weekly-income-report', [IncomeController::class, 'weeklyIncomeReport'])->name('income.weekly');
Route::get('/monthly-income-report', [IncomeController::class, 'monthlyIncomeReport'])->name('income.monthly');
Route::get('/yearly-income-report', [IncomeController::class, 'yearlyIncomeReport'])->name('income.yearly');
Route::get('/three-monthly-income-report', [IncomeController::class, 'threeMonthlyIncomeReport'])->name('reports.three_monthly_income');




//Route::get('/weekly-income-report', [HospitalIncomeController::class, 'weeklyIncomeReport'])->name('income.weekly');





Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');

Route::post('appointments/{id}/visited', [AppointmentController::class, 'markAsVisited'])->name('appointments.markAsVisited');


Route::resource('staff', StaffController::class);

Route::get('staff/{id}/card', [StaffController::class, 'card']);
Route::get('staff/{id}/card', [StaffController::class,'printCard'])->name('staff.card');
Route::post('staff/{id}/pay-salary', [StaffController::class, 'paySalary'])->name('staff.paySalary');
Route::post('/staff/{staff}/pay-salary', [StaffSalaryController::class, 'paySalary'])->name('staff.paySalary');


Route::get('/medicine_stock', [MedicineStockController::class, 'index'])->name('medicine_stock.index');
Route::get('/medicine_stock/create', [MedicineStockController::class, 'create'])->name('medicine_stock.create');
Route::post('/medicine_stock', [MedicineStockController::class, 'store'])->name('medicine_stock.store');


/*Route::resource('medicine_stock', MedicineStockController::class);
Route::get('medicine_stock',[MedicineStockController::class,'index']);
Route::get('/home', [HomeController::class, 'index'])->name('home');*/

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::resource('expenses', ExpenseController::class);



use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;


Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.index');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/signout', [AuthController::class, 'signOut'])->name('signout');
});



Route::get('/signin', [AuthController::class, 'showSigninForm'])->name('signin.form');
Route::post('/signin', [AuthController::class, 'signin'])->name('signin');

Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');





Route::get('/signin', [AuthController::class, 'showSignInForm'])->name('signin');
Route::post('/signin', [AuthController::class, 'signIn'])->name('signin.submit');


Route::get('/',[ExampleController::class,'index']);
