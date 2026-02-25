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
        <form class="profile--blocks" action="/admin/task/create" method="POST" enctype="multipart/form-data">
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
                        <p class="font32 bold-b">Создать задачу вкладки</p>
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
                                <p class="font12 grey">id вкладки</p>
                                <input name="tab_id" readonly class="font16" value="{{$tab_id}}" >
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Название вкладки</p>
                                <p class="font16">{{$tab_name}}</p>

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Название задачи</p>
                                <input required name="name" placeholder="Ответы на вопросы">

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Картинка задачи</p>
                                <input type="file" required name="main_image" id="main_image" accept="image/*">

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Текст задачи</p>
                                <textarea required name="text" class="font16" placeholder="Задать вопросы по пройденой теме"></textarea>

                            </div>
                            <div class="data--feeld_shift">
                                <div class="feeld_shift--text width100">
                                    <p class="font12 grey">Сложность</p>
                                    <select class="font16" name="difficulty" id="">
                                        <option value="Легкая">Легкая</option>
                                        <option value="Средняя">Средняя</option>
                                        <option value="Сложная">Сложная</option>
                                    </select>
                                </div>

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Оценка</p>
                                <input type="number" required name="mark" placeholder="120">

                            </div>

                        </div>

                    </div>
                </div>

                @if (isset($_SESSION['success']))
                <p class="font18" >{{$_SESSION['success']}}</p>
                <?php unset($_SESSION['success']); ?>
                @endif
                <div class="space-bet width100">
                    <a href="/admin/courses/{{$_SESSION['course_id']}}">Назад</a>
                    <button class="data--button" type="submit">
                        <p class="font18 white bold-b">Сохранить</p>
                    </button>
                </div>

            </div>
        </form>

    </div>





</body>
</html>





















