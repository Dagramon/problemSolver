<?php

/** @var yii\web\View $this */

$this->title = 'Главная';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Наши решённые Проблемы</h1>
    </div>

    <div class="body-content">

        <div class="row">
            <style>
                .problem-info {
                    .second-img {
                        display: none;
                    }
                }
                .problem-info:hover {
                    .first-img {
                        display: none;
                    }
                    .second-img {
                        display: block;
                    }
                }
            </style>
            <?php
                foreach($problems as $problem) {
                    echo '
                    <div class="col-lg-4 mb-3 problem-info">
                        <h2>'. $problem->name_problem .'</h2>

                        <p>'. $problem->description_problem.'</p>

                        <img src="uploads/'. $problem->photo_after .'" width="100%" alt="image" class="first-img">
                        <img src="uploads/'. $problem->photo_before .'" width="100%" alt="image" class="second-img">
                    </div>
                    ';
                }
            ?>
        </div>

    </div>
</div>
