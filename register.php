<?php
include("includes/header.php");
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-4">
                        Create Your Account
                    </h2>

                    <form action="auth/register_process.php"
                          method="POST"
                          id="registerForm">

                        <!-- Full Name -->

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- Email -->

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="example@gmail.com"
                                   required>

                        </div>

                        <!-- Mobile -->

                        <div class="mb-3">

                            <label class="form-label">
                                Mobile Number
                            </label>

                            <input type="text"
                                   name="mobile"
                                   class="form-control"
                                   maxlength="10"
                                   placeholder="10 digit mobile number"
                                   required>

                        </div>

                        <!-- Password -->

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   id="password"
                                   required>

                            <small class="text-muted">
                                Password must contain:
                                8+ characters,
                                1 special character,
                                3 numbers
                            </small>

                        </div>

                        <!-- Confirm Password -->

                        <div class="mb-4">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="confirm_password"
                                   class="form-control"
                                   id="confirmPassword"
                                   required>

                        </div>

                        <!-- Role -->

                        <div class="mb-4">

                            <label class="form-label">
                                Select Role
                            </label>

                            <select name="role"
                                    class="form-select">

                                <option value="student">
                                    Student
                                </option>

                                <option value="teacher">
                                    Teacher
                                </option>

                            </select>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 py-2">

                            Register

                        </button>

                    </form>

                    <p class="text-center mt-4">

                        Already have an account?

                        <a href="login.php">
                            Login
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
