<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\EpCheckController;
use App\Http\Controllers\EpExportController;
use App\Http\Controllers\EpEnrichController;
use App\Http\Controllers\B2bController;
use App\Http\Controllers\FactureB2bController;
use App\Http\Controllers\B2bSavMonthController;
use App\Http\Controllers\AdminFactureSettingsController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FacturePrestaController;
use App\Http\Controllers\GarantieController;

use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\ManagerOnly;


// ==========================================
// AUTHENTIFICATION
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==========================================
// ROUTES PROTEGEES
// ==========================================

Route::middleware([CheckAuth::class, ManagerOnly::class])->group(function () {

    // --------------------------------------
    // PAGE D'ACCUEIL PRINCIPALE
    // --------------------------------------

    Route::get('/', function () {
        return view('home');
    })->name('home');


    // --------------------------------------
    // ADMINISTRATION DES UTILISATEURS
    // ADMIN UNIQUEMENT
    // --------------------------------------

    Route::middleware([AdminOnly::class])->prefix('admin')->group(function () {

        Route::get('/utilisateurs', [AdminUserController::class, 'index'])
            ->name('admin.users');

        Route::post('/utilisateurs', [AdminUserController::class, 'store'])
            ->name('admin.users.store');

        Route::post('/utilisateurs/{user}/role', [AdminUserController::class, 'updateRole'])
            ->name('admin.users.role');

        Route::post('/utilisateurs/{user}/toggle', [AdminUserController::class, 'toggle'])
            ->name('admin.users.toggle');

        Route::post('/utilisateurs/{user}/password', [AdminUserController::class, 'resetPassword'])
            ->name('admin.users.password');

        Route::post('/utilisateurs/{user}/liberer', [AdminUserController::class, 'releaseSession'])
            ->name('admin.users.release');

        Route::delete('/utilisateurs/{user}', [AdminUserController::class, 'destroy'])
            ->name('admin.users.destroy');


        // Paramétrage des règles de facturation

        Route::get('/parametrage-factures', [AdminFactureSettingsController::class, 'index'])
            ->name('admin.facture.settings');

        Route::post('/parametrage-factures', [AdminFactureSettingsController::class, 'update'])
            ->name('admin.facture.settings.update');

        Route::post('/parametrage-factures/reset', [AdminFactureSettingsController::class, 'reset'])
            ->name('admin.facture.settings.reset');

    });


    // --------------------------------------
    // MODULE FACTURES SAV
    // --------------------------------------

    Route::get('/factures', function () {
        return view('welcome');
    })->name('factures.index');

    Route::post('/process-excel', [FactureController::class, 'processExcel'])
        ->name('process.excel');


    // --------------------------------------
    // GESTION DES GARANTIES
    // --------------------------------------

    Route::get('/garanties', [GarantieController::class, 'index'])
        ->name('garanties.index');

    Route::post('/garanties/traiter', [GarantieController::class, 'process'])
        ->name('garanties.process');

    // Enregistrement manuel des Id RDV (EPS) Introuvables (SAV Groupé Bundle)
    Route::post('/garanties/manual', [GarantieController::class, 'saveManual'])
        ->name('garanties.manual.save');

    Route::get('/garanties/download/{token}', [GarantieController::class, 'download'])
        ->where('token', '[A-Za-z0-9]{24}')
        ->name('garanties.download');

    // Fichiers prêts pour Complétion Contestation : gsav (nb + etat) ou analyse
    Route::get('/garanties/download/{token}/{kind}', [GarantieController::class, 'downloadPart'])
        ->where('token', '[A-Za-z0-9]{24}')
        ->where('kind', 'gsav|analyse')
        ->name('garanties.download.part');


    // --------------------------------------
    // ARCHIVES DES FACTURES
    // --------------------------------------

    Route::get('/archive', [ArchiveController::class, 'index'])
        ->name('archive.index');

    Route::get('/archive/mensuelle', [ArchiveController::class, 'monthly'])
        ->name('archive.monthly');

    Route::get('/archive/mensuelle/{month}/{type}', [ArchiveController::class, 'monthlyDownload'])
        ->name('archive.monthly.download');

    Route::get('/archive/{facture}/download', [ArchiveController::class, 'download'])
        ->name('archive.download');

    Route::delete('/archive/{facture}', [ArchiveController::class, 'destroy'])
        ->name('archive.destroy');


    // --------------------------------------
    // VERIFICATION DES EP
    // --------------------------------------

    Route::get('/verification-eps', [EpCheckController::class, 'index'])
        ->name('eps.check');

    Route::post('/verification-eps', [EpCheckController::class, 'check'])
        ->name('eps.check.run');

    Route::post('/verification-eps/generate', [EpCheckController::class, 'generate'])
        ->name('eps.check.generate');

    Route::post('/verification-eps/export', [EpCheckController::class, 'export'])
        ->name('eps.check.export');


    // --------------------------------------
    // VERIFICATION EP A PARTIR D'UN EXPORT
    // --------------------------------------

    Route::get('/verification-eps-export', [EpExportController::class, 'index'])
        ->name('eps.export');

    Route::post('/verification-eps-export', [EpExportController::class, 'check'])
        ->name('eps.export.run');

    Route::post('/verification-eps-export/generate', [EpExportController::class, 'generate'])
        ->name('eps.export.generate');

    Route::post('/verification-eps-export/download', [EpExportController::class, 'export'])
        ->name('eps.export.download');


    // --------------------------------------
    // COMPLETION CONTESTATION
    // --------------------------------------

    Route::get('/completion-contestation', [EpEnrichController::class, 'index'])
        ->name('eps.enrich');

    Route::post('/completion-contestation', [EpEnrichController::class, 'run'])
        ->name('eps.enrich.run');

    Route::post('/completion-contestation/download', [EpEnrichController::class, 'download'])
        ->name('eps.enrich.download');


    // ======================================
    // EXPORTS RACC / SAV / PRESTA
    // KYNTUS / TESSEO
    // ======================================

    // Page de choix de la société
    Route::get('/exports/choix', function () {
        return view('exports-choix');
    })->name('exports.choix');

    // Page des exports selon la société
    Route::get('/exports', [ExportController::class, 'index'])
        ->name('exports.index');

    // Import Excel
    Route::post('/exports', [ExportController::class, 'store'])
        ->name('exports.store');

    // Détails d'un export
    Route::get('/exports/{batch}', [ExportController::class, 'show'])
        ->whereNumber('batch')
        ->name('exports.show');

    // Téléchargement du fichier original
    Route::get('/exports/{batch}/original', [ExportController::class, 'downloadOriginal'])
        ->whereNumber('batch')
        ->name('exports.original');

    // Enregistrement CQ et montant facturé
    Route::post('/exports/{batch}/calcul', [ExportController::class, 'saveCalc'])
        ->whereNumber('batch')
        ->name('exports.calc');


    // --------------------------------------
    // FACTURE PRESTA
    // --------------------------------------

    Route::get('/presta', [FacturePrestaController::class, 'index'])
        ->name('presta.index');

    Route::post('/presta/generate', [FacturePrestaController::class, 'generate'])
        ->name('presta.generate');


    // --------------------------------------
    // SUIVI DES MONTANTS
    // TEMPORAIREMENT DESACTIVE
    // --------------------------------------

    /*
    Route::get('/suivi', [SuiviController::class, 'index'])
        ->name('suivi.index');

    Route::post('/suivi', [SuiviController::class, 'store'])
        ->name('suivi.store');

    Route::get('/suivi/{import}', [SuiviController::class, 'show'])
        ->name('suivi.show');

    Route::delete('/suivi/{import}', [SuiviController::class, 'destroy'])
        ->name('suivi.destroy');
    */


    // --------------------------------------
    // MODULE FACTURATION B2B
    // --------------------------------------

    // Choix du type de facture B2B
    Route::get('/b2b', function () {
        return view('b2b-choice');
    })->name('b2b.index');


    // B2B SAV

    Route::get('/b2b-sav', [FactureB2bController::class, 'index'])
        ->name('b2b.sav');

    Route::post('/b2b-sav/generate', [FactureB2bController::class, 'generate'])
        ->name('b2b.sav.generate');

    // Suivi du mois (cumul des factures générées jour par jour)
    Route::get('/b2b-sav/mois', [B2bSavMonthController::class, 'month'])
        ->name('b2b.sav.month');

    Route::get('/b2b-sav/mois/export', [B2bSavMonthController::class, 'downloadMonth'])
        ->name('b2b.sav.month.export');

    Route::get('/b2b-sav/passages/{run}', [B2bSavMonthController::class, 'downloadRun'])
        ->whereNumber('run')
        ->name('b2b.sav.run.download');

    Route::delete('/b2b-sav/passages/{run}', [B2bSavMonthController::class, 'destroy'])
        ->whereNumber('run')
        ->name('b2b.sav.run.destroy');


    // B2B RACC

    Route::get('/b2b-racc', [B2bController::class, 'index'])
        ->name('b2b.racc');

    Route::post('/b2b', [B2bController::class, 'store'])
        ->name('b2b.store');

    Route::get('/b2b/{batch}', [B2bController::class, 'show'])
        ->name('b2b.show');

    Route::post('/b2b/{batch}/metrage', [B2bController::class, 'saveMetrage'])
        ->name('b2b.metrage');

    Route::delete('/b2b/{batch}', [B2bController::class, 'destroy'])
        ->name('b2b.destroy');

    Route::post('/b2b/{batch}/facture', [B2bController::class, 'generate'])
        ->name('b2b.facture');

    Route::get('/b2b/{batch}/facture/download', [B2bController::class, 'download'])
        ->name('b2b.download');

});