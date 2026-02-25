<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

use App\Models\User;
use App\Models\Course;
use App\Models\UserCourse;
use App\Models\Stage;


Route::get('/', [MainController::class, 'index'])->name('index');

Route::get('/login', [MainController::class, 'login'])->name('login');
Route::post('/login', [MainController::class, 'login_post'])->name('login_post');

Route::get('/register', [MainController::class, 'register'])->name('register');
Route::post('/register', [MainController::class, 'register_post'])->name('register_post');


Route::get('/profile', [MainController::class, 'profile'])->name('profile');
Route::post('/profile-data', [MainController::class, 'profile_data_post'])->name('profile_data_post');
Route::post('/profile-password', [MainController::class, 'profile_password_post'])->name('profile_password_post');


Route::get('/delete-account', [MainController::class, 'delete_account'])->name('delete_account');


Route::get('/admin', [MainController::class, 'admin'])->name('admin');
Route::post('/admin/courses/create', [MainController::class, 'admin_courses_create'])->name('admin_courses_create');

Route::get('/admin/courses', [MainController::class, 'admin_courses'])->name('admin_courses');
Route::get('/admin/courses/{id}', [MainController::class, 'admin_courses_id'])->name('admin_courses_id');

Route::get('/admin/courses/{id}/stage', [MainController::class, 'admin_stage_create'])->name('admin_stage_create');

Route::get('/admin/tabs/{id}/task', [MainController::class, 'admin_task_create'])->name('admin_task_create');

Route::get('/admin/stages/{id}/tab', [MainController::class, 'admin_tab_create'])->name('admin_tab_create');

Route::post('/admin/stage/create', [MainController::class, 'admin_stage_create_post'])->name('admin_stage_create_post');

Route::post('/admin/task/create', [MainController::class, 'admin_task_create_post'])->name('admin_task_create_post');

Route::post('/admin/tab/create', [MainController::class, 'admin_tab_create_post'])->name('admin_tab_create_post');

Route::get('/admin/task/{id}', [MainController::class, 'admin_answers'])->name('admin_answers');


Route::get('/course/{id}', [MainController::class, 'course_card'])->name('course_card');
Route::post('/course/add_user', [MainController::class, 'course_add_user_post'])->name('course_add_user_post');


Route::get('/profile/courses', [MainController::class, 'profile_courses'])->name('profile_courses');

Route::get('/course/my/{id}', [MainController::class, 'course_inner'])->name('course_inner');

Route::get('/course/my/{id}', [MainController::class, 'course_inner'])->name('course_inner');

Route::get('/task/my/{id}', [MainController::class, 'task_inner'])->name('task_inner');

Route::get('/courses', [MainController::class, 'all_courses'])->name('all_courses');




Route::post('/create-answer', [MainController::class, 'create_answer_post'])->name('create_answer_post');

Route::post('/answer-mark', [MainController::class, 'mark_answer_post'])->name('mark_answer_post');



Route::get('/reviews', [MainController::class, 'reviews'])->name('reviews');
Route::post('/review-add', [MainController::class, 'review_add_post'])->name('review_add_post');







Route::get('/show', function() {

    $user = User::find(1);

    // $course = Course::find(6);

    // dd(Stage::all());




    dd($user->review);
});
