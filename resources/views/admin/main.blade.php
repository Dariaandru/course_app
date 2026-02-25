<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Main</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="profile">
    <div class="profile-page">
        <form class="profile--blocks" action="/admin/courses/create" method="POST" enctype="multipart/form-data" >
            @csrf
            <div class="profile--title">
                <a href="/"><img src="./images_reg/logo.svg" alt=""></a>
                <a href="/admin/courses">Курсы</a>
                <a href="/admin/courses/views">Карточки курсов</a>
            </div>
            <div class="profile--content" style="align-items: end;">
                <div class="profile--title-block">
                    <img src="./images_profile/photo.svg" alt="">
                    <div class="title-block--text">
                        <p class="font32 bold-b">Создать карточку курса</p>
                    </div>
                </div>
                <div class="profile--data">
                    <div class="data--title">
                        <img src="./images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Общая информация</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">Длина курса</p>
                                <input required name="length" class="font16" value="" placeholder="10 месяцев с нуля">
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Название курса</p>
                                <input required name="name" class="font16" placeholder="Профессия Python-разработчик">

                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Картинка на главной</p>
                                <input required type="file" name="main_image" id="main_image" accept="image/*">

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Возможность стажировки</p>
                                <input required name="intern" class="font16" placeholder="через 6 месяцев">

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Портфолио</p>
                                <textarea required name="portfolio" class="font16" placeholder="Создадите чат-бот, крупный маркетплейс, соцсеть и ещё 3 сервиса"></textarea>

                            </div>
                            <div class="data--feeld checkbox-feeld">
                                <label for="employment" class="font12 grey">Трудоустройство</label>
                                <input id="employment" type="checkbox" name="employment" class="font16">

                            </div>
                        </div>

                    </div>
                </div>

                <div class="profile--data">
                    <div class="data--title">
                        <img src="./images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Дополнительная информация</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld_shift">
                                <div class="feeld_shift--text width100">
                                    <p class="font12 grey">Категория</p>
                                    <select class="font16" name="category" id="">
                                        <option value="Программирование">Программирование</option>
                                        <option value="Дизайн">Дизайн</option>
                                        <option value="Аналитика">Аналитика</option>
                                        <option value="Маркетинг">Маркетинг</option>
                                        <option value="Управление">Управление</option>
                                        <option value="Финансы">Финансы</option>
                                        <option value="Финансы">Финансы</option>
                                        <option value="Кино и музыка">Кино и музыка</option>
                                        <option value="Маркетплейсы">Маркетплейсы</option>
                                        <option value="Инженерия">Инженерия</option>
                                        <option value="Психология">Психология</option>
                                        <option value="Здоровье">Здоровье</option>
                                        <option value="Английский язык">Английский язык</option>

                                    </select>
                                </div>
                                <!-- <img src="./images/icons/shift-down.svg" alt=""> -->
                            </div>
                            <div class="data--feeld_shift">
                                <div class="feeld_shift--text width100">
                                    <p class="font12 grey">Цель</p>
                                    <select class="font16" name="target" id="">
                                        <option value="Войти в IT с нуля">Войти в IT с нуля</option>
                                        <option value="Освоить навык">Освоить навык</option>
                                    </select>
                                </div>
                                <!-- <img src="./images/icons/shift-down.svg" alt=""> -->
                            </div>
                            <div class="data--feeld file-feeld">
                                <p class="font12 grey">Картинка на странице описания</p>
                                <input required type="file" name="description_image" accept="image/*"/>

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Цена</p>
                                <input required type="number" name="price" class="font16" placeholder="14000">

                            </div>
                        </div>

                    </div>
                </div>

                <div class="profile--data">
                    <div class="data--title">
                        <img src="./images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Преимущества</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">Заголовок блока</p>
                                <input required name="advan_header" class="font16" value="" placeholder="Python — востребованный язык, который просто освоить новичку">
                            </div>
                        <p class="font24 bold-b">Преимущество 1</p>

                            <div class="data--feeld">
                                <p class="font12 grey">Заголовок</p>
                                <input required name="advan1_title" class="font16" value="" placeholder="Самый популярный в мире">
                            </div>

                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <textarea required name="advan1_text" class="font16" placeholder="Python занимает 1-е место в рейтинге популярности языков программирования TIOBE."></textarea>

                            </div>

                        <p class="font24 bold-b">Преимущество 2</p>

                            <div class="data--feeld">
                                <p class="font12 grey">Заголовок</p>
                                <input required name="advan2_title" class="font16" value="" placeholder="Самый популярный в мире">
                            </div>

                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <textarea required name="advan2_text" class="font16" placeholder="Python занимает 1-е место в рейтинге популярности языков программирования TIOBE."></textarea>

                            </div>


                        <p class="font24 bold-b">Преимущество 3</p>

                            <div class="data--feeld">
                                <p class="font12 grey">Заголовок</p>
                                <input required name="advan3_title" class="font16" value="" placeholder="Самый популярный в мире">
                            </div>

                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <textarea required name="advan3_text" class="font16" placeholder="Python занимает 1-е место в рейтинге популярности языков программирования TIOBE."></textarea>

                            </div>

                        <p class="font24 bold-b">Преимущество 4</p>

                            <div class="data--feeld">
                                <p class="font12 grey">Заголовок</p>
                                <input required name="advan4_title" class="font16" value="" placeholder="Самый популярный в мире">
                            </div>

                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <textarea required name="advan4_text" class="font16" placeholder="Python занимает 1-е место в рейтинге популярности языков программирования TIOBE."></textarea>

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





















