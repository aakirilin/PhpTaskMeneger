<div class="d-flex flex-row justify-content-center">
    <div class="card" style="width: 36rem;">
        <div class="card-header">
            <h3 class="card-title">login page</h3>
        </div>

        <form class="card-body" method="POST">
            <div class="col-auto">
                <lable class="form-label" for="email">email</lable>
                <input class="form-control"  type="text" id="email" name="email" />
            </div>
            <div class="col-auto">
                <lable class="form-label" for="password">password</lable>
                <input class="form-control" type="password" id="password"  name="password"/>
            </div>
            <div class="col-auto">
                <lable class="form-label" for="captcha">captcha</lable>
                <input class="form-control" type="text" id="captcha"  name="captcha"/>
            </div>
            <?php echo create_img(); ?>
            <button class="btn btn-primary mt-3" type="submit">Login</button>
        </form>

        <div><?php echo $_SESSION["login.error"]; $_SESSION["login.error"] = ""; ?></div>
    </div>

</div>