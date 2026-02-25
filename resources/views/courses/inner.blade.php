@extends('layout.courses')

@section('content')

        @foreach ($course->stages as $stage)
        <div class="open_course--content width100 @if ($_SESSION['stage_id'] != $stage->id) is_hidden @endif" >
            <p class="font25 bold-b">{{$stage->name}}</p>
            <div class="open_course--blocks">




                @foreach ($stage->tabs as $tab)

                <div class="padding open tab">
                    <div class="open_course--block">
                        <div class="block--text">
                            <div class="stars">
                                <img src="/images_open_course/star.svg" alt="">
                                <p class="font14">{{$tab->myMark()}}<span class="grey">/{{$tab->totalMark()}}</span></p>
                            </div>
                            <p class="font14 bold">{{$tab->name}}</p>
                        </div>
                        <div class="icon-container">

                            <img src="{{$tab->icon}}" alt="">
                        </div>
                    </div>
                    <div class="block--items">
                        <div class="block--video">
                            <p class="font14 bold">Бриф</p>
                            <div class="video-container">

                                <video src="{{$tab->breef_video}}" controls>
                            </div>
                        </div>
                        <div class="block--tasks">
                            <p class="font14 bold">Задачи</p>
                            <div class="tasks--cards">

                                @foreach ($tab->tasks as $task)
                                <a href="/task/my/{{$task->id}}">

                                    <div class="tasks--card">
                                        <div class="tasks--card--img_text">
                                            <div class="task-image-container">
                                                <img src="{{$task->main_image}}" alt="">
                                            </div>
                                            <p class="font12">{{$task->name}}</p>
                                        </div>
                                        <div class="tasks--card--progres">
                                            <div class="stars">
                                                <img src="/images_open_course/star.svg" alt="">
                                                <p class="font12">
                                                    @if ($task->answers)
                                                    {{$task->myMark()}}
                                                    @endif
                                                    / {{$task->mark}}</p>
                                            </div>
                                            <div class="progres--diff">
                                                <p class="font10">{{$task->difficulty}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>

                @endforeach


            </div>
        </div>
        @endforeach

        <script>
            const tabs = document.querySelectorAll('.tab')
                tabs.forEach((item,index)=>{
                    const tasksContent = item.querySelector('.block--items')
                    item.addEventListener('click', () => {
                        tasksContent.classList.toggle('is_hidden')
                    })
                })
        </script>
@endsection
