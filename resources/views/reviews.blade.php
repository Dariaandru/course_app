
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
                <a href="/courses">Курсы</a>
            </div>
            <div class="profile--content" style="align-items: end;">
                <div class="profile--title-block">
                    <img src="/images_profile/photo.svg" alt="">
                    <div class="title-block--text">
                        <p class="font32 bold-b">Отзывы</p>
                        <p class="font16">Написать отзыв</p>
                    </div>
                </div>
                <div class="profile--data">
                    <div class="data--title">
                        <img src="/images_profile/data.svg" alt="">

                    </div>
                    <form class="data--feelds_button" action="/review-add" method="post">
                        @csrf
                        <div class="data--feelds">

                            <div class="data--feeld">
                                <p class="font12 grey">Оценить (максимум 5)</p>
                                <input name="mark" type="number" class="font16" min="0" max="5">

                            </div>
                            <div class="data--feeld">
                                <p class="font12 grey">Текст</p>
                                <textarea required name="text" class="font16" placeholder="" @if ($user->review) value="{{$user->review->text}}" @endif></textarea>

                            </div>
                        </div>
                        @if (isset($_SESSION['success']))
                        <p>{{$_SESSION['success']}}</p>
                        <?php unset($_SESSION['success']);
                        ?>
                        @endif
                        <button class="data--button" type="submit" >
                            <p class="font18 white bold-b">Сохранить</p>
                        </button>

                    </form>


                </div>
                @foreach ($reviews as $review)
                <div class="profile--data">
                    <div class="data--title">
                        <img src="/images_profile/data.svg" alt="">
                        <p class="font24 bold-b">{{$review->user->name}} {{$review->user->surname}}</p>
                    </div>

                        <div class="data--feelds_button">

                            <div class="data--feelds">
                                <div class="data--feeld">
                                    <p class="font12 grey">Текст</p>
                                    <p class="font16">{{$review->text}}</p>
                                </div>

                                <div class="responses_block--carousel--cards--card_center--stars">
                                    @for ($i=0; $i < $review->mark; $i++)
                                    <img src="./images/icons/star.svg" alt="">
                                    @endfor
                                </div>
                            </div>

                        </div>

                </div>
                @endforeach
            </div>

    </div>





</body>
</html>





















