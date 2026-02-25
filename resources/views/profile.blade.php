
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="profile">
    <div class="profile-page">
        <div class="profile--blocks">
            <div class="profile--title">
                <a href="/"><img src="./images_reg/logo.svg" alt=""></a>
                <a href="/profile/courses"><img src="./images_profile/photo.svg" alt=""></a>
            </div>
            <div class="profile--content">
                <div class="profile--title-block">
                    <img src="./images_profile/photo.svg" alt="">
                    <div class="title-block--text">
                        @if (isset($user->name))
                        <p class="font32 bold-b">{{$user->name}} {{$user->surname}}</p>
                        @endif
                        @if (isset($user->email))
                        <p class="font18 grey">{{$user->email}}</p>
                        @endif

                    </div>
                </div>
                <form class="profile--data" action="/profile-data" method="post">
                    @csrf
                    <div class="data--title">
                        <img src="./images_profile/data.svg" alt="">
                        <p class="font24 bold-b">Учетные данные</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="data--feeld">
                                <p class="font12 grey">Имя</p>
                                <input name="name" class="font16" value="@if (isset($user->name)) {{$user->name}} @endif">
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Фамилия</p>
                                <input name="surname" class="font16" value="@if (isset($user->surname)) {{$user->surname}} @endif">

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Дата рождения</p>
                                <input type="date" name="birthday" class="font16" value="{!! $user->birthday ?? '' !!}">


                            </div>
                            <div class="data--feeld_shift">
                                <div class="feeld_shift--text width100">
                                    <p class="font12 grey">Пол</p>
                                    <select class="font16" name="gender" id="">
                                        <option value="Женский" @if (isset($user->gender) && $user->gender=="Женский") selected @endif>Женский</option>
                                        <option value="Мужской" @if (isset($user->gender) && $user->gender=="Мужской") selected @endif>Мужской</option>
                                    </select>
                                </div>
                                <!-- <img src="./images/icons/shift-down.svg" alt=""> -->
                            </div>
                            <div class="phone_feeld">
                                <div class="phone_feeld--flag">
                                    <img src="./images/icons/flag.svg" alt="">
                                    <img src="./images/icons/shift-down.svg" alt="">
                                </div>
                                <div class="phone_feeld--feeld">
                                    <p class="font12 grey">Номер телефона</p>
                                    <input name="phone" class="font16" value="@if (isset($user->phone)) {{$user->phone}} @endif">

                                </div>
                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Адрес</p>
                                <input name="address" class="font16" value="@if (isset($user->address)) {{$user->address}} @endif">

                            </div>
                        </div>
                        <button class="data--button" type="submit">
                            <p class="font18 white bold-b">Сохранить</p>
                        </button>
                    </div>
                </form>
                <form class="profile--data" action="/profile-password" method="post"> <!-- password -->
                    @csrf
                    <div class="data--title">
                        <img src="./images_profile/password.svg" alt="">
                        <p class="font24 bold-b">Пароль</p>
                    </div>
                    <div class="data--feelds_button">
                        <div class="data--feelds">
                            <div class="password-feeld">
                                <input name="password" class="font16" placeholder="Текущий пароль">
                            </div>
                            <div class="password-feeld">
                                <input id="new_password" name="new_password" class="font16" placeholder="Новый пароль">
                            </div>
                            <div class="password-feeld">
                                <input id="confirm_password" name="confirm_password" class="font16" placeholder="Повторите пароль">
                            </div>
                        </div>
                        @if (isset($_SESSION['password']))
                        <p class="font24">{{$_SESSION['password']}}</p>
                        <?php unset($_SESSION['password']); ?>
                        @endif
                        <button id="form-btn" class="password_button" type="submit" disabled>
                            <p class="font18 bold-b">Сохранить</p>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <a href="/delete-account" align="center" class="font18 underlined">Удалить аккаунт</a>
    </div>





    <script>
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const formBtn = document.getElementById('form-btn');

    function updateButtonState() {
        if (newPassword.value == confirmPassword.value) {
            formBtn.style.backgroundColor = '#3D3BFF';
            formBtn.style.color = 'white';
            formBtn.disabled = false; // Разрешаем клик по кнопке
        } else {
            formBtn.style.backgroundColor = '#EBEBEB'; // Убираем лишнюю точку с запятой
            formBtn.style.color = '#838383';
            formBtn.disabled = true; // Запрещаем клик по кнопке
        }
    }

    newPassword.addEventListener('input', updateButtonState); // Обновляем состояние кнопки при изменении email
    confirmPassword.addEventListener('input', updateButtonState); // Обновляем состояние кнопки при изменении пароля
</script>




</body>
</html>
