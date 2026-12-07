<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CustomerController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\ReservationController;
use App\Controllers\UserController;
use App\Controllers\DashboardController;
use App\Controllers\ProfileController;
use App\Controllers\RentalController;
use App\Controllers\PasswordResetController;
use App\Controllers\TrashController;
use App\Controllers\AuditController;

Flight::route('GET /', [HomeController::class, 'index']);
Flight::route('GET /login', [AuthController::class, 'login']);
Flight::route('POST /login', [AuthController::class, 'authenticate']);
Flight::route('GET /register', [AuthController::class, 'register']);
Flight::route('POST /register', [AuthController::class, 'storeRegistration']);
Flight::route('POST /logout', [AuthController::class, 'logout']);

Flight::route('GET /customers', [CustomerController::class, 'index']);
Flight::route('GET /customers/new', [CustomerController::class, 'create']);
Flight::route('POST /customers', [CustomerController::class, 'store']);
Flight::route('GET /customers/@id:[0-9]+', [CustomerController::class, 'show']);
Flight::route('GET /customers/@id:[0-9]+/edit', [CustomerController::class, 'edit']);
Flight::route('POST /customers/@id:[0-9]+', [CustomerController::class, 'update']);
Flight::route('POST /customers/@id:[0-9]+/delete', [CustomerController::class, 'delete']);

Flight::route('GET /categories', [CategoryController::class, 'index']);
Flight::route('GET /categories/new', [CategoryController::class, 'create']);
Flight::route('POST /categories', [CategoryController::class, 'store']);
Flight::route('GET /categories/@id:[0-9]+/edit', [CategoryController::class, 'edit']);
Flight::route('POST /categories/@id:[0-9]+', [CategoryController::class, 'update']);
Flight::route('POST /categories/@id:[0-9]+/delete', [CategoryController::class, 'delete']);

Flight::route('GET /products', [ProductController::class, 'index']);
Flight::route('GET /products/new', [ProductController::class, 'create']);
Flight::route('POST /products', [ProductController::class, 'store']);
Flight::route('GET /products/@id:[0-9]+', [ProductController::class, 'show']);
Flight::route('GET /products/@id:[0-9]+/edit', [ProductController::class, 'edit']);
Flight::route('POST /products/@id:[0-9]+', [ProductController::class, 'update']);
Flight::route('POST /products/@id:[0-9]+/delete', [ProductController::class, 'delete']);

Flight::route('GET /trash', [TrashController::class, 'index']);
Flight::route('POST /trash/customers/@id:[0-9]+/restore', [TrashController::class, 'restoreCustomer']);
Flight::route('POST /trash/products/@id:[0-9]+/restore', [TrashController::class, 'restoreProduct']);
Flight::route('GET /audit-logs', [AuditController::class, 'index']);

Flight::route('GET /reservations', [ReservationController::class, 'index']);
Flight::route('GET /reservations/new', [ReservationController::class, 'create']);
Flight::route('POST /reservations', [ReservationController::class, 'store']);
Flight::route('GET /reservations/@id:[0-9]+', [ReservationController::class, 'show']);
Flight::route('GET /reservations/@id:[0-9]+/edit', [ReservationController::class, 'edit']);
Flight::route('POST /reservations/@id:[0-9]+', [ReservationController::class, 'update']);
Flight::route('POST /reservations/@id:[0-9]+/confirm', [ReservationController::class, 'confirm']);
Flight::route('POST /reservations/@id:[0-9]+/start', [ReservationController::class, 'start']);
Flight::route('POST /reservations/@id:[0-9]+/cancel', [ReservationController::class, 'cancel']);

Flight::route('GET /users', [UserController::class, 'index']);
Flight::route('POST /users/@id:[0-9]+/role', [UserController::class, 'updateRole']);

Flight::route('GET /dashboard', [DashboardController::class, 'index']);

Flight::route('GET /profile', [ProfileController::class, 'index']);
Flight::route('POST /profile', [ProfileController::class, 'update']);
Flight::route('POST /profile/password', [ProfileController::class, 'updatePassword']);

Flight::route('GET /forgot-password', [PasswordResetController::class, 'requestForm']);
Flight::route('POST /forgot-password', [PasswordResetController::class, 'send']);
Flight::route('GET /reset-password/@token:[a-f0-9]{64}', [PasswordResetController::class, 'resetForm']);
Flight::route('POST /reset-password/@token:[a-f0-9]{64}', [PasswordResetController::class, 'reset']);

Flight::route('GET /payments', [RentalController::class, 'payments']);
Flight::route('POST /reservations/@id:[0-9]+/contract', [RentalController::class, 'contract']);
Flight::route('POST /reservations/@id:[0-9]+/payments', [RentalController::class, 'payment']);
Flight::route('POST /reservations/@id:[0-9]+/return', [RentalController::class, 'returnVehicle']);
