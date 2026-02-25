<?php session_start();  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Main</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="profile">
    <div class="profile-page">
        <div class="profile--blocks" action="/admin/courses/create" method="POST" enctype="multipart/form-data" >
            @csrf
            <div class="profile--title">
                <a href="/"><img src="/images_reg/logo.svg" alt=""></a>
                <a href="/admin/courses">Курсы</a>
                <a href="/admin/courses/views">Карточки курсов</a>
            </div>
            <div class="profile--content" style="align-items: end;">
                <div class="profile--title-block">
                    <img src="/images_profile/photo.svg" alt="">
                    <div class="title-block--text">
                        <p class="font32 bold-b">Ответы на задачу</p>
                        <p class="font22">{{$task->name}}</p>
                        <p class="font16">{{$task->text}}</p>
                    </div>
                </div>
                @foreach ($task->answers as $answer)
                <div class="profile--data">
                    <div class="data--title">
                        <img src="/images_profile/data.svg" alt="">
                        <p class="font24 bold-b">{{$answer->user->name}}</p>
                    </div>
                    <form class="data--feelds_button" action="/answer-mark" method="post">
                        @csrf
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <p class="font16">{{$answer->text}}</p>
                            </div>
                            @if ($answer->file)
                            <div class="data--feeld">
                                <p class="font12 grey">Файл</p>
                                <a href="{{$answer->file}}" target="_blank" class="font16 blue">Просмотр</a>
                                <a href="{{$answer->file}}" download="{{$answer->file}}" target="_blank" class="font16 darkgrey">Скачать</a>
                            </div>
                            @endif
                            <div class="data--feeld">
                                <p class="font12 grey">Оценить (максимум {{$task->mark}})</p>
                                <input name="mark" type="number" class="font16" min="0" max="{{$task->mark}} " @if ($answer->mark) value="{{$answer->mark->mark}}" readonly @endif>
                                <input name="answer_id" type="hidden"  value="{{$answer->id}}" >

                            </div>
                        </div>
                        @if (isset($_SESSION['success']) && $_SESSION['answer_id'] == $answer->id)
                        <p>{{$_SESSION['success']}}</p>
                        <?php unset($_SESSION['success']);
                                unset($_SESSION['answer_id']); ?>
                        @endif
                        <button class="data--button @if ($answer->mark) bg-grey @endif" type="submit" @if ($answer->mark) disabled @endif>
                            <p class="font18 white bold-b">Сохранить</p>
                        </button>

                    </form>
                </div>
                @endforeach


            </div>
        </div>

    </div>





</body>
</html>





















