@extends('layout.main')

@section('content')
    <div class="all">
        <div class="page">
            <div class="header_block" style="height: fit-content;
    padding-bottom: 50px;">
                <div class="header_block--header">
                    <div class="header_block--header--logo-button">
                        <a href="/"><img src="./images/logo.svg" alt=""></a>
                        <div class="header_block--header--logo-button--button">
                            <img src="/images/catalog.svg" alt="">
                            <p>Каталог</p>
                        </div>
                    </div>
                    <div class="header_block--header--nav_log">
                        <div class="header_block--header--nav_log--nav">
                            <p><a href="">Онлайн обучение</a></p>
                            <p><a href="/reviews">Отзывы</a></p>
                            <p><a href="">О Start</a></p>
                        </div>
                        <p><a href="/login">Войти</a></p>
                    </div>
                </div>

            </div> <!-- end header-block  -->


            <div class="courses_block_button">
                <div class="courses_block_button--courses_block">
                    <div class="font48 bold courses_block_button--courses_block--title">
                        Все курсы
                    </div>

                    <div class="courses_block_button--courses_block--cards white">

                        @foreach ($courses as $item)

                        <a href="/course/{{$item->id}}" class="">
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

                    </div>
                </div>

            </div> <!-- end courses_block_button -->


        </div> <!-- end page -->


@endsection
