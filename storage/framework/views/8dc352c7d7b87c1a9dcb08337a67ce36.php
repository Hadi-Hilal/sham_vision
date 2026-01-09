<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' :'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="index, follow"/>

    <?php
        $seo = \Modules\Base\Models\Seo::pluck('value', 'key');
        $settings = \Modules\Base\Models\Settings::pluck('value', 'key');
    ?>
    <meta name="author" content="<?php echo e($seo->get('website_name')); ?>">
    <meta name="theme-color" content="#cc3333"/>

    <title inertia><?php echo e($page['props']['meta']['title'] ?? $seo->get('website_name')); ?></title>
    <meta name="description" content="<?php echo e($page['props']['meta']['description'] ?? $seo->get('website_desc')); ?>">

    <link rel="canonical" href="<?php echo e($page['props']['meta']['canonical'] ?? url()->current()); ?>">

    <meta property="og:title" content="<?php echo e($page['props']['meta']['og']['title'] ?? $seo->get('website_name')); ?>">
    <meta property="og:description" content="<?php echo e($page['props']['meta']['og']['description'] ?? $seo->get('website_desc')); ?>">
    <meta property="og:image" content="<?php echo e($page['props']['meta']['og']['image'] ?? $settings->get('meta_img')); ?>">

    <meta name="twitter:title" content="<?php echo e($page['props']['meta']['twitter']['title'] ?? $seo->get('website_name')); ?>">
    <meta name="twitter:description" content="<?php echo e($page['props']['meta']['twitter']['description'] ?? $seo->get('website_desc')); ?>">
    <meta name="twitter:image" content="<?php echo e($page['props']['meta']['twitter']['image'] ?? $settings->get('meta_img')); ?>">

    <link rel="alternate" hreflang="en" href="<?php echo e(env('app_url')); ?>/en"/>
    <link rel="alternate" hreflang="ar" href="<?php echo e(env('app_url')); ?>/ar"/>

    <link rel="icon" type="image/png" href="<?php echo e(asset('images/favicon/favicon-96x96.png')); ?>" sizes="96x96"/>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/favicon/favicon.svg')); ?>"/>
    <link rel="shortcut icon" href="<?php echo e(asset('images/favicon/favicon.ico')); ?>"/>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('images/favicon/apple-touch-icon.png')); ?>"/>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->head; } ?>
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/animate.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/plugins/swiper.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/magnific-popup.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/fontawesome-pro.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/spacing.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/custom-font.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/main.css')); ?>">
    <?php if(app()->getLocale() === "ar"): ?>
        <style>
            @font-face {
                font-family: 'NoorRegular';
                src: url('<?php echo e(asset("ar_font/NoorRegular.ttf")); ?>') format('truetype');
                font-weight: 400;
                font-style: normal;
            }

            @font-face {
                font-family: 'NoorLight';
                src: url('<?php echo e(asset("ar_font/NoorLight.ttf")); ?>') format('truetype');
                font-weight: 300; /* light */
                font-style: normal;
            }

            @font-face {
                font-family: 'NoorBold';
                src: url('<?php echo e(asset("ar_font/NoorBold.ttf")); ?>') format('truetype');
                font-weight: 700;
                font-style: normal;
            }


        </style>
        <link rel="stylesheet" href="<?php echo e(asset('site/css/rtl.css')); ?>">
    <?php endif; ?>

    <?php echo $settings->get('header_scripts'); ?>

</head>
<body>
<?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } else { ?><div id="app" data-page="<?php echo e(json_encode($page)); ?>"></div><?php } ?>

<?php

    $branches =\Modules\Base\Models\Branch::all();
?>

<div id="whatsapp-btn" aria-label="Open chat" title="Chat with us">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="Open chat">
</div>

<div id="whatsapp-widget">
    <div class="header">
        <h5><?php echo e(__("Hi There")); ?> 👋</h5>
        <p><?php echo e(__("Click to start a conversation with the nearest of our branches")); ?></p>
    </div>

    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="option" onclick="window.open('https://wa.me/<?php echo e($branch->phone); ?>','_blank')">
            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png">
            <div>
                <strong><?php echo e($branch->name); ?></strong>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


</div>


<script src="<?php echo e(asset('site/js/vendor/jquery-3.6.0.min.js')); ?>"></script>

<?php

    $appLogoUrl = asset('images/logo.png');
?>
<script>
    window.APP_LOGO = "<?php echo e($appLogoUrl); ?>";
</script>
<script src="<?php echo e(asset('site/js/plugins/waypoints.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/meanmenu.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/swiper.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/wow.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/magnific-popup.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/type.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/counterup.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/nice-select.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/jquery-ui.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/parallax-scroll.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/jquery.countdown.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/isotope-docs.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/ajax-form.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/slick.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/main.js')); ?>?v=<?php echo e(filemtime(public_path('site/js/main.js'))); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "test",
      "url": "<?php echo e(env('APP_URL')); ?>",
      "logo": "<?php echo e($appLogoUrl); ?>"
    }
</script>
<script>

    const btn = document.getElementById('whatsapp-btn');
    const widget = document.getElementById('whatsapp-widget');

    btn.onclick = () => {
        widget.style.display = widget.style.display === 'block' ? 'none' : 'block';
    };

    <?php if(session('success')): ?>
    toastr.success('<?php echo e(session('success')); ?>');
    <?php elseif(session('error')): ?>
    toastr.error('<?php echo e(session('error')); ?>');
    <?php elseif(session('status')): ?>
    toastr.info('<?php echo e(session('status')); ?>');
    <?php endif; ?>
    <?php if($errors->any()): ?>
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    toastr.error('<?php echo e($error); ?>');
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</script>
<?php echo $settings->get('body_scripts'); ?>

</body>
</html>
<?php /**PATH /home/shamadvertising.com/staging.shamadvertising.com/resources/views/app.blade.php ENDPATH**/ ?>