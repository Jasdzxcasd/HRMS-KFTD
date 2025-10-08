<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sign Up</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

  <div class="container" style="max-width: 400px;">
    <form method="post" action="../controller/signup.php" 
          class="bg-white border rounded-4 shadow-sm p-4"
          autocomplete="off">
      <h4 class="text-center mb-4 fw-semibold text-success">Create Account</h4>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required autocomplete="off">
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required autocomplete="off">
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required autocomplete="new-password">
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success">Sign Up</button>
        <a href="../controller/login.php" class="btn btn-outline-secondary">Already have an account?</a>
      </div>
    </form>
  </div>

</body>
</html>
