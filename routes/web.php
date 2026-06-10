<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminDashboard;
use App\Http\Controllers\Admin\AdminInvestmentController;
use App\Http\Controllers\Admin\AdminLegacyImport;
use App\Http\Controllers\Admin\AdminNoticeController;
use App\Http\Controllers\Admin\AdminSalarySettlementController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWithdrawal;
use App\Http\Controllers\Admin\LeaderReportController;
use App\Http\Controllers\Admin\NetworkPayoutController;
use App\Http\Controllers\Admin\PayoutReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownlineMemberController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\LevelIncomeController;
use App\Http\Controllers\MemberViewController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReferralOverviewController;
use App\Http\Controllers\SalaryOverviewController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SingleInvesetmentOverviewController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckIfActive;


Route::get('register', [AuthController::class, 'display_register_page'])->name('display_register_page');
Route::post('register/store', [AuthController::class, 'store_user'])->name('store_user');
Route::get('', [AuthController::class, 'display_login_page'])->name('display_login_page');
Route::post('login/process', [AuthController::class, 'login_process'])->name('login_process');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('forgotPassword', [PasswordResetController::class, 'PasswordResetForm'])->name('PasswordResetForm');
Route::post('forgotPassword/sendemail', [PasswordResetController::class, 'sendResetLinkEmail'])->name('PasswordResetMail');
Route::get('reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('reset/', [PasswordResetController::class, 'reset'])->name('reset');

Route::middleware(['auth', CheckIfActive::class])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'ManageDashboard'])->name('dashboard');

    Route::get('BookingManage', [BookingController::class, 'BookingManage'])->name('BookingManage');
    Route::post('StoreBooking', [BookingController::class, 'StoreBooking'])->name('StoreBooking');
    Route::post('UpgradeBookingToInvestment', [BookingController::class, 'UpgradeBookingToInvestment'])->name('UpgradeBookingToInvestment');
    // Route::get('UpdateBooking/{id}', [BookingController::class, 'UpdateBooking'])->name('UpdateBooking');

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
    Route::get('SalaryContracts', [SalaryOverviewController::class, 'SalaryContracts'])->name('SalaryContracts');

    Route::get('SettingsManage', [SettingsController::class, 'SettingsManage'])->name('SettingsManage');
    Route::put('ManageProfile', [SettingsController::class, 'ManageProfile'])->name('ManageProfile');
    Route::put('ManagePassword', [SettingsController::class, 'ManagePassword'])->name('ManagePassword');
    Route::put('ManageAccount', [SettingsController::class, 'ManageAccount'])->name('ManageAccount');

    Route::get('ManageWithdrawal', [WithdrawalController::class, 'ManageWithdrawal'])->name('ManageWithdrawal');
    Route::get('ManageSalarySettlements', [WithdrawalController::class, 'salarySettlementsHistory'])->name('ManageSalarySettlements');

    // Route::get('updateInvestmentStatus/{id}', [InvestmentController::class, 'updateInvestmentStatus'])->name('updateInvestmentStatus');
});

// Admin Routes
Route::prefix('admin')->name('Admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'display_admin_login_page'])->name('Login');
    Route::post('/login', [AdminAuthController::class, 'admin_login_process'])->name('LoginProcess');
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/AdminDashboard', [AdminDashboard::class, 'AdminDashboard'])->name('AdminDashboard');

        Route::get('/AdminDisplayAllBookings', [AdminBookingController::class, 'AdminDisplayAllBookings'])->name('AdminDisplayAllBookings');
        Route::get('/AdminDisplayPendingBookings', [AdminBookingController::class, 'AdminDisplayPendingBookings'])->name('AdminDisplayPendingBookings');
        Route::post('/PendingBookingApprove/{booking}', [AdminBookingController::class, 'PendingBookingApprove'])->name('PendingBookingApprove');
        Route::post('/PendingBookingReject/{booking}', [AdminBookingController::class, 'PendingBookingReject'])->name('PendingBookingReject');
        Route::get('/AdminCreateNewBooking', [AdminBookingController::class, 'AdminCreateNewBooking'])->name('AdminCreateNewBooking');
        Route::post('/AdminNewBookingStore', [AdminBookingController::class, 'AdminNewBookingStore'])->name('AdminNewBookingStore');
        Route::get('/AdminBookingUpgrade', [AdminBookingController::class, 'AdminBookingUpgrade'])->name('AdminBookingUpgrade');
        Route::post('/AdminBookingUpgradeProcess', [AdminBookingController::class, 'AdminBookingUpgradeProcess'])->name('AdminBookingUpgradeProcess');

        Route::get('/AdminAllInvestments', [AdminInvestmentController::class, 'AdminAllInvestments'])->name('AdminAllInvestments');
        Route::get('/{investment}/AdminSpecificInvestment', [AdminInvestmentController::class, 'AdminSpecificInvestment'])->name('AdminSpecificInvestment');
        Route::post('/{investment}/AdminSpecificInvestmentStatusUpdate', [AdminInvestmentController::class, 'AdminSpecificInvestmentStatusUpdate'])->name('AdminSpecificInvestmentStatusUpdate');
        Route::get('/AdminPendingInvestments', [AdminInvestmentController::class, 'AdminPendingInvestments'])->name('AdminPendingInvestments');
        Route::post('/{investment}/AdminPendingInvestmentApprove', [AdminInvestmentController::class, 'AdminPendingInvestmentApprove'])->name('AdminPendingInvestmentApprove');
        Route::post('/{investment}/AdminPendingInvestmentReject', [AdminInvestmentController::class, 'AdminPendingInvestmentReject'])->name('AdminPendingInvestmentReject');
        Route::get('/AdminNewInvestment', [AdminInvestmentController::class, 'AdminNewInvestment'])->name('AdminNewInvestment');
        Route::post('/AdminNewInvestmentStore', [AdminInvestmentController::class, 'AdminNewInvestmentStore'])->name('AdminNewInvestmentStore');
        Route::post('/{investment_id}/AdminRemark', [AdminInvestmentController::class, 'storeRemark'])->name('AdminRemark');

        Route::get('AdminWithdrawProcess', [AdminWithdrawal::class, 'AdminWithdrawProcess'])->name('AdminWithdrawProcess');
        Route::post('AdminGenerateWithdraw', [AdminWithdrawal::class, 'massGenerate'])->name('AdminGenerateWithdraw');    
        Route::post('AdminBulkApprove', [AdminWithdrawal::class, 'AdminBulkApprove'])->name('AdminBulkApprove');    
        Route::post('AdminBulkReject', [AdminWithdrawal::class, 'AdminBulkReject'])->name('AdminBulkReject'); 
        Route::get('AdminWithdrawalHistory', [AdminWithdrawal::class, 'AdminWithdrawalHistory'])->name('AdminWithdrawalHistory'); 
        Route::get('AdminGenerateWithdrawalPDF', [AdminWithdrawal::class, 'exportCsv'])->name('AdminGenerateWithdrawalPDF');    

        Route::get('AdminLagacyInvestment', [AdminLegacyImport::class, 'AdminLagacyInvestment'])->name('AdminLagacyInvestment');
        Route::post('AdminLagacyInvestmentStore', [AdminLegacyImport::class, 'AdminLagacyInvestmentStore'])->name('AdminLagacyInvestmentStore');

        Route::get('AdminSalarySettlement', [AdminSalarySettlementController::class, 'AdminSalarySettlement'])->name('AdminSalarySettlement');
        Route::post('AdminSalarySettlement/sweep', [AdminSalarySettlementController::class, 'sweepWallets'])->name('AdminSalarySettlementSweep');
        Route::post('AdminSalarySettlement/bulk', [AdminSalarySettlementController::class, 'bulkAction'])->name('AdminSalarySettlementBulk');
        Route::get('/AdminSalarySettlement/history', [AdminSalarySettlementController::class, 'AdminSalarySettlementHistory'])->name('AdminSalarySettlementHistory');

        Route::get('AdminGetAllUSers', [AdminUserController::class, 'AdminGetAllUSers'])->name('AdminGetAllUSers');
        Route::get('/{id}/AdminSingleUserOverview', [AdminUserController::class, 'AdminSingleUserOverview'])->name('AdminSingleUserOverview');
        Route::post('{id}/AdminToggleUserBlockStatus/', [AdminUserController::class, 'AdminToggleUserBlockStatus'])->name('AdminToggleUserBlockStatus');
        Route::post('{id}/AdminUpdateUserPassword/', [AdminUserController::class, 'AdminUpdateUserPassword'])->name('AdminUpdateUserPassword');
        Route::get('{id}/AdminShowNetworkTree', [AdminUserController::class, 'AdminShowNetworkTree'])->name('AdminShowNetworkTree');

        Route::get('users/{id}/network-tree', [AdminUserController::class, 'showNetworkTreeView'])->name('NetworkTree');
        Route::get('users/{id}/tree-data', [AdminUserController::class, 'getTreeRootData'])->name('TreeData');
        Route::get('users/{id}/tree-children', [AdminUserController::class, 'getTreeChildrenData']);

        Route::get('AdminAllNotices', [AdminNoticeController::class, "AdminAllNotices"])->name("AdminAllNotices");
        Route::get('AdminNewNoticeCreateForm', [AdminNoticeController::class, "AdminNewNoticeCreateForm"])->name("AdminNewNoticeCreateForm");
        Route::post('AdminNoticeStore', [AdminNoticeController::class, "AdminNoticeStore"])->name("AdminNoticeStore");
        Route::post('EditorImageUpload', [AdminNoticeController::class, "EditorImageUpload"])->name("EditorImageUpload");
        Route::get('{notice}/AdminNoticeEditForm', [AdminNoticeController::class, "AdminNoticeEditForm"])->name("AdminNoticeEditForm");
        Route::put('AdminNoticeUpdate/{notice}', [AdminNoticeController::class, "AdminNoticeUpdate"])->name("AdminNoticeUpdate");
        Route::delete('AdminNoticeDelete/{notice}', [AdminNoticeController::class, "AdminNoticeDelete"])->name("AdminNoticeDelete");

        Route::get('AdminLeaderIndex', [LeaderReportController::class, 'index'])->name('AdminLeaderIndex');
        Route::get('AdminLeaderShow/{id}', [LeaderReportController::class, 'show'])->name('AdminLeaderShow');

        Route::get('AdminPayout', [PayoutReportController::class, 'index'])->name('AdminPayout');
        Route::get('AdminPayoutExport', [PayoutReportController::class, 'exportCsv'])->name('AdminPayoutReportExport');

        Route::get('AdminNetworkPayout', [NetworkPayoutController::class, 'index'])->name('AdminNetworkPayout');
        Route::get('AdminNetworkPayout/export', [NetworkPayoutController::class, 'exportCsv'])->name('NetworkPayoutExport');
    });
});
