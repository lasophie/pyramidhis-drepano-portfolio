<?php $__env->startSection('content'); ?>

<div class="loader"></div>
    <div id="app">
        <section class="section">

            <div id="logo-e-emergency-style">
                DREPANO<sup style='color: red;'>+</sup>
            </div>

            <div class="container mt-5">
                    <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                        <div class="card card-primary">
                            <div class="card-header">
                            <h4>Se connecter !</h4>
                            </div>

                            <div class="card-body">
                                <!-- Status Message -->
                                <?php if(session('status')): ?>
                                    <div class="alert alert-success">
                                        <?php echo e(session('status')); ?>

                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="<?php echo e(route('login')); ?>" class="needs-validation" novalidate="">
                                    <?php echo csrf_field(); ?>

                                    <!-- Email Address -->
                                    <div class="form-group">
                                        <label for="email">Login</label>
                                        <input id="email" type="text" class="form-control" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username">
                                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block">
                                                <?php echo e($message); ?>

                                            </div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <div class="d-block">
                                            <label for="password" class="control-label">Password</label>
                                            <div class="float-right">
                                                <?php if(Route('password.request')): ?>
                                                    <a href="<?php echo e(route('password.request')); ?>" class="text-small">Forgot Password?</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
                                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback d-block">
                                                <?php echo e($message); ?>

                                            </div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <!-- Remember Me -->
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="remember" class="custom-control-input" id="remember-me">
                                            <label class="custom-control-label" for="remember-me">Remember Me</label>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                                            Login
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-5 text-muted text-center">&copy; PyramidHIS - 2022</div>


                            </div>
                        </div>
                        <div class="mt-5 text-muted text-center">
                            Vous n'avez pas de compte ? <a href="<?php echo e(route('login')); ?>">Créez en un !</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

  <style>
    body{
        background: url('../public/asset/img/sante-sau-sl.jpeg');
        background-color: white;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;
        position:relative;
        font-family: 'Open Sans', sans-serif;
        width: 100%;
        height: 100%;
        margin: 0;
    }

    .row .interface-login {
        margin-top: 75px;

    }

		#logo-e-emergency-style {
			font-size: 40px; 
			color: rgb(59, 228, 205);         
			top: 25px; 
			left: 35px; 
			font-weight: bold;
			position: absolute;
			text-align: center;

			/* text-transform: uppercase; */
			font-family: verdana;
			text-shadow: 1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
				1px 1px 1px #919191,
			1px 2px 8px rgba(16,16,16,0.4);
		}
        .section {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            flex-direction: column;
            position: relative;
        }

</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('auth.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/pyramidhis-drepano/resources/views/auth/login.blade.php ENDPATH**/ ?>