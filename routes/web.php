<?php

use App\Http\Controllers\admincontroller;
use App\Http\Controllers\Controller;
use App\Http\Controllers\hospitalcontroller;
use App\Http\Controllers\parentcontroller;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// home route//
Route::get("/",[Controller::class,"home"]);



//hospital routes //

Route::get("/hospital/register",[hospitalcontroller::class, "hospital_register"]);
Route::get("/hospital/login",[hospitalcontroller::class, "hospital_login"]);
Route::post("/hospital/store",[hospitalcontroller::class, "hospital_store"]);
Route::post("/match/hospital/login",[hospitalcontroller::class, "match_hospital_login"]);
Route::get("/hospital/home",[hospitalcontroller::class, "hospital_home"]);
Route::get("/hospital/profile",[hospitalcontroller::class, "hospital_profile"]);
Route::get("/hospital/edit/hospital/{id}",[hospitalcontroller::class, "edit_hospital"]);
Route::post("/hospital/update/{id}",[hospitalcontroller::class, "hospital_update"]);
Route::get("/update/hospital/password/{id}",[hospitalcontroller::class,"update_hospital_password"]);
Route::post("/hospital/update/password/{id}",[hospitalcontroller::class, "hospital_update_password"]);
Route::get("/admin/logout",function(){
    session()->forget("user");
 /*   if(session()->has("user")){
          
     return redirect("/parent/login");
   } */
   return redirect("admin/login");
});
Route::get("/hospital/child/list",[hospitalcontroller::class, "hospital_child_list"]);
Route::post("/complete/child/{id}",[hospitalcontroller::class, "complete_child"]);
Route::get("/hospital/vaccination/shedule",[hospitalcontroller::class, "hospital_vac_shedule"]);
Route::get("/hospital/manage/vaccine",[hospitalcontroller::class, "hospital_manage_vaccine"]);
Route::get("/add/vaccine",[hospitalcontroller::class, "add_vaccine"]);
Route::post("/store/vaccine",[hospitalcontroller::class, "store_vaccine"]);
Route::get("/delete/vaccine/{id}",[hospitalcontroller::class, "delete_vaccine"]);
Route::get("/hospital/logout",function(){
    session()->forget("id ");
    session()->forget("hname");
    session()->forget("hemail");
    return redirect("/hospital/login");
});
// parent routes //

Route::get("/parent/register",[parentcontroller::class, "parent_register"]);
Route::get("/parent/login",[parentcontroller::class, "parent_login"]);
Route::post("/parent/store",[parentcontroller::class, "parent_store"]);
Route::post("/match/parent/login",[parentcontroller::class, "match_parent_login"]);
Route::get("/parent/home",[parentcontroller::class, "parent_home"]);
Route::get("/parent/child/list",[parentcontroller::class, "parent_child_list"]);
Route::get("/parent/vaccination/dates",[parentcontroller::class, "parent_vaccination_date"]);
Route::get("/parent/book/hospital",[parentcontroller::class, "parent_book_hospital"]);
Route::get("/parent/vaccination/report",[parentcontroller::class, "paretn_vaccination_report"]);
Route::get("/parent/request/hospital",[parentcontroller::class, "parent_request_hospital"]);
Route::get("/parent/child/add",[parentcontroller::class, "parent_child_add"]);
Route::post("/parent/child/store",[parentcontroller::class, "parent_child_store"]);
Route::get("/delete/child/{id}",[parentcontroller::class, "delete_child"]);
Route::post("/store/booke/vaccine",[parentcontroller::class,"booked_vaccine"]);
Route::get("parent/logout",function(){
     session()->forget("id");
     session()->forget("name");
     session()->forget("email");
     return redirect("/parent/login");
});
Route::get("/parent/profile",[parentcontroller::class, "parent_profile"]);
Route::get("/parent/edit/parent/{id}",[parentcontroller::class, "edit_parent"]);
Route::post("/parent/update/{id}",[parentcontroller::class, "parent_update"]);
Route::get("/update/parent/password/{id}",[parentcontroller::class,"update_parent"]);
Route::post("/update/parent/pass/{id}",[parentcontroller::class, "parent_update_password"]);
Route::get("/parent/book/page/{id}",[parentcontroller::class,"parent_vaccine_book_form"]);
Route::post("/parent/book/confirm",[parentcontroller::class,"parent_book_confirm"]);
// admin routes// 
Route::get("/admin/login",[admincontroller::class,"admin_login"]);
Route::post("/match/admin/login",[admincontroller::class, "match_admin_login"]);
 Route::middleware(['admin'])->group(function () {
    
    
Route::get("/admin/home",[admincontroller::class, "admin_home"]);
Route::get("/admin/parent/list",[admincontroller::class, "admin_parentlist"]);
Route::post("/filter/parent",[admincontroller::class, "filter_parentlist"]);
Route::get("/admin/hospital/list",[admincontroller::class, "admin_hospitallist"]);
Route::post("/hospital/approve/{id}",[admincontroller::class, "approve_hospital"]);
Route::post("/hospital/reject/{id}",[admincontroller::class, "reject_hospital"]);
Route::post("/filter/hospital",[admincontroller::class, "filter_hospitallist"]);
Route::get("/vaccine/page",[admincontroller::class, "vaccine_page"]);
Route::get("/admin/bookings",[admincontroller::class, "admin_bookings"]);
Route::get("/delete/admin/vaccine/{id}",[admincontroller::class,"delete_admin_vaccine"]);

 });