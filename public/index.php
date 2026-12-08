<?php
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/core/Database.php';
require BASE_PATH . '/core/Session.php';
require BASE_PATH . '/core/Model.php';
require BASE_PATH . '/core/View.php';
require BASE_PATH . '/core/Controller.php';
require BASE_PATH . '/core/Router.php';
require BASE_PATH . '/app/helpers/DateHelper.php';
require BASE_PATH . '/app/helpers/ZScoreHelper.php';
require BASE_PATH . '/app/helpers/ActivityLog.php';
require BASE_PATH . '/app/helpers/Mailer.php';
require BASE_PATH . '/app/helpers/BackupScheduler.php';
require BASE_PATH . '/app/helpers/ReportCache.php';

function hasPerm(string $m): bool {
    static $isAdm, $isMid, $isBns, $perms;
    if ($isAdm === null) {
        $role  = strtolower(\Core\Session::get('user_role', ''));
        $isAdm = $role === 'admin' || $role === 'nutritionist';
        $isMid = $role === 'midwife';
        $isBns = $role === 'bns';
        $perms = (array)(\Core\Session::get('user_permissions') ?? []);
    }
    if ($isAdm) return true;
    if ($isMid) return in_array($m, ['beneficiaries', 'validation', 'assessments', 'reports']) || in_array($m, $perms);
    if ($isBns) return in_array($m, ['beneficiaries', 'assessments', 'reports', 'programs'])   || in_array($m, $perms);
    return in_array($m, $perms);
}

// Autoload app classes
spl_autoload_register(function (string $class) {
    $map = [
        'App\\Controllers\\' => BASE_PATH . '/app/controllers/',
        'App\\Models\\'      => BASE_PATH . '/app/models/',
        'App\\Helpers\\'     => BASE_PATH . '/app/helpers/',
    ];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . substr($class, strlen($prefix)) . '.php';
            if (file_exists($file)) require $file;
        }
    }
});

// Vendor autoload (for phpspreadsheet, dompdf)
$vendorAutoload = BASE_PATH . '/vendor/autoload.php';
if (file_exists($vendorAutoload)) {
    require $vendorAutoload;
}

Core\Session::start();

$router = new Core\Router();

// Auth
$router->get('/login',  'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/otp-verify',          'AuthController@showOtpVerify');
$router->post('/otp-verify',         'AuthController@verifyOtp');
$router->post('/otp-verify/resend',  'AuthController@resendOtp');

// Dashboard
$router->get('/',          'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');

// Barangay Directory
$router->get('/barangays',                  'BarangayController@index');
$router->post('/barangays',                 'BarangayController@store');
$router->post('/barangays/{id}/delete',     'BarangayController@destroy');
$router->post('/barangays/{id}/update',     'BarangayController@update');

// Beneficiaries
$router->get('/beneficiaries',             'BeneficiaryController@index');
$router->get('/beneficiaries/create',      'BeneficiaryController@create');
$router->post('/beneficiaries/create',     'BeneficiaryController@create');
$router->get('/beneficiaries/followup',          'BeneficiaryController@followup');
$router->get('/beneficiaries/check-duplicate',   'BeneficiaryController@checkDuplicate');
$router->get('/beneficiaries/trash',             'BeneficiaryController@trash');
$router->get('/beneficiaries/validation',        'BeneficiaryController@validation');
$router->post('/beneficiaries/{id}/restore',     'BeneficiaryController@restore');
$router->post('/beneficiaries/{id}/validate',    'BeneficiaryController@validate');
$router->post('/beneficiaries/{id}/reject',      'BeneficiaryController@reject');
$router->get('/beneficiaries/{id}',              'BeneficiaryController@show');
$router->get('/beneficiaries/{id}/edit',         'BeneficiaryController@edit');
$router->post('/beneficiaries/{id}/edit',        'BeneficiaryController@edit');
$router->post('/beneficiaries/{id}/delete',      'BeneficiaryController@delete');
$router->post('/beneficiaries/{id}/submit',      'BeneficiaryController@submitToAdmin');

// Assessments
$router->get('/assessments/create',    'AssessmentController@create');
$router->post('/assessments/create',   'AssessmentController@create');
$router->post('/assessments/{id}/delete',   'AssessmentController@delete');
$router->post('/assessments/{id}/validate', 'BeneficiaryController@validateAssessment');
$router->post('/assessments/{id}/reject',   'BeneficiaryController@rejectAssessment');

// Programs
$router->get('/programs',             'ProgramController@index');
$router->get('/programs/opt',             'ProgramController@opt');
$router->get('/programs/dsp',             'ProgramController@dsp');
$router->get('/programs/dsp/masterlist',  'ProgramController@dspMasterlist');
$router->post('/programs/dsp/enroll',     'ProgramController@dspEnroll');
$router->post('/programs/dsp/enroll-all', 'ProgramController@dspEnrollAll');
$router->post('/programs/dsp/discharge',   'ProgramController@dspDischarge');
$router->post('/programs/dsp/update',      'ProgramController@dspUpdate');
$router->post('/programs/dsp/monitoring',       'ProgramController@dspMonitoringCreate');
$router->post('/programs/dsp/monitoring/{id}',  'ProgramController@dspMonitoringUpdate');
$router->get('/programs/mns',            'ProgramController@mns');
$router->post('/programs/mns/vitamina',              'ProgramController@mnsVitaminA');
$router->post('/programs/mns/vita/{id}/delete',      'ProgramController@mnsVitaminADelete');
$router->post('/programs/mns/mnp',              'ProgramController@mnsMnp');
$router->post('/programs/mns/mnp/{id}/complete',  'ProgramController@mnsMnpComplete');
$router->post('/programs/mns/lnssq',             'ProgramController@mnsLnsSq');
$router->post('/programs/mns/lnssq/{id}/complete','ProgramController@mnsLnsSqComplete');
$router->post('/programs/mns/lnssq/recover',     'ProgramController@mnsLnsRecover');
$router->post('/programs/mns/defaulter/reason',  'ProgramController@mnsDefaulterReason');

// Generic program routes (for custom programs added via admin)
$router->get('/programs/{code}',            'ProgramController@generic');
$router->post('/programs/{code}/enroll',    'ProgramController@genericEnroll');
$router->post('/programs/{code}/discharge', 'ProgramController@genericDischarge');
$router->post('/programs/{code}/update',    'ProgramController@genericUpdate');
$router->get('/programs/{code}/export',     'ProgramController@genericExport');

// Program Admin (manage programs)
$router->get('/programs-admin',               'ProgramsAdminController@index');
$router->get('/programs-admin/create',        'ProgramsAdminController@create');
$router->post('/programs-admin/create',       'ProgramsAdminController@create');
$router->get('/programs-admin/{id}/edit',     'ProgramsAdminController@edit');
$router->post('/programs-admin/{id}/edit',    'ProgramsAdminController@edit');
$router->post('/programs-admin/{id}/toggle',  'ProgramsAdminController@toggle');

// Dispensing Tracker
$router->get('/dispensing',                  'DispensingController@index');
$router->get('/dispensing/create',           'DispensingController@create');
$router->post('/dispensing/create',          'DispensingController@create');
$router->get('/dispensing/export',           'DispensingController@export');
$router->post('/dispensing/{id}/update',     'DispensingController@update');
$router->post('/dispensing/{id}/delete',     'DispensingController@delete');

// Reports
$router->get('/reports',              'ReportController@index');
$router->get('/reports/opt',          'ReportController@opt');
$router->get('/reports/dsp',          'ReportController@dsp');
$router->get('/reports/mns',          'ReportController@mns');
$router->get('/reports/outcome',      'ReportController@outcome');
$router->get('/reports/summary',      'ReportController@summary');
$router->get('/reports/comparison',   'ReportController@comparison');
$router->get('/reports/dispensing',   'ReportController@dispensing');
$router->get('/reports/export',       'ReportController@export');
$router->get('/reports/export-eopt',         'ReportController@exportEopt');
$router->get('/reports/export-eopt-region6', 'ReportController@exportEoptRegion6');

// Import
$router->get('/import',                  'ImportController@index');
$router->get('/import/storage',                    'ImportController@storage');
$router->post('/import/storage/files/upload',      'ImportController@uploadOtherFile');
$router->post('/import/storage/files/gdrive',      'ImportController@uploadOtherFileFromGdrive');
$router->get('/import/storage/files/{id}/download','ImportController@downloadOtherFile');
$router->get('/import/storage/files/{id}/view',    'ImportController@viewOtherFile');
$router->post('/import/storage/files/{id}/delete', 'ImportController@deleteOtherFile');
$router->post('/import/storage/files/folders/create','ImportController@createOtherFolder');
$router->post('/import/storage/files/folders/delete','ImportController@deleteOtherFolder');
$router->get('/import/template',                   'ImportController@downloadTemplate');
$router->post('/import/upload',                    'ImportController@upload');
$router->post('/import/upload-opt-plus',           'ImportController@uploadOptPlus');
$router->post('/import/gdrive',                    'ImportController@uploadFromGdrive');
$router->post('/import/confirm',                   'ImportController@confirm');
$router->post('/import/folders/create',            'ImportController@createFolder');
$router->post('/import/folders/delete',            'ImportController@deleteFolder');
$router->get('/import/{id}/view',                  'ImportController@viewImportFile');
$router->get('/import/{id}/download',              'ImportController@download');
$router->post('/import/{id}/delete',               'ImportController@delete');

// Activity Log
$router->get('/activity', 'ActivityController@index');

// Help
$router->get('/help', 'HelpController@index');

// Backup (admin only)
$router->get('/backup',                           'BackupController@index');
$router->get('/backup/download',                  'BackupController@download');
$router->post('/backup/create',                   'BackupController@create');
$router->post('/backup/restore-upload',           'BackupController@restoreUpload');
$router->post('/backup/{filename}/restore',       'BackupController@restoreFile');
$router->get('/backup/{filename}',                'BackupController@downloadFile');
$router->get('/api/backup/list',                  'BackupApiController@list');
$router->get('/api/backup/{filename}',            'BackupApiController@download');

// Users (admin only)
$router->get('/users',           'UserController@index');
$router->get('/users/create',    'UserController@create');
$router->post('/users/create',   'UserController@create');
$router->get('/users/{id}/edit', 'UserController@edit');
$router->post('/users/{id}/edit','UserController@edit');
$router->post('/users/{id}/delete',   'UserController@delete');
$router->post('/users/{id}/activate',      'UserController@activate');
$router->post('/users/{id}/reset-device',  'UserController@resetDevice');
$router->post('/users/{id}/destroy',  'UserController@destroy');

// ============================================================
// REST API — Mobile App
// ============================================================

// Health check (no auth required)
$router->get('/api/health', 'HealthController@check');

// Auth
$router->post('/api/auth/login',       'AuthApiController@login');
$router->post('/api/auth/verify-otp',  'AuthApiController@verifyOtp');
$router->post('/api/auth/resend-otp',  'AuthApiController@resendOtp');
$router->post('/api/auth/logout',      'AuthApiController@logout');
$router->get('/api/auth/me',           'AuthApiController@me');

// Beneficiaries
$router->get('/api/beneficiaries',                  'BeneficiaryApiController@index');
$router->post('/api/beneficiaries',                 'BeneficiaryApiController@store');
$router->get('/api/beneficiaries/trash',            'BeneficiaryApiController@trash');
$router->get('/api/beneficiaries/followup',         'BeneficiaryApiController@followup');
$router->get('/api/beneficiaries/ready-to-submit',  'BeneficiaryApiController@readyToSubmit');
$router->post('/api/beneficiaries/batch-submit',    'BeneficiaryApiController@batchSubmitToAdmin');
$router->get('/api/beneficiaries/check-duplicate',  'BeneficiaryApiController@checkDuplicate');
$router->get('/api/beneficiaries/{id}',             'BeneficiaryApiController@show');
$router->put('/api/beneficiaries/{id}',             'BeneficiaryApiController@update');
$router->delete('/api/beneficiaries/{id}',          'BeneficiaryApiController@destroy');
$router->post('/api/beneficiaries/{id}/restore',    'BeneficiaryApiController@restore');
$router->post('/api/beneficiaries/{id}/submit',     'BeneficiaryApiController@submitToAdmin');
$router->get('/api/beneficiaries/{id}/programs',    'BeneficiaryApiController@programs');

// Assessments
$router->get('/api/assessments',            'AssessmentApiController@index');
$router->post('/api/assessments',           'AssessmentApiController@store');
$router->post('/api/assessments/batch',     'AssessmentApiController@batchStore');
$router->get('/api/assessments/{id}',       'AssessmentApiController@show');
$router->put('/api/assessments/{id}',       'AssessmentApiController@update');
$router->delete('/api/assessments/{id}',    'AssessmentApiController@destroy');

// Offline Sync
$router->get('/api/sync/pull',  'SyncController@pull');
$router->post('/api/sync/push', 'SyncController@push');

// Programs list (all authenticated — for mobile sidebar)
$router->get('/api/programs/list',          'ProgramsAdminApiController@list');

// Programs Admin API (admin only)
$router->get('/api/programs-admin',                    'ProgramsAdminApiController@index');
$router->post('/api/programs-admin',                   'ProgramsAdminApiController@store');
$router->put('/api/programs-admin/{id}',               'ProgramsAdminApiController@update');
$router->post('/api/programs-admin/{id}/toggle',       'ProgramsAdminApiController@toggle');

// Programs
$router->get('/api/programs/opt',           'ProgramApiController@opt');
$router->get('/api/programs/mns',           'ProgramApiController@mns');
$router->get('/api/programs/dsp',           'ProgramApiController@dsp');
$router->post('/api/programs/dsp/enroll',      'ProgramApiController@dspEnroll');
$router->post('/api/programs/dsp/enroll-all',  'ProgramApiController@dspEnrollAll');
$router->post('/api/programs/dsp/update',      'ProgramApiController@dspUpdate');
$router->post('/api/programs/dsp/discharge',   'ProgramApiController@dspDischarge');
$router->get('/api/programs/dsp/masterlist',   'ProgramApiController@dspMasterlist');
$router->get('/api/programs/dsp/monitoring',       'ProgramApiController@dspMonitoringList');
$router->post('/api/programs/dsp/monitoring',      'ProgramApiController@dspMonitoringCreate');
$router->post('/api/programs/dsp/monitoring/{id}', 'ProgramApiController@dspMonitoringUpdate');
$router->post('/api/programs/mns/vitamina',             'ProgramApiController@mnsVitaminA');
$router->delete('/api/programs/mns/vitamina/{id}',      'ProgramApiController@mnsVitaminADelete');
$router->post('/api/programs/mns/mnp',                  'ProgramApiController@mnsMnp');
$router->post('/api/programs/mns/mnp/{id}/complete',    'ProgramApiController@mnpComplete');
$router->post('/api/programs/mns/lnssq',                  'ProgramApiController@mnsLnsSq');
$router->post('/api/programs/mns/lnssq/{id}/complete',    'ProgramApiController@lnsSqComplete');
$router->post('/api/programs/mns/lnssq/recover',          'ProgramApiController@lnsRecover');
$router->post('/api/programs/mns/defaulter/reason',       'ProgramApiController@mnsDefaulterReason');
$router->post('/api/programs/mns/distribution-complete',  'ProgramApiController@mnsDistributionComplete');
$router->get('/api/programs/mns/distribution-status',     'ProgramApiController@mnsDistributionStatus');

// Generic / Custom programs (must come after all specific program routes)
$router->get('/api/programs/{code}',             'ProgramApiController@genericList');
$router->post('/api/programs/{code}/enroll',     'ProgramApiController@genericEnroll');
$router->post('/api/programs/{code}/discharge',  'ProgramApiController@genericDischarge');

// Dispensing
$router->get('/api/dispensing',               'DispensingApiController@index');
$router->get('/api/dispensing/export',        'DispensingApiController@export');
$router->post('/api/dispensing',              'DispensingApiController@store');
$router->post('/api/dispensing/{id}/update',  'DispensingApiController@update');
$router->delete('/api/dispensing/{id}',       'DispensingApiController@delete');

// Reports
$router->get('/api/reports/summary',      'ReportApiController@summary');
$router->get('/api/reports/opt',          'ReportApiController@opt');
$router->get('/api/reports/dsp',          'ReportApiController@dsp');
$router->get('/api/reports/mns',          'ReportApiController@mns');
$router->get('/api/reports/outcome',      'ReportApiController@outcome');
$router->get('/api/reports/comparison',   'ReportApiController@comparison');
$router->get('/api/reports/distribution', 'ReportApiController@distribution');
$router->get('/api/reports/export',              'ReportApiController@export');
$router->get('/api/reports/export-eopt',         'ReportApiController@exportEopt');
$router->get('/api/reports/export-eopt-region6', 'ReportApiController@exportEoptRegion6');
$router->get('/api/programs/puroks',             'ProgramApiController@puroks');

// Users (admin only)
$router->get('/api/users',              'UserApiController@index');
$router->post('/api/users',             'UserApiController@store');
$router->put('/api/users/{id}',         'UserApiController@update');
$router->delete('/api/users/{id}',      'UserApiController@destroy');
$router->post('/api/users/{id}/activate','UserApiController@activate');

// Activity
$router->get('/api/activity',        'ActivityApiController@index');

// Import
$router->post('/api/import/excel', 'ImportApiController@upload');

// Barangays & Stats
$router->get('/api/barangays',          'BarangayApiController@index');
$router->post('/api/barangays',         'BarangayApiController@store');
$router->put('/api/barangays/{id}',     'BarangayApiController@update');
$router->delete('/api/barangays/{id}',  'BarangayApiController@destroy');
$router->get('/api/stats/dashboard',    'StatsApiController@dashboard');

// Validation — Assessments
$router->get('/api/validation/pending',          'ValidationApiController@pending');
$router->get('/api/validation/all',              'ValidationApiController@allSubmissions');
$router->get('/api/validation/my-submissions',   'ValidationApiController@mySubmissions');
$router->get('/api/validation/counts',           'ValidationApiController@counts');
$router->post('/api/validation/batch',           'ValidationApiController@batch');
$router->post('/api/validation/{id}/validate',   'ValidationApiController@validate');
$router->post('/api/validation/{id}/reject',     'ValidationApiController@reject');

// Validation — Beneficiaries
$router->get('/api/validation/beneficiaries/pending',        'ValidationApiController@beneficiariesPending');
$router->get('/api/validation/beneficiaries/all',            'ValidationApiController@allBeneficiarySubmissions');
$router->get('/api/validation/beneficiaries/my-submissions', 'ValidationApiController@myBeneficiarySubmissions');
$router->post('/api/validation/beneficiaries/{id}/validate', 'ValidationApiController@validateBeneficiary');
$router->post('/api/validation/beneficiaries/{id}/reject',   'ValidationApiController@rejectBeneficiary');

// Validation — DSP Monitoring
$router->get('/api/validation/dsp-monitoring/pending',          'ValidationApiController@dspMonitoringPending');
$router->get('/api/validation/dsp-monitoring/my-submissions',   'ValidationApiController@myDspMonitoringSubmissions');
$router->post('/api/validation/dsp-monitoring/{id}/validate',   'ValidationApiController@validateDspMonitoring');
$router->post('/api/validation/dsp-monitoring/{id}/reject',     'ValidationApiController@rejectDspMonitoring');

// ============================================================

$router->dispatch();
