<?php
include("includes/header.php");
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <h2 class="text-center mb-4 fw-bold">
                        Login Account
                    </h2>

                    <form action="auth/login_process.php"
                          method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 py-2">

                            Login

                        </button>

                        <div class="text-center mt-3">

                            <a href="forgot_password.php">

                                Forgot Password?

                            </a>

                        </div>

                    </form>

                    <p class="text-center mt-4">

                        Don't have an account?

                        <a href="register.php">
                            Register
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
include("includes/footer.php");
?>
