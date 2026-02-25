<?php session_start() ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="reg">


            <form class="reg_form" action="/login" method="post">
                @csrf
            <div class="reg_title">
                <a href="index.html"><img src="./images_reg/logo.svg" alt=""></a>
                <p class="font32 bold">Вход в профиль</p>
            </div>
            <div class="form_content">
                <div class="log_content">
                    <div class="log_feelds">
                        <div class="reg_email">
                            <input required id="email" name="email" class="font19 grey" placeholder="Электронная почта">
                        </div>
                        <div class="reg_email">
                            <input required id="password" name="password" class="font19 grey" placeholder="Пароль">
                        </div>
                    </div>
                    <p class="font19">Не помню пароль</p>
                    @if (isset($_SESSION['error']))
                <p class="font19">{{$_SESSION['error']}}</p>
                <?php unset($_SESSION['error']);  ?>
                @endif
                </div>
                <div class="log_buttons">
                    <button id="form_btn" class="reg_button" type="submit" disabled>
                        <p class="font27 bold-b">Войти</p>
                    </button>
                    <a href="/register">
                        <div class="log_button">
                            <p class="font27 bold-b">Создать профиль</p>
                        </div>
                    </a>
                </div>
                <div class="reg_or">
                    <p class="font19 grey">Войти с помощью</p>
                    <div class="reg_socials">
                        <img src="./images_reg/google.svg" alt="">
                        <img src="./images_reg/vk.svg" alt="">
                    </div>
                </div>

            </div>
        </form>

        <script>
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const formBtn = document.getElementById('form_btn');

    function updateButtonState() {
        if (email.value.includes('@') && password.value.length > 6) {
            formBtn.style.backgroundColor = '#3D3BFF';
            formBtn.style.color = 'white';
            formBtn.disabled = false;
        } else {
            formBtn.style.backgroundColor = '#EBEBEB'; // Убираем лишнюю точку с запятой
            formBtn.style.color = '#838383';
            formBtn.disabled = true;          // Убираем лишнюю точку с запятой
        }
    }

    email.addEventListener('input', updateButtonState); // Обновляем состояние кнопки при изменении любого поля
    password.addEventListener('input', updateButtonState); // Обновляем состояние кнопки при изменении любого поля
</script>

</body>
</html>
