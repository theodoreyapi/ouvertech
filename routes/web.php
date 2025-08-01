<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// Transformation digitale route
Route::get('/digitales', function () {
    return view('digitale.digitale');
});
Route::get('/audit', function () {
    return view('digitale.audit_si');
});
Route::get('/conseil', function () {
    return view('digitale.conseil_strategie');
});
Route::get('/architecture', function () {
    return view('digitale.architecture_si');
});
Route::get('/cloud', function () {
    return view('digitale.cloud');
});
Route::get('/cyber', function () {
    return view('digitale.cybersecurite');
});
Route::get('/data', function () {
    return view('digitale.data_ia');
});
Route::get('/development', function () {
    return view('digitale.developpement_web');
});
Route::get('/devsec', function () {
    return view('digitale.devsecops');
});

// Gestion entreprise route
Route::get('/gestion-conseil', function () {
    return view('gestion.conseil_juridique');
});
Route::get('/gestion-fiscalite', function () {
    return view('gestion.fiscalite');
});
Route::get('/gestion-comptabilite', function () {
    return view('gestion.comptabilite');
});
Route::get('/gestion-audit', function () {
    return view('gestion.audit');
});

// Carrière route
Route::get('/carriere', function () {
    return view('carriere');
});

// Nos Formations route
Route::get('/nos-cloud', function () {
    return view('formation.cloud_formation');
});
Route::get('/nos-ia', function () {
    return view('formation.intelligence_artificielle');
});

// Contact route
Route::get('/contact', function () {
    return view('contact');
});
