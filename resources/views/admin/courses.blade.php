@extends('layout.admin')

@section('content')
            <div class="open_course--content">
                @if (isset($course))
                @foreach ($course->stages as $stage)
                <div class="stage">

                    <div class="vkladka">
                        <div class="reduct">
                            <p class="font25 bold-b">{{$stage->name}}</p>
                            <img src="/images_teacher/reduct.svg" alt="">
                        </div>
                        <img class="big" src="/images_about/icons/shift_down.svg" alt="">
                    </div>
                    <a class="create-btn" href="/admin/stages/{{$stage->id}}/tab">

                        <div class="teach_button">
                            <img src="/images_teacher/plus.svg" alt="">
                            <p class="font20 white">Создать вкладку</p>
                        </div>
                    </a>
                    <div class="open_course--blocks">
                        @foreach ($stage->tabs as $tab)
                        <div class="padding open tab">
                            <div class="open_course--block">
                                <div class="block--text">
                                    <div class="reduct">
                                        <div class="stars">
                                            <img src="/images_open_course/star.svg" alt="">
                                            <p class="font14">480<span class="grey">/{{$tab->totalMark()}}</span></p>
                                        </div>
                                        <!-- <img class="small" src="/images_teacher/reduct.svg" alt=""> -->
                                    </div>
                                    <div class="reduct">
                                        <p class="font14 bold">{{$tab->name}}</p>
                                        <!-- <img class="small" src="/images_teacher/reduct.svg" alt=""> -->
                                    </div>
                                </div>
                                <div class="reduct icon">
                                    <div class="icon-container">

                                        <img src="{{$tab->icon}}" alt="">
                                    </div>
                                    <img class="fit" src="/images_teacher/reduct.svg" alt="">
                                </div>

                            </div>
                            <div class="gap-button">

                                <a href="/admin/tabs/{{$tab->id}}/task">

                                    <div class="teach_button">
                                        <img src="/images_teacher/task.svg" alt="">
                                        <p class="font20 white">Создать задачу</p>
                                    </div>
                                </a>
                                <div class="teach_button">
                                    <img src="/images_teacher/video.svg" alt="">
                                    <p class="font20 white">Добавить видео</p>
                                </div>
                            </div>
                            <div class="block--items">
                                <div class="block--video">
                                    <div class="reduct">
                                        <p class="font14 bold">Бриф</p>
                                        <!-- <img class="small" src="/images_teacher/reduct.svg" alt=""> -->
                                    </div>
                                    <div class="video-container">

                                        <video src="{{$tab->breef_video}}" controls>
                                    </div>
                                </div>
                                <div class="block--tasks">
                                    <div class="reduct">
                                        <p class="font14 bold">Задачи</p>
                                        <!-- <img class="small" src="/images_teacher/reduct.svg" alt=""> -->
                                    </div>
                                    <div class="tasks--cards">
                                        <!-- ------- -->
                                        @foreach ($tab->tasks as $task)
                                        <a href="/admin/task/{{$task->id}}">

                                            <div class="tasks--card">
                                                <div class="tasks--card--img_text">
                                                    <div class="task-image-container">

                                                        <img src="{{$task->main_image}}" alt="">
                                                    </div>
                                                    <div class="reduct">
                                                        <p class="font12">{{$task->name}}</p>
                                                        <img class="small" src="/images_teacher/reduct.svg" alt="">
                                                    </div>
                                                </div>
                                                <div class="tasks--card--progres">
                                                    <div class="reduct">
                                                        <div class="stars">
                                                            <img src="/images_open_course/star.svg" alt="">
                                                            <p class="font12">{{$task->mark}}</p>
                                                        </div>
                                                        <!-- <img class="small" src="/images_teacher/reduct.svg" alt=""> -->
                                                    </div>
                                                    <div class="reduct_diff">
                                                        <div class="progres--diff @if ($task->difficulty == 'Легкая') blue_diff @endif">
                                                            <p class="font10">Легкая</p>
                                                        </div>
                                                        <div class="progres--diff @if ($task->difficulty == 'Средняя') blue_diff @endif">
                                                            <p class="font10">Средняя</p>
                                                        </div>
                                                        <div class="progres--diff @if ($task->difficulty == 'Сложная') blue_diff @endif">
                                                            <p class="font10">Сложная</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        @endforeach
                                        <!-- ---------- -->


                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach


                    </div>
                </div>
                @endforeach
                @endif
            </div>

            <script>
                const stages = document.querySelectorAll('.stage')
                stages.forEach((item,index)=>{
                    const shift = item.querySelector('img.big')
                    const btn = item.querySelector('a.create-btn')
                    const tabsContent = item.querySelector('.open_course--blocks')
                    shift.addEventListener('click', () => {
                        btn.classList.toggle('is_hidden')
                        tabsContent.classList.toggle('is_hidden')
                    })
                })


                const tabs = document.querySelectorAll('.tab')
                tabs.forEach((item,index)=>{

                    const btns = item.querySelector('.gap-button')
                    const tasksContent = item.querySelector('.block--items')
                    item.addEventListener('click', () => {
                        btns.classList.toggle('is_hidden')
                        tasksContent.classList.toggle('is_hidden')
                    })
                })
            </script>

@endsection
