<?php

use App\Http\Controllers\CountUpdate;
use App\Http\Controllers\DateEnterController;
use App\Http\Controllers\GenerateReports;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Table1Controller;
use App\Models\Report;

// Home route
// Route::get('/', function () {
//     return view('welcome');
// });

// Table routes
//Route::get('/table1', [Table1Controller::class, 'show']); // Show form
Route::get('/table2', [Table1Controller::class, 'create2']); // Create postal items and months form
Route::get('/', [Table1Controller::class, 'index']);
Route::post('/store-postal-data', [Table1Controller::class, 'saveDetails']); // Show form

Route::get('/daily-schedule', [DateEnterController::class, 'index'])->name('dateEnter');
Route::post('/daily-schedule-store', [DateEnterController::class, 'store'])->name('daily_schedule.store');
Route::put('/daily-schedule/update/{id}', [DateEnterController::class, 'update'])->name('daily_schedule.update');
Route::delete('/daily-schedule/delete/{id}', [DateEnterController::class, 'destroy'])->name('daily_schedule.destroy');

Route::get('/subpo-report', [ReportController::class, 'subPOReport'])->name('subpo.report');
Route::get('/subpo-details', [ReportController::class, 'subPOReport'])->name('subpo.details');
Route::get('/subpo-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entrysubpo.details');

Route::get('/co/report', [ReportController::class, 'coReport'])->name('co.report');
Route::get('/co/summary', [ReportController::class, 'cosummary'])->name('cosummary.page');
//Route::get('/co-details', [ReportController::class, 'coReport'])->name('co.details');
Route::get('/co-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

Route::get('/ds/report', [ReportController::class, 'dsReport'])->name('ds.report');
Route::get('/ds/summary', [ReportController::class, 'dsReportSummary'])->name('dssummary.page');
Route::get('/ds-details', [ReportController::class, 'dsReport'])->name('ds.details');
Route::get('/ds-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DS Daily
Route::get('/ds-report/generate', [GenerateReports::class, 'generateDsDailyPDF'])->name('ds.report.generate');
Route::get('/ds-report/summary', [ReportController::class, 'dsReportSummary'])->name('ds.report.summary');


Route::get('/ds-report-Monthly', [ReportController::class, 'dsMonthlyReport'])->name('ds.Monthlyreport');
Route::get('/dsSummary-report-Monthly', [ReportController::class, 'dsMonthlySummaryReport'])->name('ds.Monthlysummarypage');
Route::get('/ds-details-Monthly', [ReportController::class, 'dsMonthlyReport'])->name('ds.Monthlyreportdetails');
Route::get('/ds-report/details/monthly/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DS Monthly
Route::get('/ds-generate-pdf', [GenerateReports::class, 'generateDSMonthlyPDF'])->name('ds.generatePDF');
Route::get('/dsMonthlySummaryReport/pdf', [GenerateReports::class, 'generateDSMonthlySummaryPDF'])->name('dsMonthlySummary.pdf');



Route::get('/dpmg-report-daily', [ReportController::class, 'dpmgDailyReport'])->name('dpmg.Dailyreport');
Route::get('/dpmg-report-daily-summary', [ReportController::class, 'dpmgDailySummaryReport'])->name('dpmg.DailySummaryreport');
Route::get('/dpmg-details-daily', [ReportController::class, 'dpmgDailyReport'])->name('dpmg.Dailyreportdetails');
Route::get('/dpmg-report/details/daily/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DPMG Daily
Route::get('/dpmg/generatePdf', [GenerateReports::class, 'generateDpmgDailyReport'])->name('dpmg.downloadReport');
Route::get('/dpmg/generateSummary/pdf', [GenerateReports::class, 'generateDpmgDailySummaryReport'])->name('dpmg.dailysummarypdf');


Route::get('/dpmg-report-Monthly', [ReportController::class, 'dpmgMonthlyReport'])->name('dpmg.Monthlyreport');
Route::get('/dpmg-report-Monthly-Summary', [ReportController::class, 'dpmgMonthlySummaryReport'])->name('dpmg.MonthlyreportSummary');
Route::get('/dpmg-details-Monthly', [ReportController::class, 'dpmgMonthlyReport'])->name('dpmg.Monthlyreportdetails');
Route::get('/dpmg-report/details/monthly/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DPMG Monthly
Route::get('/dpmg-monthly-report/pdf', [GenerateReports::class, 'generateDpmgMonthlyReportPDF'])->name('dpmg.monthlyReportPDF');
Route::get('/dpmg/monthly-report-pdf', [GenerateReports::class, 'dpmgMonthlySummaryReportPDF'])->name('dpmg.monthlyReportPDF');


Route::get('/island-report', [ReportController::class, 'islandWideReport'])->name('islandWideReport');
Route::get('/island-counts-item-daily', [ReportController::class, 'islandWideDailyItems'])->name('islandDailyItems.report');
Route::get('/island-counts-item-monthly', [ReportController::class, 'islandWideMonthlyItems'])->name('islandMonthlyItems.report');
//Route::get('/dpmg-report/details/monthly/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

Route::get('/islandWideReport/pdf', [GenerateReports::class, 'generateIslandWideReportPDF'])->name('islandWideReport.pdf');
Route::get('/islandWideReportDailyItems/pdf', [GenerateReports::class, 'generateIslandWideDailyItemsPDF'])->name('islandWideReport.pdf');




//Route::get('/entries/{id}/edit', [CountUpdate::class, 'edit'])->name('entry.edit');
Route::post('/entry/update/{data_Entry_id}', [CountUpdate::class, 'update'])->name('entry.update');
Route::get('/update/{data_entry_id}', [CountUpdate::class, 'edit'])->name('entry.edit');
//Route::delete('/entries/{id}', [CountUpdate::class, 'destroy'])->name('entry.destroy');
Route::post('/delete-entry/{data_Entry_id}', [CountUpdate::class, 'softDelete'])->name('entry.delete');

