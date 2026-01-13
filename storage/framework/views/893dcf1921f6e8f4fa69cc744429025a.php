<!---
Site: Sham Vision
Created At: 01-01-2026
Developed By: Hadi Hilal
--->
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
    <meta property="og:description"
          content="<?php echo e($page['props']['meta']['og']['description'] ?? $seo->get('website_desc')); ?>">
    <meta property="og:image"
          content="<?php echo e(asset('storage/' . ($page['props']['meta']['og']['image'] ?? $settings->get('meta_img')))); ?>">

    <meta name="twitter:title" content="<?php echo e($page['props']['meta']['twitter']['title'] ?? $seo->get('website_name')); ?>">
    <meta name="twitter:description"
          content="<?php echo e($page['props']['meta']['twitter']['description'] ?? $seo->get('website_desc')); ?>">
    <meta name="twitter:image"
          content="<?php echo e(asset('storage/' . ($page['props']['meta']['twitter']['image'] ?? $settings->get('meta_img')))); ?>">

    <link rel="alternate" hreflang="en" href="<?php echo e(url('en')); ?>"/>
    <link rel="alternate" hreflang="ar" href="<?php echo e(url('ar')); ?>"/>
    <link rel="alternate" hreflang="x-default" href="<?php echo e(url('/')); ?>"/>

    <link rel="icon" type="image/png" href="<?php echo e(asset('images/favicon/favicon-96x96.png')); ?>" sizes="96x96"/>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/favicon/favicon.svg')); ?>"/>
    <link rel="shortcut icon" href="<?php echo e(asset('images/favicon/favicon.ico')); ?>"/>
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('images/favicon/apple-touch-icon.png')); ?>"/>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo app('Tighten\Ziggy\BladeRouteGenerator')->generate(); ?>
    <?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->head; } ?>

    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/animate.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/plugins/swiper.min.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/fontawesome-pro.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/spacing.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/vendor/custom-font.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('site/css/main.css')); ?>">
    <style>
        /* ShamBot custom widget */
        #shambot-launcher-wrap {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9998;
            display: flex;
            align-items: center;
            gap: 10px;
            /* Keep the launcher + hint layout identical in RTL and LTR */
            direction: ltr;
        }

        #shambot-launcher {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background-color: #cc3333;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: transform 180ms ease, box-shadow 180ms ease, filter 180ms ease;
            animation: shambot-launcher-pop 650ms cubic-bezier(.2,.9,.2,1) 200ms both;
        }

        #shambot-launcher img {
            width: 32px;
            height: 32px;
        }

        #shambot-launcher-hint {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: #ffe5d9; /* site accent */
            color: #cc3333; /* site primary */
            border: 1px solid rgba(204, 51, 51, 0.28);
            font-weight: 700;
            font-size: 12px;
            line-height: 1;
            text-transform: uppercase;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
            user-select: none;
            white-space: nowrap;
            transition: transform 180ms ease, box-shadow 180ms ease, opacity 180ms ease;
            animation: shambot-hint-pop 650ms cubic-bezier(.2,.9,.2,1) both,
                       shambot-hint-float 2.8s ease-in-out 900ms infinite;
        }

        /* Keep Arabic text flowing RTL, but preserve the LTR layout around the button */
        html[dir="rtl"] #shambot-launcher-hint {
            direction: rtl;
        }

        #shambot-launcher-hint::after {
            content: "";
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
            border-left: 6px solid #ffe5d9;
        }

        #shambot-launcher-hint.shambot-hidden {
            opacity: 0;
            transform: translateX(6px) scale(0.98);
            pointer-events: none;
        }

        #shambot-launcher:hover {
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
        }

        #shambot-launcher-wrap:hover #shambot-launcher-hint:not(.shambot-hidden) {
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        }

        @keyframes shambot-hint-pop {
            0% { opacity: 0; transform: translateX(10px) scale(0.92); }
            60% { opacity: 1; transform: translateX(0) scale(1.04); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }

        @keyframes shambot-launcher-pop {
            0% { transform: scale(0.92); filter: saturate(0.9); }
            60% { transform: scale(1.06); filter: saturate(1.05); }
            100% { transform: scale(1); filter: saturate(1); }
        }

        @keyframes shambot-hint-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }

        @media (prefers-reduced-motion: reduce) {
            #shambot-launcher,
            #shambot-launcher-hint {
                animation: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 575.98px) {
            #shambot-launcher-wrap {
                bottom: 14px;
                right: 14px;
                gap: 8px;
            }

            #shambot-launcher {
                width: 52px;
                height: 52px;
            }

            #shambot-launcher img {
                width: 30px;
                height: 30px;
            }

            #shambot-launcher-hint {
                padding: 7px 10px;
                font-size: 11px;
            }
        }

        #shambot-container {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 360px;
            max-width: 95vw;
            max-height: 480px;
            min-height: 400px;
            background: #f9f9f9;
            border-radius: 16px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 9999;
            font-family: 'NoorRegular', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }

        #shambot-container.shambot-hidden {
            display: none;
        }

        .shambot-header {
            background: #cc3333;
            color: #ffffff;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .shambot-header-title {
            font-weight: 600;
        }

        .shambot-header-close {
            cursor: pointer;
        }
        .shambot-bubble-bot a {
            color: #cc3333;
        }

        .shambot-messages {
            padding: 10px 12px;
            overflow-y: auto;
            flex: 1;
            background: #f5f7fa;
        }

        .shambot-message {
            margin-bottom: 8px;
            display: flex;
        }

        .shambot-message-user {
            justify-content: flex-end;
        }

        .shambot-bubble {
            max-width: 80%;
            padding: 8px 10px;
            border-radius: 12px;

            line-height: 1.4;
        }

        .shambot-bubble-user {
            background: #cc3333;
            color: #ffffff;
            border-bottom-right-radius: 2px;
                margin: 10px 2px;
        }

        .shambot-bubble-bot {
            background: #ffffff;
            color: #111827;
            border-bottom-left-radius: 2px;
        }

        .shambot-actions {
            margin-top: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .shambot-action-btn {
            display: block;
            width: 100%;
            text-align: center;
            border-radius: 999px;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            background: #cc3333;
            color: #ffffff;
        }

        .shambot-input-row {
            display: flex;
            align-items: center;
            padding: 8px 10px;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
        }

        #shambot-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 6px 8px;
            background: transparent;
        }

        #shambot-send {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: #cc3333;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
        }
    </style>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app()->getLocale() === "ar"): ?>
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
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo $settings->get('header_scripts'); ?>

</head>
<body>
<?php if (!isset($__inertiaSsrDispatched)) { $__inertiaSsrDispatched = true; $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page); }  if ($__inertiaSsrResponse) { echo $__inertiaSsrResponse->body; } else { ?><div id="app" data-page="<?php echo e(json_encode($page)); ?>"></div><?php } ?>
<div id="shambot-launcher-wrap" aria-label="ShamBot launcher">
    <div id="shambot-launcher-hint" class="fade-in"><?php echo e(__('chat.launcher.ask_me')); ?></div>
    <div id="shambot-launcher" aria-label="Open chat">
        <img src="<?php echo e(asset('images/chatbot.png')); ?>" alt="ShamBot">
    </div>
</div>
<div id="shambot-container" class="shambot-hidden" aria-label="ShamBot chat">
    <div class="shambot-header">
        <div class="shambot-header-title"><?php echo e(__('ShamBot')); ?></div>
        <div class="shambot-header-close" id="shambot-close">×</div>
    </div>
    <div id="shambot-messages" class="shambot-messages"></div>
    <div class="shambot-input-row">
        <input id="shambot-input" type="text" placeholder="<?php echo e(__('Send a message...')); ?>">
        <button id="shambot-send">➤</button>
    </div>
</div>
<script src="<?php echo e(asset('site/js/vendor/jquery-3.6.0.min.js')); ?>"></script>

<?php
    $appLogoUrl = asset('images/logo.png');
    $chatToneUrl = asset('sounds/chat-open.mp3'); // put your sound file here
?>
<script>
    window.APP_LOGO = "<?php echo e($appLogoUrl); ?>";
</script>
<script src="<?php echo e(asset('site/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/meanmenu.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/swiper.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/wow.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/magnific-popup.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/vendor/type.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/counterup.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/nice-select.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/jquery.countdown.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/isotope-docs.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/plugins/slick.min.js')); ?>"></script>
<script src="<?php echo e(asset('site/js/main.js')); ?>?v=<?php echo e(filemtime(public_path('site/js/main.js'))); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?php echo e(env('APP_NAME')); ?>",
      "url": "<?php echo e(env('APP_URL')); ?>",
      "logo": "<?php echo e($appLogoUrl); ?>"
    }
</script>
<script>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    toastr.success('<?php echo e(session('success')); ?>');
    <?php elseif(session('error')): ?>
    toastr.error('<?php echo e(session('error')); ?>');
    <?php elseif(session('status')): ?>
    toastr.info('<?php echo e(session('status')); ?>');
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    toastr.error('<?php echo e($error); ?>');
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</script>
<script>
    (function () {
        const endpoint = '/botman?locale=<?php echo e(app()->getLocale()); ?>';
        // Generate a fresh conversation ID per page load so reloading starts a new session
        const shambotSessionId = 'user-' + Math.random().toString(36).substring(2) + Date.now().toString(36);

        function getUserId() {
            return shambotSessionId;
        }

        const launcher = document.getElementById('shambot-launcher');
        const container = document.getElementById('shambot-container');
        const closeBtn = document.getElementById('shambot-close');
        const messagesEl = document.getElementById('shambot-messages');
        const inputEl = document.getElementById('shambot-input');
        const sendBtn = document.getElementById('shambot-send');
        const hintEl = document.getElementById('shambot-launcher-hint');

        function toggleChat(open) {
            const shouldOpen = open !== undefined ? open : container.classList.contains('shambot-hidden');
            container.classList.toggle('shambot-hidden', !shouldOpen);
            if (shouldOpen && hintEl) {
                hintEl.classList.add('shambot-hidden');
            }
            if (shouldOpen) {
                inputEl.focus();
            }
        }

        function appendMessage(from, html) {
            const wrap = document.createElement('div');
            wrap.className = 'shambot-message ' + (from === 'user' ? 'shambot-message-user' : '');
            const bubble = document.createElement('div');
            bubble.className = 'shambot-bubble ' + (from === 'user' ? 'shambot-bubble-user' : 'shambot-bubble-bot');
            bubble.innerHTML = html;
            wrap.appendChild(bubble);
            messagesEl.appendChild(wrap);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        function appendActions(actions) {
            if (!actions || !actions.length) return;
            const row = document.createElement('div');
            row.className = 'shambot-actions';
            actions.forEach(action => {
                const btn = document.createElement('button');
                btn.className = 'shambot-action-btn';
                btn.textContent = action.text || action.name || '';
                btn.addEventListener('click', function () {
                    sendMessage(action.text || '', { interactive: true, value: action.value });
                });
                row.appendChild(btn);
            });
            messagesEl.appendChild(row);
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        async function sendMessage(text, options = {}) {
            const trimmed = text.trim();
            if (!trimmed) return;

            appendMessage('user', trimmed);
            inputEl.value = '';

            const payload = {
                driver: 'web',
                userId: getUserId(),
                message: trimmed,
            };

            if (options.interactive) {
                payload.interactive = true;
                if (options.value) {
                    payload.value = options.value;
                }
            }

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    },
                    body: new URLSearchParams(payload),
                });

                const raw = await res.text();
                let data;
                try {
                    data = JSON.parse(raw);
                } catch (e) {
                    // Debugbar appends HTML after JSON – cut JSON before first debugbar tag
                    const linkIdx = raw.indexOf('<link');
                    const scriptIdx = raw.indexOf('<script');
                    let cutIdx = -1;
                    if (linkIdx > 0 && scriptIdx > 0) {
                        cutIdx = Math.min(linkIdx, scriptIdx);
                    } else if (linkIdx > 0) {
                        cutIdx = linkIdx;
                    } else if (scriptIdx > 0) {
                        cutIdx = scriptIdx;
                    }

                    if (cutIdx > 0) {
                        const jsonPart = raw.substring(0, cutIdx);
                        try {
                            data = JSON.parse(jsonPart);
                        } catch (e2) {
                            console.error('ShamBot raw response (unparsable)', raw);
                            return;
                        }
                    } else {
                        console.error('ShamBot raw response (no JSON)', raw);
                        return;
                    }
                }

                const replies = (data && data.messages) || [];

                replies.forEach(msg => {
                    if (!msg || typeof msg !== 'object') return;
                    if (msg.type === 'typing_indicator') {
                        return;
                    }
                    if (msg.type === 'actions') {
                        if (msg.text) {
                            appendMessage('bot', msg.text);
                        }
                        appendActions(msg.actions || []);
                    } else {
                        if (msg.text) {
                            appendMessage('bot', msg.text);
                        }
                    }
                });
            } catch (e) {
                console.error('ShamBot error', e);
            }
        }

        launcher.addEventListener('click', function () {
            toggleChat(true);
        });
        closeBtn.addEventListener('click', function () {
            toggleChat(false);
        });
        sendBtn.addEventListener('click', function () {
            sendMessage(inputEl.value);
        });
        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(inputEl.value);
            }
        });
    })();
</script>
<?php echo $settings->get('body_scripts'); ?>

</body>
</html>
<?php /**PATH D:\websites\sham_vision\resources\views/app.blade.php ENDPATH**/ ?>