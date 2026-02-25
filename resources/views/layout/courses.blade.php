<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$course->name}}</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="open_course">
    <div class="open_course--page">
        <div class="open_course--sidebar">
            <div class="button_back">
                <a href="/profile/courses">

                    <div class="button_back--shift">
                        <img src="/images_open_course/shift_left.svg" alt="">
                    </div>
                </a>
                <p class="font14">Назад</p>
            </div>
            <div class="sidebar--card">
                <div class="sidebar--title">
                    <p class="font16 bold">{{$course->name}}</p>
                    <div class="sidebar--label">
                        <p class="font10">До завершения курса</p>
                        <div class="stars">
                            <img class="big" src="/images_open_course/star.svg" alt="">
                            <p class="font14 bold">{{$course->totalMark() - $course->myMark()}}</p>
                        </div>
                    </div>
                </div>
                <div class="sidebar--items">
                    <!-- ------- -->
                    @foreach ($course->stages as $stage)
                    <a href="/course/my/{{$course->id}}?stage={{$stage->id}}">

                        <div class="sidebar--item @if ($_SESSION['stage_id'] == $stage->id) select @endif">
                            <p class="font14">{{$stage->name}}</p>
                            <div class="stars">
                                <img class="small" src="/images_open_course/star.svg" alt="">
                                <p class="font10">{{$stage->myMark()}} / {{$stage->totalMark()}}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                    <!-- ------ -->

                </div>
            </div>
        </div> <!-- end sidebar -->
        @yield('content')
    </div>
</body>
</html>
