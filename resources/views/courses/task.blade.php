<?php session_start(); ?>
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
        <form class="profile--blocks" action="/create-answer" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="profile--title">
                <a href="/"><img src="/images_reg/logo.svg" alt=""></a>
                <a href="/profile/courses">Курсы</a>
            </div>
            <div class="profile--content" style="align-items: end;">
                <div class="profile--title-block">
                    <img src="{{$task->main_image}}" alt="">
                    <div class="title-block--text">
                        <p class="font32 bold-b">Задача</p>
                        <p class="font16">{{$task->text}}</p>
                    </div>
                </div>
                <div class="profile--data">
                    <div class="data--title">
                        <img src="/images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Ответить на задачу</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">id задачи</p>
                                <input name="task_id" readonly class="font16" value="{{$task->id}}" >
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Название задачи</p>
                                <p class="font16">{{$task->name}}</p>

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Ответ</p>
                                <textarea required name="text" class="font16" ></textarea>

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Ответ текстовый файл (необязательно)</p>
                                <input type="file" name="file" id="file" accept="text/*">


                            </div>
                        </div>

                    </div>
                </div>

                @if (isset($_SESSION['success']))
                <p class="font18" >{{$_SESSION['success']}}</p>
                <?php unset($_SESSION['success']); ?>
                @endif
                <button class="data--button" type="submit">
                    <p class="font18 white bold-b">Сохранить</p>
                </button>

            </div>
        </form>

    </div>





</body>
</html>





















