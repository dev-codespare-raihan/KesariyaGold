<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownlineMemberController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\LevelIncomeController;
use App\Http\Controllers\MemberViewController;
use App\Http\Controllers\ReferralOverviewController;
use App\Http\Controllers\SalaryOverviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SingleInvesetmentOverviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckIfActive;


Route::get('register', [AuthController::class, 'display_register_page'])->name('display_register_page');
Route::post('register/store', [AuthController::class, 'store_user'])->name('store_user');
Route::get('login', [AuthController::class, 'display_login_page'])->name('display_login_page');
Route::post('login/process', [AuthController::class, 'login_process'])->name('login_process');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', CheckIfActive::class])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'ManageDashboard'])->name('dashboard');

    Route::get('BookingManage', [BookingController::class, 'BookingManage'])->name('BookingManage');
    Route::post('StoreBooking', [BookingController::class, 'StoreBooking'])->name('StoreBooking');
    Route::post('UpgradeBookingToInvestment', [BookingController::class, 'UpgradeBookingToInvestment'])->name('UpgradeBookingToInvestment');
    Route::get('UpdateBooking/{id}', [BookingController::class, 'UpdateBooking'])->name('UpdateBooking');

    Route::get('CreateInvestment', [InvestmentController::class, 'CreateInvestment'])->name('CreateInvestment');
    Route::post('StoreInvestment', [InvestmentController::class, 'StoreInvestment'])->name('StoreInvestment');
    Route::get('InvestmentOverview', [InvestmentController::class, 'InvestmentOverview'])->name('InvestmentOverview');
    Route::post('SingleInvesetmentOverview', [SingleInvesetmentOverviewController::class, 'SingleInvesetmentOverview'])->name('SingleInvesetmentOverview');

    Route::get('MemberView', [MemberViewController::class, 'treeView'])->name("MemberView");
    Route::get('MemberViewData', [MemberViewController::class, 'getTree'])->name("MemberViewData");
    Route::get('MemberViewChildren/{userId}', [MemberViewController::class, 'getChildren'])->name("MemberViewDataChildren");
    Route::get('DownlineMember', [DownlineMemberController::class, 'DownlineMember'])->name('DownlineMember');
    Route::get('LevelIncome', [LevelIncomeController::class, 'LevelIncome'])->name('LevelIncome');


    Route::get('ReferralOverview', [ReferralOverviewController::class, 'ReferralOverview'])->name('ReferralOverview');
    Route::get('SalaryOverview', [SalaryOverviewController::class, 'SalaryOverview'])->name('SalaryOverview');

    Route::get('SettingsManage', [SettingsController::class, 'SettingsManage'])->name('SettingsManage');
    Route::put('ManageProfile', [SettingsController::class, 'ManageProfile'])->name('ManageProfile');
    Route::put('ManagePassword', [SettingsController::class, 'ManagePassword'])->name('ManagePassword');
    Route::put('ManageAccount', [SettingsController::class, 'ManageAccount'])->name('ManageAccount');

    Route::get('updateInvestmentStatus/{id}', [InvestmentController::class, 'updateInvestmentStatus'])->name('updateInvestmentStatus');
});