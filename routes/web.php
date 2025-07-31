<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get("/",[HomeController::class, 'index'])->name('home');
Route::get('/product{id}',[ProductController::class, 'index'])->name("detail-product");
Route::get("/product/all", [HomeController::class, 'product'])->name("product");
Route::get("/search", [HomeController::class, 'search'])->name("search");

//login Member
Route::get("/login",[UserController::class, "loginMember"])->name("login");
Route::post("/auth",[UserController::class, "authMember"])->name("auth.member");
Route::get("/register",[MemberController::class, "registerMember"])->name("register");
Route::post("/register",[MemberController::class, "regMember"])->name("reg.member");

//login Admin
Route::get("/admin/login",[UserController::class, "loginAdmin"])->name("login.admin");
Route::post("/admin/auth",[UserController::class, "authAdmin"])->name("auth.admin");
Route::get("/admin/register",[AdminController::class, "addAdmin"])->name("register.admin");
Route::post("/admin/register",[AdminController::class, "plsAdmin"])->name("reg.admin");

Route::middleware(['member'])->group(function(){
    //member
    Route::get("/logout",[UserController::class, "logMember"])->name("logout");
    Route::get("/editprofile/{id}",[MemberController::class, "editMember"])->name("edit.profile");
    Route::post("/editprofile/{id}",[MemberController::class, "postMember"])->name("post.prof");

    //cart
    Route::get("/cart",[CartController::class, "cart"])->name("cart");
    Route::get("/cart/{id}",[CartController::class, "addCart"])->name("add.cart");
    Route::get("/cart/delete/{id}",[CartController::class, "delCart"])->name("del.cart");
    Route::post("/cart/update/{id}",[CartController::class, "upCart"])->name("up.cart");
    Route::get('/checkout',[CartController::class, "checkout"])->name('checkout');

    //invoice
    Route::get("/invoice/{id}", [InvoiceController::class, "index"])->name("invoice");
    Route::get("/payment/{id}", [InvoiceController::class, "payment"])->name("inv.payment");
    Route::post("/payment/{id}", [InvoiceController::class, "confirm"])->name("inv.confirm");
    Route::get("/payment/delete/{id}", [InvoiceController::class, "delete"])->name("inv.delete");

});

Route::middleware(['admin'])->group(function(){
    //admin
    Route::get("/admin",[AdminController::class, "dash"])->name("adm");
    Route::get("/admin/logout",[UserController::class, "logAdmin"])->name("logout.admin");
    Route::get("/admin/editprofile/{id}",[AdminController::class, "editAdmin"])->name("edit.profile.admin");
    Route::post("/admin/editprofile/{id}",[AdminController::class, "postAdmin"])->name("post.prof.admin");

    //product
    Route::get("/admin/product",[AdminController::class, "prod"])->name("admin.product");
    Route::get("/admin/product/create",[ProductController::class, "prodCreate"])->name("admin.product.create");
    Route::post("/admin/product/store",[ProductController::class, "prodStore"])->name("admin.product.store");
    Route::get("/admin/product/delete{id}", [ProductController::class, "prodDelete"])->name("admin.product.delete");
    Route::get("/admin/product/edit{id}", [ProductController::class, "prodEdit"])->name("admin.product.edit");
    Route::post("/admin/product/edit{id}", [ProductController::class, "prodUpdate"])->name("admin.product.update");

    //category
    Route::get("/admin/category",[AdminController::class, "cat"])->name("admin.category");
    Route::get("/admin/category/create",[CategoryController::class, "catCreate"])->name("admin.category.create");
    Route::post("/admin/category/store",[CategoryController::class, "catStore"])->name("admin.category.store");
    Route::get("/admin/category/delete{id}", [CategoryController::class, "catDelete"])->name("admin.category.delete");
    Route::get("/admin/category/edit{id}", [CategoryController::class, "catEdit"])->name("admin.category.edit");
    Route::post("/admin/category/edit{id}", [CategoryController::class, "catUpdate"])->name("admin.category.update");

    //invoice
    Route::get("/admin/invoice/{id}",[InvoiceController::class, "index"])->name("admin.invoice");
    //invoice aksi
    Route::post("/admin/invoice/{id}", [InvoiceController::class, "invup"])->name("admin.invoice.update");
});
