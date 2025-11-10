<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\CurriculumController;

Route::get('/',[MainController::class,'main'])->name('main');
Route::get('curriculum', [CurriculumController::class, 'index'])->name('curriculums');
Route::get('curriculum/create', [CurriculumController::class, 'create'])->name('curriculums.create');
Route::post('curriculum', [CurriculumController::class, 'store'])->name('curriculums.store');
Route::get('curriculum/{curriculum}', [CurriculumController::class, 'show'])->name('curriculums.show');
Route::get('curriculum/{curriculum}/edit', [CurriculumController::class, 'edit'])->name('curriculums.edit');
Route::put('curriculum/{curriculum}', [CurriculumController::class, 'update'])->name('curriculums.update');
Route::delete('curriculum/{curriculum}', [CurriculumController::class, 'destroy'])->name('curriculums.destroy');