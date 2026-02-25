<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учитель</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="open_course">
    <div class="open_course--page">
        <div class="teacher_buttons">
            <div class="sidebar_button">
                <div class="open_course--sidebar">
                    <div class="button_back">
                        <a href="/admin">

                            <div class="button_back--shift">
                                <img src="/images_open_course/shift_left.svg" alt="">
                            </div>
                        </a>
                        <p class="font14">Назад</p>
                    </div>
                    <div class="sidebar--card">
                        <div class="sidebar--title">
                            <p class="font16 bold">Мои курсы</p>

                        </div>
                        <div class="sidebar--items">

                            @foreach ($courses as $item)
                            <a href="/admin/courses/{{$item->id}}">

                                <div class="sidebar--item @if ($_SESSION['course_id'] == $item->id) select @endif">
                                    <div class="reduct">
                                        <p class="font14">{{$item->name}}</p>
                                        <img class="small" src="/images_teacher/reduct.svg" alt="">
                                    </div>
                                    <div class="reduct_stars">
                                        <div class="stars">
                                            <img class="small" src="/images_open_course/star.svg" alt="">
                                            <p class="font10">{{$item->totalMark()}}</p>
                                        </div>

                                    </div>
                                </div>
                            </a>
                            @endforeach

                        </div>
                    </div>
                </div> <!-- end sidebar -->
                <a href="/admin">
                    <div class="teach_button">
                        <img src="/images_teacher/plus.svg" alt="">
                        <p class="font20 white">Создать курс</p>
                    </div>
                </a>
            </div>
            <a href="/admin/courses/{{$_SESSION['course_id']}}/stage">

                <div class="buttons_block">
                    <div class="teach_button">
                        <img src="/images_teacher/plus.svg" alt="">
                        <p class="font20 white">Создать этап</p>
                    </div>
                </div>
            </a>
        </div> <!-- end teach buttons -->

        <div class="course_button width100">
            @yield('content')

        </div>
    </div>
</body>
</html>
