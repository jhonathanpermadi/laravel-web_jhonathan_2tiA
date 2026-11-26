<?php $__env->startSection('content'); ?>

    

    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?php echo e(route('user.index')); ?>">User</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Edit User
                </li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4">Edit User</h1>
                <p class="mb-0">Form untuk edit data pengguna.</p>
            </div>

            <div>
                <a href="<?php echo e(route('user.index')); ?>" class="btn btn-primary">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">

        
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <?php if(session('error')): ?>
            <div class="alert alert-danger">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">

                    <form action="<?php echo e(route('user.update', $user->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="row mb-4">

                            
                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" class="form-control"
                                        name="name"
                                        value="<?php echo e(old('name', $user->name)); ?>" required>
                                </div>
                            </div>

                            
                            <div class="col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" class="form-control"
                                        name="email"
                                        value="<?php echo e(old('email', $user->email)); ?>" required>
                                </div>
                            </div>

                            
                            <div class="col-lg-4 col-sm-12">

                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" class="form-control"
                                        name="password"
                                        placeholder="Kosongkan jika tidak ingin mengganti password">
                                </div>

                                
                                <div class="mb-3">
                                    <label for="role" class="form-label">Role</label>

                                    <select name="role" id="role" class="form-select" required>

                                        <option value="Super Admin"
                                            <?php if(old('role', $user->role) == 'Super Admin'): echo 'selected'; endif; ?>>
                                            Super Admin
                                        </option>

                                        <option value="Pelanggan"
                                            <?php if(old('role', $user->role) == 'Pelanggan'): echo 'selected'; endif; ?>>
                                            Pelanggan
                                        </option>

                                        <option value="Mitra"
                                            <?php if(old('role', $user->role) == 'Mitra'): echo 'selected'; endif; ?>>
                                            Mitra
                                        </option>

                                    </select>

                                    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="text-danger mt-1">
                                            <?php echo e($message); ?>

                                        </div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                            </div>

                        </div>

                        
                        <div>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>

                            <a href="<?php echo e(route('user.index')); ?>"
                                class="btn btn-outline-secondary ms-2">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\laravel-web\resources\views/admin/user/edit.blade.php ENDPATH**/ ?>