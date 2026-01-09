<?php if(isset($modal) && $modal): ?>

    <!-- Create Service Category Modal -->
    <div class="modal fade" id="createServiceCategoryModal" tabindex="-1" aria-labelledby="createServiceCategoryModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?php echo e(route('admin.service_categories.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="createServiceCategoryModalLabel"><?php echo e(__('Add New Service Category')); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="title" class="form-label"><?php echo e(__('Name')); ?> <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label"><?php echo e(__('Url')); ?> <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="gslug" name="gslug" required>
                            <input type="hidden" name="slug" value="<?php echo e(old('slug')); ?>" id="slug">
                            <div class="my-3" id="link"><?php echo e(old('slug')); ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label"><?php echo e(__('Image')); ?> <span class="text-danger">*</span></label>
                            <div class="image-input image-input-outline" data-kt-image-input="true"
                                 style="background-image: url('<?php echo e(asset('images/default.jpg')); ?>')">
                                <div class="image-input-wrapper w-500px h-250px bgi-position-center"
                                     style="background-size: 75%; background-image: url(<?php echo e(asset('images/default.jpg')); ?>)"></div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                                       data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change image">
                                    <i class="bi bi-pencil-fill fs-7"></i>
                                    <input type="file" name="image" accept=".png, .jpg, .jpeg, .webp" required/>
                                    <input type="hidden" name="avatar_remove"/>
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                                      data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                                      data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                            </div>
                            <div class="form-text">500px * 250px</div>
                        </div>

                        <div class="mb-3">
                            <label for="color_code" class="form-label"><?php echo e(__('Color Code')); ?></label>
                            <input type="text" class="form-control" name="color_code" placeholder="#FFFFFF">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label"><?php echo e(__('Description')); ?></label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal"><?php echo e(__('Close')); ?></button>
                        <button type="submit" class="btn btn-primary"><?php echo e(__('Save')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php $__env->startSection('title' , __('Add New Service Category')); ?>

    <?php $__env->startSection('toolbar'); ?>
        <?php
            $breadcrumbItems = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard.index')],
                ['label' => 'Service Categories', 'url' => route('admin.service_categories.index')],
                ['label' => 'Add New Service Category'],
            ];
        ?>
        <?php if (isset($component)) { $__componentOriginaldbbc880c47f621cda59b70d6eb356b2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldbbc880c47f621cda59b70d6eb356b2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.breadcrumb','data' => ['pageTitle' => __('Add New Service Category'),'breadcrumbItems' => $breadcrumbItems]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['pageTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Add New Service Category')),'breadcrumbItems' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($breadcrumbItems)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldbbc880c47f621cda59b70d6eb356b2f)): ?>
<?php $attributes = $__attributesOriginaldbbc880c47f621cda59b70d6eb356b2f; ?>
<?php unset($__attributesOriginaldbbc880c47f621cda59b70d6eb356b2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldbbc880c47f621cda59b70d6eb356b2f)): ?>
<?php $component = $__componentOriginaldbbc880c47f621cda59b70d6eb356b2f; ?>
<?php unset($__componentOriginaldbbc880c47f621cda59b70d6eb356b2f); ?>
<?php endif; ?>
        <div class="d-flex align-items-center gap-2 gap-lg-3"></div>
    <?php $__env->stopSection(); ?>

    <?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <?php if (isset($component)) { $__componentOriginal6dd53ea036ef0ad42242489cd935340d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6dd53ea036ef0ad42242489cd935340d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.create-card','data' => ['title' => 'Add New Service Category','formUrl' => route('admin.service_categories.store')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.create-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Add New Service Category','formUrl' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.service_categories.store'))]); ?>
            <div class="row mb-8">
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3"><?php echo e(__('Image')); ?> <span class="text-danger">*</span></div>
                </div>
                <div class="col-xl-9 fv-row">
                    <div class="image-input image-input-outline " data-kt-image-input="true"
                         style="background-image: url('<?php echo e(asset('images/default.jpg')); ?>')">
                        <div class="image-input-wrapper w-500px h-250px bgi-position-center"
                             style="background-size: 75%; background-image: url(<?php echo e(asset('images/default.jpg')); ?>)"></div>
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                               data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change image">
                            <i class="bi bi-pencil-fill fs-7"></i>
                            <input type="file" name="image" accept=".png, .jpg, .jpeg, .webp" required/>
                            <input type="hidden" name="avatar_remove"/>
                        </label>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                              data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel image">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-white shadow"
                              data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove image">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                    </div>
                    <div class="form-text">500px * 250px</div>
                </div>
            </div>

            <div class="row mb-8">
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3"><i class="bi bi-translate text-primary mx-1 "></i><?php echo e(__('Name')); ?> <span class="text-danger">*</span></div>
                </div>
                <div class="col-xl-9 fv-row">
                    <input type="text" class="form-control form-control-solid" name="title" value="<?php echo e(old('title')); ?>"
                           placeholder="<?php echo e(__('Name')); ?>"/>
                </div>
            </div>

            <div class="row mb-8">
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3"><?php echo e(__('Url')); ?> <span class="text-danger">*</span></div>
                </div>
                <div class="col-xl-9 fv-row">
                    <input type="text" id="gslug" name="gslug" class="form-control form-control-solid mb-3 mb-lg-0"
                           placeholder="" value="<?php echo e(old('slug')); ?>"/>
                    <input type="hidden" name="slug" value="<?php echo e(old('slug')); ?>" id="slug">
                    <div class="my-3" id="link"><?php echo e(old('slug')); ?></div>
                </div>
            </div>

            <div class="row mb-8">
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3"><?php echo e(__('Color Code')); ?></div>
                </div>
                <div class="col-xl-9 fv-row">
                    <input type="text" class="form-control form-control-solid" name="color_code" value="<?php echo e(old('color_code')); ?>" placeholder="#FFFFFF"/>
                </div>
            </div>

            <div class="row mb-8">
                <div class="col-xl-3">
                    <div class="fs-6 fw-bold mt-2 mb-3"><?php echo e(__('Description')); ?></div>
                </div>
                <div class="col-xl-9 fv-row">
                    <textarea class="form-control form-control-solid" name="description" rows="3" placeholder="<?php echo e(__('Description')); ?>"><?php echo e(old('description')); ?></textarea>
                </div>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6dd53ea036ef0ad42242489cd935340d)): ?>
<?php $attributes = $__attributesOriginal6dd53ea036ef0ad42242489cd935340d; ?>
<?php unset($__attributesOriginal6dd53ea036ef0ad42242489cd935340d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6dd53ea036ef0ad42242489cd935340d)): ?>
<?php $component = $__componentOriginal6dd53ea036ef0ad42242489cd935340d; ?>
<?php unset($__componentOriginal6dd53ea036ef0ad42242489cd935340d); ?>
<?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php endif; ?>

<?php /**PATH /home/shamadvertising.com/staging.shamadvertising.com/Modules/Services/resources/views/admin/service_category/create.blade.php ENDPATH**/ ?>