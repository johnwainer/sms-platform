<?php $__env->startSection('title', 'Edit Profile - SMS Platform'); ?>
<?php $__env->startSection('page-title', 'Edit Profile'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    <?php if(session('success')): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border: 1px solid #c3e6cb;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem; border: 1px solid #f5c6cb;">
            <ul style="list-style-type: disc; padding-left: 1.5rem;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('profile.update')); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">👤 Full Name</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="<?php echo e(old('name', $user->name)); ?>"
                   required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                   placeholder="Enter your full name">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">✉️ Email Address</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="<?php echo e(old('email', $user->email)); ?>"
                   required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                   placeholder="Enter your email address">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="current_password" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">🔒 Current Password</label>
            <input type="password"
                   id="current_password"
                   name="current_password"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                   placeholder="Enter your current password to make changes">
            <p style="margin-top: 0.5rem; color: #666; font-size: 0.875rem;">Required to update your profile information</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">🔑 New Password (Optional)</label>
            <input type="password"
                   id="password"
                   name="password"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                   placeholder="Enter a new password">
            <p style="margin-top: 0.5rem; color: #666; font-size: 0.875rem;">Leave blank to keep your current password</p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label for="password_confirmation" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">🔑 Confirm New Password</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;"
                   placeholder="Confirm your new password">
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <button type="submit" style="background: #667eea; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                💾 Save Changes
            </button>
            <a href="<?php echo e(route('profile.show')); ?>" style="background: #6c757d; color: white; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background 0.3s;">
                ← Back to Profile
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\johnw\OneDrive\Documentos\interface\sms\sms-platform\sms-platform\resources\views/profile/edit.blade.php ENDPATH**/ ?>