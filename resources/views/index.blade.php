@extends('layout.main')

@section('content')
    <div class="all">
        <div class="page">
            <div class="header_block">
                <div class="header_block--header">
                    <div class="header_block--header--logo-button">
                        <img src="./images/logo.svg" alt="">
                        <div class="header_block--header--logo-button--button">
                            <img src="./images/catalog.svg" alt="">
                            <p>Каталог</p>
                        </div>
                    </div>
                    <div class="mobile-menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="header_block--header--nav_log">
                        <div class="header_block--header--nav_log--nav">
                            <p><a href="">Онлайн-обучение</a></p>
                            <p><a href="/courses">Курсы</a></p>
                            <p><a href="/reviews">Отзывы</a></p>
                            <p><a href="">О Start</a></p>
                        </div>
                        <p><a href="/login">Войти</a></p>
                    </div>
                </div>
                <div class="header_block--block">
                    <div class="header_block--block--text">
                        <p class="font48 white">
                            Обучайтесь <br>
                            на практике в Start
                        </p>
                        <div class="header_block--block--text--items">
                            <div class="header_block--block--text--items--item">
                                <p class="font14">
                                    Популярное
                                </p>
                            </div>
                            <a href="/courses?category=Программирование">

                                <div class="header_block--block--text--items--item">

                                    <p class="font14">
                                        Программирование
                                    </p>
                                </div>
                            </a>
                            <a href="/courses?category=Дизайн">

                                <div class="header_block--block--text--items--item">

                                    <p class="font14">
                                        Дизайн
                                    </p>
                                </div>
                            </a>

                            <a href="/courses?category=Аналитика">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Аналитика
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Маркетинг">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Маркетинг
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Управление">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Управление
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Финансы">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Финансы
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Кино и музыка">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Кино и музыка
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Маркетплейсы">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Маркетплейсы
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Инженерия">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Инженерия
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Психология">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Психология
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Здоровье">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Здоровье
                                </p>
                            </div>
                            </a>


                            <a href="/courses?category=Английский язык">

                            <div class="header_block--block--text--items--item">

                                <p class="font14">
                                    Английский язык
                                </p>
                            </div>
                            </a>

                            <div class="back-black header_block--block--text--items--item">

                                <p class="font14 white ">
                                    Помогите выбрать
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="header_block--block--img">
                        <div class="header_block--block--img--comment">
                            <p class="font14 white">
                                Курс ориентирован на практику. Преподаватели дают знания, необходимые специалисту в реальной работе.
                            </p>
                        </div>
                        <img src="./images/girl.png" alt="">

                    </div>
                </div>
            </div> <!-- end header-block  -->


            <div class="courses_block_button">
                <div class="courses_block_button--courses_block">
                    <div class="font48 bold courses_block_button--courses_block--title">
                        Более 700 программ для карьеры и жизни
                    </div>
                    <div class="courses_block_button--courses_block--cards_buttons">
                        <div class="courses_block_button--courses_block--cards_buttons--buttons">
                            <a href="/">

                                <div class="course--button back-black">
                                    <p class="white">Часто выбирают</p>
                                </div>
                            </a>
                            <a href="?target=it">

                                <div class="course--button">
                                    <p>Войти в IT с нуля</p>
                                </div>
                            </a>
                            <a href="?target=skill">

                                <div class="course--button">
                                    <p>Освоить навык</p>
                                </div>
                            </a>
                            <div class="course--button">
                                <p>Помогите выбрать</p>
                            </div>
                        </div>
                    </div>
                    <div class="courses_block_button--courses_block--cards white">

                        @foreach ($courses->slice(0, 12) as $index => $item)

                        <a href="/course/{{$item->id}}" class="@if ($index > 5) is_hidden @endif">
                            <!-- course -->
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course1 courses_block_button--courses_block--cards--card--label">
                                    <p class="font16">Профессия</p>
                                </div>
                                <div class="img-container">

                                    <img src="{{$item->main_image}}" alt="">
                                </div>
                                <div class="back-course1 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">{{$item->name}}</p>
                                    <p class="font16">{{$item->length}} @if($item->employment == 'on') - с трудоустройством @endif</p>
                                </div>
                            </div>
                        </a>

                        @endforeach

                        <!-- course -->
                        <!-- <a href="">
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course2 courses_block_button--courses_block--cards--card--label">
                                    Профессия
                                </div>
                                <img src="./images/courses/2.png" alt="">
                                <div class="back-course2 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">Бухгалтер</p>
                                    <p class="font16">6 месяцев - с трудоустройством</p>
                                </div>
                            </div>
                        </a> -->

                        <!-- <a href="">
                            course
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course3 courses_block_button--courses_block--cards--card--label">
                                    Профессия
                                </div>
                                <img src="./images/courses/3.png" alt="">
                                <div class="back-course3 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">Графический дизайнер</p>
                                    <p class="font16">12 месяцев - с трудоустройством</p>
                                </div>
                            </div>
                        </a> -->

                        <!-- <a href="">
                            course
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course4 courses_block_button--courses_block--cards--card--label">
                                    Профессия
                                </div>
                                <img src="./images/courses/4.png" alt="">
                                <div class="back-course4 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">3D-дженереалист</p>
                                    <p class="font16">13 месяцев - с трудоустройством</p>
                                </div>
                            </div>
                        </a> -->

                        <!-- <a href="">
                            course
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course5 courses_block_button--courses_block--cards--card--label">
                                    Профессия
                                </div>
                                <img src="./images/courses/5.png" alt="">
                                <div class="back-course5 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">Менеджер маркетплейсов</p>
                                    <p class="font16">7 месяцев - с трудоустройством</p>
                                </div>
                            </div>
                        </a> -->

                        <!-- <a href="">
                            course
                            <div class="courses_block_button--courses_block--cards--card">
                                <div class="back-course6 courses_block_button--courses_block--cards--card--label">
                                    Профессия
                                </div>
                                <img src="./images/courses/6.png" alt="">
                                <div class="back-course6 courses_block_button--courses_block--cards--card--text">
                                    <p class="font22">Нейросети: практический курс</p>
                                    <p class="font16">3 месяца</p>
                                </div>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div id="show-more" class="courses_block_button--button">
                    <p class="font18 white">Ещё 6 программ</p>
                    <img src="./images/icons/shifts.svg" alt="">
                </div>
            </div> <!-- end courses_block_button -->

            <div class="responses_block">
                <div class="font36 bold responses_block--title">
                    Отзывы студентов
                </div>
                <div class="responses_block--carousel">
                    <div class="responses_block--carousel--cards">
                        <!-- card -->
                        <div class="responses_block--carousel--cards--card">
                            <p class="font14">
                                Платформа предлагает широкий выбор курсов на разные темы. Я изучал маркетинг и нашел много полезной информации. Однако иногда мне не хватало обратной связи от преподавателей. В целом, я остался доволен и планирую пройти еще несколько курсов.
                            </p>
                            <div class="responses_block--carousel--cards--card--stars">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                            </div>
                        </div>


                        <!-- card center -->
                        <div class="responses_block--carousel--cards--card_center">
                            <p class="font18">
                                Прекрасная платформа для самообразования! Удобный интерфейс, возможность учиться в своем темпе и доступ к материалам в любое время. Я прошла курс по графическому дизайну и теперь чувствую себя уверенно в своих навыках. Спасибо команде за качественный контент!
                            </p>
                            <div class="responses_block--carousel--cards--card_center--stars">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                            </div>
                        </div>


                        <!-- card -->
                        <div class="responses_block--carousel--cards--card">
                            <p class="font14">
                                Курс был интересным, но некоторые видео были слишком длинными и утомительными. Я бы предпочел более короткие и концентрированные уроки. Тем не менее, информация была полезной, и я узнал много нового.
                            </p>
                            <div class="responses_block--carousel--cards--card--stars">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                                <img src="./images/icons/star.svg" alt="">
                            </div>
                        </div>

                    </div>
                    <div class="responses_block--carousel--shifts">
                        <div class="responses_block--carousel--shifts--shift">
                            <img src="./images/icons/shift-left.svg" alt="">
                        </div>
                        <div class="responses_block--carousel--shifts--shift">
                            <img class="rotate" src="./images/icons/shift-left.svg" alt="">
                        </div>
                    </div>
                </div>
            </div> <!-- end responses_block -->

            <div class="select_block">
                <img src="./images/img-text.svg" alt="" style="width: 100%">
                <div class="select_block--button">
                    <p class="white bold font25">Выбрать курс</p>
                </div>
            </div>

        </div> <!-- end page -->


    <script>
        const courseBtn = document.getElementById('show-more')
        console.log(courseBtn)
        const courses = document.querySelectorAll('.courses_block_button--courses_block--cards a.is_hidden')

        courseBtn.addEventListener('click', () => {
            courses.forEach((item,index)=>{
                item.classList.remove('is_hidden')
            })

            courseBtn.classList.add('is_hidden')
        })
    </script>

@endsection
