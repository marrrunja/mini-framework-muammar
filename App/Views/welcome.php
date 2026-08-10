<?php include_view("layout/header", $data ?? []) ?>



<section class="pt-5 d-flex justify-content-center align-items-center" id="welcome" style="height:100vh;">
    <div class="container">
        <div class="row ">
            <div class="col-12">
                <h1 class="fw-bold text-center welcome-title">
                    <span class="text-primary">Welcome </span> 
                    <span>To </span>
                    <span class="text-primary">Mini Framework </span>
                    <span>Muammar</span>
                </h1>
            </div>
        </div>
    </div>
</section>


<?php include_view("layout/footer", [
    "scripts" => [
        render_scripts("js/main.js")
    ]
]) ?>