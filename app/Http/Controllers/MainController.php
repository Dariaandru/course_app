<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Course;
use App\Models\UserCourse;
use App\Models\Stage;
use App\Models\Tab;
use App\Models\Task;
use App\Models\Answer;
use App\Models\Mark;
use App\Models\Review;

class MainController extends Controller
{
    public function index() {

        if (isset($_GET['target'])) {

            $category = $_GET['target'];

            if ($category == 'it') {
                $courses = Course::where('target', 'Войти в IT с нуля')->get();
            }

            if ($category == 'skill') {
                $courses = Course::where('target', 'Освоить навык')->get();
            }
        }

        else {
            $courses = Course::all();
        }

        $this->vars['courses'] = $courses;

        return view('index')->with($this->vars);
    }

    public function login() {
        return view('login');
    }

    public function register() {
        return view('register');
    }

    public function register_post(Request $request) {

        if (User::where('email', $request->email)->first() == false) {

            $user = new User;

            $user->email = $request->email;
            $user->password = $request->password;

            $user->save();

            return redirect('/login');
        } else {
            $_SESSION['error'] = "Такой email есть";
            return redirect()->back();
        }
    }

    public function login_post(Request $request) {

        session_start();


        if ($request->email == 'admin@loc' && $request->password == 'password')
        {
            $_SESSION['admin'] = 'true';
            return redirect('/admin');
        } else {
            $_SESSION['admin'] = 'false';
        }


        if ($user = User::where('email', $request->email)->where('password', $request->password)->first()) {

            $_SESSION['user'] = $user;

            return redirect('/profile');

        } else {
            $_SESSION['error'] = "Неправильный логин или пароль";

            return redirect()->back();
        }
    }


    public function profile() {

        session_start();

        $user = $_SESSION['user'];
        $this->vars['user'] = $user;

        return view('profile')->with($this->vars);
    }

    public function profile_data_post(Request $request) {
        session_start();


        $user = $_SESSION['user'];
        $id = $user->id;

        $this_user = User::find($id);

        $this_user->name = $request->name;
        $this_user->surname = $request->surname;
        $this_user->birthday = $request->birthday;
        $this_user->gender = $request->gender;
        $this_user->phone = $request->phone;
        $this_user->address = $request->address;

        $this_user->save();

        $_SESSION['user'] = $this_user;

        return redirect()->back();

    }


    public function profile_password_post(Request $request) {
        session_start();


        $user = $_SESSION['user'];
        $id = $user->id;

        $this_user = User::find($id);


        if ($this_user->password == $request->password) {
            $this_user->password = $request->new_password;
            $this_user->save();
            $_SESSION['password'] = "Пароль изменен";
        } else {
            $_SESSION['password'] = "Неверный пароль";
        }
        $_SESSION['user'] = $this_user;
        return redirect()->back();

    }

    public function delete_account(Request $request) {
        session_start();


        $user = $_SESSION['user'];
        $id = $user->id;

        $this_user = User::find($id);
        $this_user->delete();

        unset($_SESSION['user']);

        return redirect('/');

    }

    public function admin() {

        session_start();
        if (isset($_SESSION['admin']) && $_SESSION['admin'] == 'true') {
            return view('admin.main');
        } else {
            return redirect('/');
        }
    }


    public function admin_courses_create(Request $request) {

        session_start();

        // dd($request->all());

        $imagePath = $request->file('main_image')->store('courses', 'public');
        $imagePathDecsription = $request->file('description_image')->store('courses/description', 'public');

        $course = new Course;

        $course->category = $request->category;
        $course->target = $request->target;
        $course->main_image = '/storage/' . $imagePath;
        $course->name = $request->name;
        $course->length = $request->length;
        $course->employment = $request->employment ?? 'off';
        $course->portfolio = $request->portfolio;
        $course->description_image = '/storage/' . $imagePathDecsription;
        $course->intern = $request->intern;
        $course->advan_header = $request->advan_header;

        $course->advan1_title = $request->advan1_title;
        $course->advan1_text = $request->advan1_text;

        $course->advan2_title = $request->advan2_title;
        $course->advan2_text = $request->advan2_text;

        $course->advan3_title = $request->advan3_title;
        $course->advan3_text = $request->advan3_text;

        $course->advan4_title = $request->advan4_title;
        $course->advan4_text = $request->advan4_text;

        $course->price = $request->price;

        $course->save();

        $_SESSION['success'] = 'Добавлен курс';
        return redirect()->back();


    }

    public function course_card($id) {

        $course = Course::find($id);

        $this->vars['course'] = $course;

        return view('courses.card')->with($this->vars);

    }

    public function course_add_user_post(Request $request) {
        session_start();
        $user = User::where('email', $request->email)->first();

        $course_id = $request->id_course;

        $object = new UserCourse;

        $object->user_id = $user->id;
        $object->course_id = $course_id;
        $object->save();

        $_SESSION['success'] = 'Вы записаны';
        return redirect()->back();


    }

    public function profile_courses() {

        session_start();
        $user = $_SESSION['user'];

        $id = $user->id;

        $this_user = User::find($id);

        $courses = $this_user->courses;

        $this->vars['user'] = $this_user;
        $this->vars['courses'] = $courses;

        return view('courses.my')->with($this->vars);


    }

    public function course_inner($id) {

        session_start();

        $course = Course::find($id);

        $this->vars['course'] = $course;

        if (isset($_GET['stage'])) {
            $_SESSION['stage_id'] = $_GET['stage'];

        } else {

            $_SESSION['stage_id'] = 1;
        }


        return view('courses.inner')->with($this->vars);

    }
    public function admin_courses() {

        session_start();

        $_SESSION['course_id'] = 1;

        return redirect('admin/courses/1');
    }

    public function admin_courses_id($id) {

        session_start();

        $_SESSION['course_id'] = $id;

        $courses = Course::all();
        $course = Course::find($id);

        $this->vars['courses'] = $courses;
        $this->vars['course'] = $course;

        return view('admin.courses')->with($this->vars);
    }

    public function admin_stage_create($id) {
        $this->vars['course_id'] = $id;

        $course = Course::find($id);

        $this->vars['course_name'] = $course->name;

        return view('admin.stage')->with($this->vars);
    }

    public function admin_stage_create_post(Request $request) {

        session_start();
        $stage = new Stage;
        $stage->course_id = $request->course_id;
        $stage->name = $request->name;

        $stage->save();

        $_SESSION['success'] = "Этап создан";

        return redirect()->back();


    }



    public function admin_tab_create($id) {
        $this->vars['stage_id'] = $id;

        $stage = Stage::find($id);

        $this->vars['stage_name'] = $stage->name;

        return view('admin.tab')->with($this->vars);
    }

    public function admin_tab_create_post(Request $request) {

        // dd($request->all());

        session_start();


        $imagePath = $request->file('icon')->store('tabs', 'public');
        $videoPath = $request->file('breef_video')->store('tabs/videos', 'public');


        $tab = new Tab;
        $tab->stage_id = $request->stage_id;
        $tab->icon = '/storage/' . $imagePath;
        $tab->name = $request->name;
        $tab->breef_video = '/storage/' . $videoPath;

        $tab->save();

        $_SESSION['success'] = "Вкладка создана";

        return redirect()->back();


    }

    public function admin_task_create($id) {
        $this->vars['tab_id'] = $id;

        $tab = Tab::find($id);

        $this->vars['tab_name'] = $tab->name;

        return view('admin.task')->with($this->vars);

    }


    public function admin_task_create_post(Request $request) {

        // dd($request->all());

        session_start();


        $imagePath = $request->file('main_image')->store('tasks', 'public');

        $task = new Task;

        $task->tab_id = $request->tab_id;
        $task->name = $request->name;
        $task->main_image = '/storage/' . $imagePath;
        $task->mark = $request->mark;
        $task->difficulty = $request->difficulty;
        $task->text = $request->text;

        $task->save();




        $_SESSION['success'] = "Задача создана";

        return redirect()->back();


    }

    public function task_inner($id) {
        $task = Task::find($id);

        $this->vars['task'] = $task;

        return view('courses.task')->with($this->vars);
    }


    public function create_answer_post(Request $request) {
        // dd($request->all());

        session_start();

        $user = $_SESSION['user'];
        $user_id = $user->id;

        $answer = new Answer;

        $answer->user_id = $user_id;
        $answer->task_id = $request->task_id;
        $answer->text = $request->text;

        if($request->hasFile('file')) {

            $filePath = $request->file('file')->store('answers', 'public');
            $answer->file = '/storage/' . $filePath;
        }

        $answer->save();

        $_SESSION['success'] = 'Ответ записан';

        return redirect()->back();

    }

    public function admin_answers($id) {
        $task = Task::find($id);

        $this->vars['task'] = $task;

        return view('admin.answers')->with($this->vars);
    }

    public function mark_answer_post(Request $request) {

        session_start();
        $mark = new Mark;

        $mark->answer_id = $request->answer_id;
        $mark->mark = $request->mark;

        $mark->save();

        $_SESSION['answer_id'] = $request->answer_id;
        $_SESSION['success'] = 'Оценка записана';

        return redirect()->back();


    }

    public function all_courses() {
        if (isset($_GET['category'])) {

            $courses = Course::where('category', $_GET['category'])->get();

        } else {

            $courses = Course::all();
        }

        $this->vars['courses'] = $courses;

        return view('courses.all')->with($this->vars);
    }

    public function reviews() {
        session_start();

        $user = $_SESSION['user'];
        $user_id = $user->id;

        $this_user = User::find(1);

        $reviews = Review::all();

        $this->vars['reviews'] = $reviews;
        $this->vars['user'] = $this_user;

        return view('reviews')->with($this->vars);

    }

    public function review_add_post(Request $request) {
        session_start();

        $user = $_SESSION['user'];
        $user_id = $user->id;


        $review = new Review;

        $review->user_id = $user_id;
        $review->mark = $request->mark;
        $review->text = $request->text;

        $review->save();

        return redirect()->back();
    }

}
