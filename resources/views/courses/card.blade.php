@extends('layout.main')

@section('content')
<?php session_start(); ?>
    <div class="about_page">
        <div class="big-page">
            <div class="page-narrow">

                <div class="block1">
                    <div class="title">
                        <a href="/"><p class="font24">Start</p></a>
                        <p class="font16">Образовательная платформа</p>
                    </div>
                    <div class="block1--card">
                        <div class="card--text_img">
                            <div class="card--text_button">
                                <div class="text_button--text">
                                    <p class="font16 blue">Востребованная профессия за {{$course->length}}</p>
                                    <p class="font48 bold">Профессия {{$course->name}}</p>
                                </div>
                                <div class="button">
                                    <p class="font14 white">Записаться на курс</p>
                                </div>
                            </div>
                            <div class="main-img-container">
                                <img src="{{$course->main_image}}" alt="">
                            </div>

                        </div>
                        <div class="block1--items">
                            <div class="block1--item">
                                <p class="font19 bold">★ {{$course->averageRating()}} из 5</p>
                                <p class="font14 blue bold">рейтинг курса на основе {{$course->marksQuantity()}} оценок</p>
                            </div>

                            <div class="block1--item">
                                <p class="font19 bold">Возможность стажировки в компаниях-партнёрах</p>
                                <p class="font14 blue bold">уже через {{$course->intern}}</p>
                            </div>

                            <div class="block1--item">
                                <p class="font19 bold">Сильное портфолио после обучения</p>
                                <p class="font14 blue bold">{{$course->portfolio}}</p>
                            </div>

                            @if ($course->employment == 'on')
                            <div class="block1--item">
                                <p class="font19 bold">Трудоустройство</p>
                                <p class="font14 blue bold">Поможем найти работу — или вернём деньги. <span class="underlined">Подробности</span></p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div> <!-- end block1 -->

                <div class="block2 bold">
                    <p class="font48">{{$course->advan_header}}</p>
                    <div class="block2--cards_img">
                        <div class="block2--cards">
                            <div class="block2--card">
                                <p class="font19">{{$course->advan1_title}}</p>
                                <p class="font14 blue">{{$course->advan1_text}}</p>
                            </div>

                            <div class="block2--card">
                                <p class="font19">{{$course->advan2_title}}</p>
                                <p class="font14 blue">{{$course->advan2_text}}</p>
                            </div>

                            <div class="block2--card">
                                <p class="font19">{{$course->advan3_title}}</p>
                                <p class="font14 blue">{{$course->advan3_text}}</p>
                            </div>

                            <div class="block2--card">
                                <p class="font19">{{$course->advan4_title}}</p>
                                <p class="font14 blue">{{$course->advan4_text}}</p>
                            </div>
                        </div>

                        <div class="description-img-container">

                            <img src="{{$course->description_image}}" alt="">
                        </div>
                    </div>
                </div> <!-- end block2 -->

                <div class="learn_block">
                    <p class="font48 bold">Особенности обучения</p>
                    <div class="learn_block--cards">
                        <div class="learn_block--card">
                            <div class="learn_block--card--text">
                                <p class="font18 bold"> Обучающие вебинары</p>
                                <p class="font14 blue">На которых вы в прямом эфире, более подробно разберёте многие темы курса и домашние задания, а ещё — сможете задать любые вопросы по курсу.</p>
                            </div>
                            <img src="/images_about/icons/learn/1.svg" alt="">
                        </div>

                        <div class="learn_block--card">
                            <div class="learn_block--card--text">
                                <p class="font18 bold">  Индивидуальные консультации</p>
                                <p class="font14 blue"> Сможете лично с экспертом проработать сложные для вас темы, задать любые вопросы и потренируетесь проходить собеседования.</p>
                            </div>
                            <img src="/images_about/icons/learn/2.svg" alt="">
                        </div>

                        <div class="learn_block--card">
                            <div class="learn_block--card--text">
                                <p class="font18 bold">  Чат с экспертом и координатором</p>
                                <p class="font14 blue"> Будете общаться с другими студентами, задавать вопросы эксперту и получать помощь от координатора быстрее всех.</p>
                            </div>
                            <img src="/images_about/icons/learn/3.svg" alt="">
                        </div>

                        <div class="learn_block--card">
                            <div class="learn_block--card--text">
                                <p class="font18 bold">  Дополнительные навыки для быстрого карьерного роста</p>
                                <p class="font14 blue"> Помимо основной профессии, изучите архитектуру ПО. Освоите навыки, которые помогут вам быстрее вырасти в лидера команды разработчиков.</p>
                            </div>
                            <img src="/images_about/icons/learn/4.svg" alt="">
                        </div>
                    </div>
                </div> <!-- end learn_block -->

                <div class="command_block">
                    <p class="font48 bold-b">Командная практика</p>
                    <div class="command_block--cards">
                        <div class="command_block--img_items">
                            <img src="/images_about/command.png" alt="">
                            <div class="command_block--items">
                                <div class="command_block--item">
                                    <p class="font14 blue">Под руководством тимлида</p>
                                </div>

                                <div class="command_block--item">
                                    <p class="font14 blue">Работа в команде</p>
                                </div>

                                <div class="command_block--item">
                                    <p class="font14 blue">Опыт реальной работы</p>
                                </div>

                                <div class="command_block--item">
                                    <p class="font14 blue">Сложный кейс в портфолио</p>
                                </div>
                            </div>
                        </div>
                        <div class="command_block--blue_card">
                            <p class="font22 white bold">Вы объединитесь с другими студентами и разработаете собственный аналог «Яндекс Маркета». Работать будете в реальных условиях — под руководством тимлида, с дедлайнами.</p>
                            <img src="/images_about/computer.png" alt="">
                        </div>
                    </div>
                </div> <!-- end command_block-->
            </div> <!-- end narrow -->

            <div class="price_block">
                <div class="price_block--container">
                    <div class="price_block--left">
                        <div class="left--title">
                            <p class="font32 bold-b">Стоимость курса</p>
                            <!-- <div class="left--title--text font12">
                                <p>Старт курсов: 29 января</p>
                                <p>Осталось: 7 мест</p>
                            </div> -->
                        </div>
                        <div class="left--card">
                            <!-- <div class="discount">
                                <img src="/images_about/percent.png" alt="">
                                <p class="font14 bold white">Скидка действует 1 день 11:06:12</p>
                            </div> -->
                            <div class="left--card--content">
                                <div class="left--card--content--text">
                                    <div class="left--card--prices">
                                        <!-- <p class="font18 bold grey">11 563 ₽/мес</p> -->
                                        <p class="font32 bold">{{$course->price}} ₽/мес</p>
                                    </div>
                                    <div class="left--card--description font14">
                                        <p>В рассрочку на 34 месяца</p>
                                        <p>Первый платёж через 3 месяца</p>
                                    </div>
                                </div>
                                <!-- <div class="number">
                                    <p class="font14 white">-60%</p>
                                </div> -->
                            </div>
                        </div>
                        @if ($course->employment == 'on')
                        <p class="font14">Поможем найти работу или вернём деньги</p>
                        @endif
                    </div>

                    <form class="price_block--right" action="/course/add_user" method="post">
                        @csrf
                        <p class="font32 bold-b">Записаться на курс</p>
                        <div class="right--form">

                            <div class="right--form--feelds grey font16">

                                <div class="right--form--feeld">
                                    <input name="email" placeholder="Электронная почта">
                                    <input type="hidden" name="id_course" value="{{$course->id}}">
                                </div>
                            </div>
                        </div>

                        <div class="right--button_text">
                            @if (isset($_SESSION['success']))
                            <p>{{$_SESSION['success']}}</p>
                            <?php unset($_SESSION['success']); ?>
                            @endif
                            <button type="sumbit" class="right--button">
                                <p class="font19 white bold">Записаться</p>
                            </button>
                            <p class="font12 grey">
                                Нажимая на кнопку, я соглашаюсь на 
                                <span class="underlined">обработку персональных данных</span>, 
                                <span class="underlined">с правилами пользования Платформой</span> и 
                                <span class="underlined">публичной офертой</span>, правилами акций 
                                <span class="underlined">«Поможем найти работу или вернем деньги»</span> и 
                                <span class="underlined">«Учись сейчас — плати потом»</span>
                            </p>
                        </div>
                    </form>
                </div>
            </div>


        </div> <!-- end page -->

@endsection
