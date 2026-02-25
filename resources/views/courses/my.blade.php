<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="profile_courses">
    <div class="profile_courses--page">
        <div class="profile_courses--blocks">
            <div class="profile_courses--greeting">
                <div class="profile_courses--title">
                    <img src="/images_profile_courses/logo.svg" alt="">
                    <div class="profile_courses--title--nav">
                        <div class="button_main">
                            <a href="/"><p class="font14">Главная</p></a>
                        </div>
                        <img src="/images_profile_courses/bell.svg" alt="">

                        <a href="/profile">
                            <div class="profile-letter">
                                <p class="font20 white bold-b">{!!preg_split('//u', $user->name, -1, PREG_SPLIT_NO_EMPTY)[0]!!}</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="greeting--text_img">
                    <div class="greeting--text_buttons">
                        <p class="font48 bold">{{$user->name}}, добрый день!</p>
                        <p class="font18">Советуем пройти вводный курс: узнайте, как пользоваться платформой, куда отправлять практические работы и где общаться с куратором</p>
                        <div class="greeting--buttons">
                            <a href="/starting">

                                <div class="greeting--button blue-back">
                                    <p class="font16 white bold">Начать</p>
                                </div>
                            </a>
                            <a href="/learning">

                                <div class="greeting--button">
                                    <p class="font16">Как учиться?</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <img src="/images_profile_courses/book.svg" alt="">
                </div>
            </div>
            <div class="courses">
                <p class="font24 bold-b">Ваши курсы</p>
                <div class="courses--cards" style="overflow-x: scroll;">
                    @foreach ($courses as $item)
                    <a href="/course/my/{{$item->id}}">
                        <div class="courses--card">
                            <div class="courses--card--title">
                                <p class="font18 bold">{{$item->name}}</p>
                                <div class="image-my-container">

                                    <img src="{{$item->main_image}}" alt="">
                                </div>
                            </div>
                            <p class="font14">{{$item->calctaskQuantity()}} задач</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
        <p class="font14">2025/ Start. Все права защищены</p>
    </div>
</body>
</html>
