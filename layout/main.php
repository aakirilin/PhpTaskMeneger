<!DOCTYPE html>
<html>
    <head>
        <title>My todo lists</title>
        <base href="/">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link href="/style.css" rel="stylesheet">
    </head>
    <body>
        <header class="d-flex flex-row justify-content-between navbar navbar-light bg-light mb-2 p-3">
            <div>
                <?php
                    if($_SESSION["user.email"]){
                        echo Route::render_php("../components/userNameLable.php", $state);
                    }
                ?>
            </div>
            <nav class="d-flex flex-row">
                <?php
                    if($_SESSION["user.email"]){
                        echo Route::render_php("../components/authLinks.php", $state);
                    }
                ?>
                <?php if($_SESSION["user.email"]){ echo '<a class="nav-link p-1" href="/admin/logout">Logout</a>'; }
                else { echo '<a class="nav-link p-1" href="/admin/login">Login</a>'; } 
                ?>
            </nav>
        </header>
        <main class="container mt-3">
            {{body}}
        </main>
        <footer>    
        </footer>
    </body>
</html>