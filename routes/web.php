<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AdminController;

// This wraps all CRUD routes inside authentication protection
Route::middleware(["auth"])->group(function () {
    Route::resource("books", BookController::class);
    Route::get("/book", [BookController::class, "borrow"])->name("book.borrow");
    Route::post("/book/{book}/borrow", [
        BookController::class,
        "borrowBook",
    ])->name("book.borrow.submit");
    Route::post("/book/{book}/return", [
        BookController::class,
        "returnBook",
    ])->name("book.return.submit");
    // Admin: students management
    Route::get("/admin/students", [AdminController::class, "students"])->name(
        "admin.students",
    );
    Route::post("/admin/users/{user}/toggle", [
        AdminController::class,
        "toggleDisable",
    ])->name("admin.users.toggle");
    Route::get("/admin/users/{user}/books", [
        AdminController::class,
        "books",
    ])->name("admin.users.books");
});

Route::get("/", function () {
    return view("welcome");
});

Route::get("/dashboard", function () {
    return view("dashboard");
})
    ->middleware(["auth", "verified"])
    ->name("dashboard");

Route::middleware("auth")->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );
    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );
});

require __DIR__ . "/auth.php";
