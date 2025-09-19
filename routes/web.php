<?php

use App\Http\Controllers\CountUpdate;
use App\Http\Controllers\DateEnterController;
use App\Http\Controllers\GenerateReports;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SummaryReports;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Table1Controller;
use App\Models\Report;
use App\Http\Controllers\CountingItems;
use App\Http\Controllers\ReportsGenerate;
use App\Http\Controllers\DeleteDetails;
use App\Http\Controllers\UpdateDetails;
use App\Http\Controllers\AnnualTargetController;
use App\Http\Controllers\IslandReports;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\RevenueDetailsController;



// Home route
// Route::get('/', function () {
//     return view('welcome');
// });


//Dashboard route
Route::get('/subPodashboard', [ReportController::class, 'subPoDashboard'])->name('subPodashboard');
Route::get('/controlPoDashboard', [ReportController::class, 'controlPoDashboard'])->name('controlPoDashboard');

Route::get('/dsdashboard', [ReportController::class, 'dsDashboard'])->name('dsdashboard');
Route::get('/dpmgDashboard', [ReportController::class, 'dpmgDashboard'])->name('dpmgDashboard');
Route::get('/islandWideDashboard', [ReportController::class, 'islandWideDashboard'])->name('islandWideDashboard');


// Table routes
//Route::get('/table1', [Table1Controller::class, 'show']); // Show form
Route::get('/table2', [Table1Controller::class, 'create2']); // Create postal items and months form
Route::get('/form/{id}', [Table1Controller::class, 'index'])->name('table1.index');
Route::post('/store-postal-data', [Table1Controller::class, 'saveDetails']);




Route::get('/daily-schedule', [DateEnterController::class, 'index'])->name('dateEnter');
Route::post('/daily-schedule-store', [DateEnterController::class, 'store'])->name('daily_schedule.store');
Route::put('/daily-schedule/update/{id}', [DateEnterController::class, 'update'])->name('daily_schedule.update');
Route::delete('/daily-schedule/delete/{id}', [DateEnterController::class, 'destroy'])->name('daily_schedule.destroy');

Route::get('/subpo-report/{id}/{userPrevilege}', [ReportController::class, 'subPOReport'])->name('subpo.report');
Route::get('/subpo_report/summary/{id}', [ReportController::class, 'subpoReportSummary'])->name('subpo.summary');
// Route::get('/subpo-details', [ReportController::class, 'subPOReport'])->name('subpo.details');

Route::get('/subporeport/monthly/{id}/{userPrevilege}', [ReportController::class, 'subPOReportMonthly'])->name('subpo.monthly');
Route::get('/subpo-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//monthly count
Route::get('/subpo-report/summary/monthly/{id}', [ReportController::class, 'subpoMonthlyReportSummary'])->name('subpo.summarymonthlyqty');


//control office report monthly
Route::get('/co/report/Monthly/{id}/{userPrevilege}', [ReportController::class, 'coReportMonthly'])->name('co.reportMonthly');
Route::get('/co/summary/Monthly/{id}', [ReportController::class, 'cosummaryMonthly'])->name('cosummary.monthly'); 

//control office report daily
Route::get('/co/report/{id}/{userPrevilege}', [ReportController::class, 'coReport'])->name('co.report');
Route::get('/co/summary/{id}', [ReportController::class, 'cosummary'])->name('cosummary.page');
//Route::get('/co-details', [ReportController::class, 'coReport'])->name('co.details');
Route::get('/co-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');





Route::get('/ds/report/{id}/{previlege}', [ReportController::class, 'dsReport'])->name('ds.report');
Route::get('/ds/summary/{id}', [ReportController::class, 'dsReportSummary'])->name('dssummary.page');
Route::get('/ds-details', [ReportController::class, 'dsReport'])->name('ds.details');
Route::get('/ds-report/details/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//AJAX route to get SPOs by Control Office ID
Route::get('/get-spo/{controlOfficeId}', [ReportController::class, 'getSPOsByControlOffice'])->name('get.spo');


//PDF DS Daily
Route::get('/ds-report/generate', [GenerateReports::class, 'generateDsDailyPDF'])->name('ds.report.generate');
Route::get('/ds-report/summary', [ReportController::class, 'dsReportSummary'])->name('ds.report.summary');


Route::get('/dsReportMonthly/{id}', [ReportController::class, 'dsMonthlyReport'])->name('ds.Monthlyreport');
Route::get('/dsSummaryReportMonthly/{id}', [ReportController::class, 'dsMonthlySummaryReport'])->name('ds.Monthlysummarypage');
// Route::get('/ds-details-Monthly', [ReportController::class, 'dsMonthlyReport'])->name('ds.Monthlyreportdetails');
Route::get('/ds-report/details/monthly/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DS Monthly
Route::get('/ds-generate-pdf', [GenerateReports::class, 'generateDSMonthlyPDF'])->name('ds.generatePDF');
Route::get('/dsMonthlySummaryReport/pdf', [GenerateReports::class, 'generateDSMonthlySummaryPDF'])->name('dsMonthlySummary.pdf');



Route::get('/dpmg-report-daily/{id}/{userPrevilege}', [ReportController::class, 'dpmgDailyReport'])->name('dpmg.Dailyreport');
Route::get('/dpmg-report-daily-summary/{id}', [ReportController::class, 'dpmgDailySummaryReport'])->name('dpmg.DailySummaryreport');
Route::get('/dpmg-details-daily', [ReportController::class, 'dpmgDailyReport'])->name('dpmg.Dailyreportdetails');
Route::get('/dpmg-report/details/daily/{id}', [ReportController::class, 'showEntryDetails'])->name('entry.details');

//PDF DPMG Daily
Route::get('/dpmg/generatePdf', [GenerateReports::class, 'generateDpmgDailyReport'])->name('dpmg.downloadReport');
Route::get('/dpmg/generateSummary/pdf', [GenerateReports::class, 'generateDpmgDailySummaryReport'])->name('dpmg.dailysummarypdf');


Route::get('/dpmg-report-Monthly/{id}', [ReportController::class, 'dpmgMonthlyReport'])->name('dpmg.Monthlyreport');
Route::get('/dpmg-report-Monthly-Summary/{id}', [ReportController::class, 'dpmgMonthlySummaryReport'])->name('dpmg.MonthlyreportSummary');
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




// SummaryCountReports Monthly
Route::get('/subPoSummaryReport/{id}', [SummaryReports::class, 'subPoSummaryReport'])->name('subPoSummaryReport');
Route::get('/subPoSummaryReportMonthly/{id}', [SummaryReports::class, 'subPoSummaryReportMonthly'])->name('subPoSummaryReportMonthly');

Route::get('/controllPoSummaryReport/{id}', [SummaryReports::class, 'controllPoSummaryReport'])->name('controllPoSummaryReport');
Route::get('/controllPoSummaryReportMonthly/{id}', [SummaryReports::class, 'controllPoSummaryReportMonthly'])->name('controllPoSummaryReportMonthly');

Route::get('/dsPoSummaryReport/{id}', [SummaryReports::class, 'dsPoSummaryReport'])->name('dsPoSummaryReport');
Route::get('/dsPoSummaryReportMonthly/{id}', [SummaryReports::class, 'dsPoSummaryReportMonthly'])->name('dsPoSummaryReportMonthly');

Route::get('/dpmgPoSummaryReport/{id}', [SummaryReports::class, 'dpmgPoSummaryReport'])->name('dpmgPoSummaryReport');
Route::get('/dpmgPoSummaryMonthlyReport/{id}', [SummaryReports::class, 'dpmgPoSummaryReportMonthly'])->name('dpmgPoSummaryMonthlyReport');


// AJAX routes to get locations based on division or control office
Route::get('/get-control-offices/{ds_id}', function ($ds_id) {
    return \App\Models\Locations::where('divsup_id', $ds_id)
        ->whereNull('control_postoffice_id')
        ->select('location_id', 'name')
        ->get();
});

Route::get('/get-sub-post-offices/{control_id}', function ($control_id) {
    return \App\Models\Locations::where('control_postoffice_id', $control_id)
        ->select('location_id', 'name')
        ->get();
});

//Annual Reports
Route::get('/annual_report_daily', [IslandReports::class, 'generateAnnualOnedayReport'])->name('report.island.annual');
Route::get('/annual_report_monthly', [IslandReports::class, 'generateAnnualMonthlyReport'])->name('report.island.annual.monthly');
Route::get('/annual_report_dswise', [IslandReports::class, 'generateAnnualOnedayDswiseReport'])->name('report.island.annual.dswise');




//Monthly Revenue Side routes-------------------------------------------------------------------

//Dashboard route
Route::get('/subPo/dashboard', [ReportsGenerate::class, 'RevenueSubPodashboard'])->name('subPo.dashboard');
Route::get('/controlPo/dashboard', [ReportsGenerate::class, 'controlPodashboard'])->name('controlPo.dashboard');
Route::get('/dsPo/dashboard', [ReportsGenerate::class, 'dsPodashboard'])->name('dsPo.dashboard');
Route::get('/dpmg/dashboard', [ReportsGenerate::class, 'dpmgPodashboard'])->name('dpmgPo.dashboard');
Route::get('/island/dashboard', [ReportsGenerate::class, 'islandDashboard'])->name('island.dashboard');




Route::get('/services/{id}', [CountingItems::class, 'showServices'])->name('services.show');
Route::post('/revenue/store', [CountingItems::class, 'store'])->name('revenue.store');
Route::post('/revenue/store', [CountingItems::class, 'storeDetails'])->name('revenue.store');

Route::get('/subporevenue/{id}', [ReportsGenerate::class, 'subPoReport'])->name('subpo.entries');
Route::get('/subporevenueSummary/{id}', [ReportsGenerate::class, 'subPoReportSummary'])->name('subpoSummary.entries');


Route::get('/subpoRecord', [ReportsGenerate::class, 'coOfficeRecordReport'])->name('poRecord.entry');

Route::get('/po/entry/{id}', [ReportsGenerate::class, 'viewEntry'])->name('po.entry');
Route::delete('/revenue-delete/{id}', [DeleteDetails::class, 'delete'])->name('revenue.delete');
Route::post('/revenue/update/{id}', [UpdateDetails::class, 'updateSubPoDetails'])->name('revenue.update');

Route::get('/controlporevenue/{id}', [ReportsGenerate::class, 'coOfficeReport'])->name('coOffice.entries');
Route::get('/controlporevenueSummary/{id}', [ReportsGenerate::class, 'controlPoReportSummary'])->name('controlPo.reportSummary');

Route::get('/dsOfficerevenue', [ReportsGenerate::class, 'dsOfficeReport'])->name('dsOffice.entries');
Route::get('/dsOfficerevenueSummary', [ReportsGenerate::class, 'dsOfficeReportMonthly'])->name('dsOfficeSummary.entries');
Route::get('/reportDswiseMonthly', [ReportsGenerate::class, 'ReportDswiseMonthly'])->name('ReportDswiseMonthly.Report');
Route::get('/reportDswiseAnnualy', [ReportsGenerate::class, 'ReportDswiseAnnually'])->name('ReportDswiseAnnualy.Report');



Route::get('/dsOfficeNewReport', [ReportsGenerate::class, 'dsOfficeNewReport'])->name('dsOfficeNew.Report');
Route::get('/dsOfficeNewReportAnnual', [ReportsGenerate::class, 'dsOfficeNewReportAnnual'])->name('dsOfficeNew.ReportAnnual');
Route::get('/dsOfficeDetailedrevenue', [ReportsGenerate::class, 'dsOfficeRecordReport'])->name('divDetailed.entry');


Route::get('/dpmgOfficerevenue', [ReportsGenerate::class, 'dpmgOfficeReport'])->name('dpmgOffice.entries');
Route::get('/divPoEntry', [ReportsGenerate::class, 'divPoReport'])->name('divpo.entry');
Route::get('/dpmgRecord', [ReportsGenerate::class, 'dpmgRecordReport'])->name('dpmgLocation.entries');
Route::get('/dpmgDswiseMonthly', [ReportsGenerate::class, 'dpmgReportDswiseMonthly'])->name('dpmgDswiseMonthly.Report');
Route::get('/dpmgDswiseAnnualy', [ReportsGenerate::class, 'dpmgReportDswiseAnnually'])->name('dpmgDswiseAnnualy.Report');


Route::get('/island-wide-report', [ReportsGenerate::class, 'islandWideReport'])->name('island.report');

Route::get('/islandReportDswiseMonthly', [ReportsGenerate::class, 'islandReportDswiseMonthly'])->name('islandReportDswiseMonthly.Report');
Route::get('/islandReportDswiseAnnual', [ReportsGenerate::class, 'islandReportDswiseAnnual'])->name('islandReportDswiseAnnual.Report');
Route::get('/postoffice-data-report', [ReportsGenerate::class, 'showReport'])->name('postoffice.data.report');
Route::get('/dsOfficeAnnualReport', [ReportsGenerate::class, 'dsOfficeAnnualReport'])->name('dsOfficeAnnualReport.entry');
Route::get('/quarterreport', [ReportsGenerate::class, 'QuarterRevenueReport'])->name('revenue.report');

Route::get('/ds/annual-targets', [AnnualTargetController::class, 'index'])->name('annual-targets.index');
Route::post('/ds/annual-targets', [AnnualTargetController::class, 'store'])->name('annual-targets.store');

