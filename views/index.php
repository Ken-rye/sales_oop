<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <!-- Fontawesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-light">
    <div style="height: 100vh;">
        <div class="row h-100 m-0">
            <div class="card w-25 my-auto mx-auto">
                <div class="card-header bg-white border-0 py-3">
                    <h1 class="text-center text-primary">LOGIN</h1>
                    <div class="card-body">
                        <form action="../actions/login.php" method="post">
                            <input type="text" name="username" id="username" class="from-control mb-2 w-100" placeholder="  Username" required autofocus>
                            <input type="password" name="password" id="password" class="form-control mb-2" placeholder="Password"  required autofocus>
                            <button type="submit" class="btn btn-primary w-100">Log in</button>
                        </form>

                         <p class="text-center mt-3 small w-50 text-center"><a href="registration.php">Create an Account</a></p>
                    </div>
                </div>
            </div>
        </div>
     </div>
</body>
</html>