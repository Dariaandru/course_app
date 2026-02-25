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
        <form class="profile--blocks" action="/admin/stage/create" method="POST">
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
                        <p class="font32 bold-b">Создать этап курса</p>
                    </div>
                </div>
                <div class="profile--data">
                    <div class="data--title">
                        <img src="/images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Общая информация</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">id курса</p>
                                <input name="course_id" readonly class="font16" value="{{$course_id}}" >
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Название курса</p>
                                <p class="font16">{{$course_name}}</p>

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Название этапа</p>
                                <input required name="name" placeholder="Первый этап">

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





















