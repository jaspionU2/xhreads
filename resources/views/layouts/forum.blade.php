<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'web-develop')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-sans min-h-screen antialiased">
    <a href="#forum-feed" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:text-[#1D4ED8]">
        {{ __('Pular para o feed') }}
    </a>

    <header class="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white">
        <div class="mx-auto flex h-16 max-w-[1280px] items-center gap-3 px-4">
            <button
                type="button"
                id="sidebar-toggle"
                class="inline-flex h-10 w-10 items-center justify-center rounded-[6px] border border-[#E2E8F0] text-[#0F172A] md:hidden"
                aria-controls="forum-sidebar"
                aria-expanded="false"
                aria-label="Abrir menu de fóruns"
            >
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>

            <a href="/" class="text-[20px] font-semibold leading-[1.3] tracking-tight">
                <span class="text-[#1D4ED8]">web-develop</span>
            </a>

            <form method="GET" action="/" role="search" class="ml-auto hidden min-w-0 flex-1 max-w-xs items-center sm:flex">
                <label for="global-search" class="sr-only">Buscar posts</label>
                <input
                    id="global-search"
                    type="search"
                    name="q"
                    value="{{ $q ?? request('q') }}"
                    placeholder="Buscar posts…"
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none"
                >
            </form>

            <div class="ml-auto flex items-center gap-2 sm:ml-0">
                <span class="hidden text-[12px] text-[#64748B] sm:inline">Online agora</span>
                <a
                    href="/profile"
                    aria-label="Ver meu perfil"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#E2E8F0] text-[12px] font-semibold hover:ring-2 hover:ring-[#1D4ED8]/40 focus-visible:outline-2 focus-visible:outline-[#1D4ED8]"
                >
                    @if (auth()->user()->avatarUrl ?? null)
                        <img
                            src="{{ auth()->user()->avatarUrl  }}"
                            alt=""
                            aria-hidden="true"
                            class="h-8 w-8 rounded-full object-cover"
                        >
                    @else
                        <span aria-hidden="true">{{ mb_substr(auth()->user()->name ?? 'V', 0, 1) }}</span>
                    @endif
                    <span class="sr-only">{{ auth()->user()->name ?? 'Visitante' }}</span>
                </a>
            </div>
        </div>

        <div class="border-t border-[#E2E8F0] px-4 py-2 sm:hidden">
            <form method="GET" action="/" role="search">
                <label for="global-search-mobile" class="sr-only">Label</label>
                <input
                    id="global-search-mobile"
                    type="search"
                    name="q"
                    value="{{ $q ?? request('q') }}"
                    placeholder="Buscar posts…"
                    class="h-10 w-full rounded-[10px] border border-[#E2E8F0] bg-[#F8FAFC] px-3 text-[14px] placeholder:text-[#64748B] focus:border-[#1D4ED8] focus:outline-none"
                >
            </form>
        </div>
    </header>

    <div class="mx-auto max-w-[1280px] px-4 py-6">
        @yield('content')
    </div>

    @include('forum.partials.create-post-modal')

    <script>
        (function () {
            var modal = document.getElementById('create-post-modal');
            var overlay = document.getElementById('create-post-overlay');
            var cancelBtn = document.getElementById('create-post-cancel');
            var titleInput = document.getElementById('post-title');
            var bodyInput = document.getElementById('post-body');
            var triggers = document.querySelectorAll('[data-open-create-post]');

            if (!modal || !overlay) return;

            var lastFocused = null;
            var hasErrors = modal.getAttribute('data-open') === 'true';

            function focusableIn(container) {
                return Array.prototype.slice.call(
                    container.querySelectorAll('a[href], button:not([disabled]), input, textarea, select, [tabindex]:not([tabindex="-1"])')
                ).filter(function (el) {
                    return el.offsetParent !== null;
                });
            }

            function openModal() {
                lastFocused = document.activeElement;
                overlay.classList.remove('hidden');
                modal.classList.remove('hidden');
                modal.setAttribute('data-open', 'true');
                document.addEventListener('keydown', onKeydown);
                var invalid = modal.querySelector('[aria-invalid="true"]');
                if (invalid && invalid.focus) invalid.focus();
                else if (titleInput && titleInput.focus) titleInput.focus();
            }

            function closeModal(returnFocus) {
                overlay.classList.add('hidden');
                modal.classList.add('hidden');
                modal.setAttribute('data-open', 'false');
                if (titleInput) titleInput.value = '';
                if (bodyInput) bodyInput.value = '';
                document.removeEventListener('keydown', onKeydown);
                if (returnFocus === false) return;
                if (lastFocused && lastFocused.focus) lastFocused.focus();
            }

            function onKeydown(e) {
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') {
                    e.preventDefault();
                    closeModal();
                    return;
                }
                if (e.key !== 'Tab') return;
                var targets = focusableIn(modal);
                if (!targets.length) return;
                var first = targets[0];
                var last = targets[targets.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }

            Array.prototype.forEach.call(triggers, function (trigger) {
                trigger.addEventListener('click', function () {
                    openModal();
                });
            });
            if (cancelBtn) cancelBtn.addEventListener('click', function () { closeModal(); });
            overlay.addEventListener('click', function () { closeModal(); });
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });

            if (hasErrors) {
                openModal();
            }
        })();
    </script>

    <script>
        (function () {
            var toggle = document.getElementById('sidebar-toggle');
            var sidebar = document.getElementById('forum-sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var closeBtn = document.getElementById('sidebar-close');
            if (!toggle || !sidebar) return;

            var lastFocused = null;

            function isMobile() {
                return window.matchMedia('(max-width: 767px)').matches;
            }

            function focusableIn(container) {
                return Array.prototype.slice.call(
                    container.querySelectorAll('a[href], button:not([disabled]), input, [tabindex]:not([tabindex="-1"])')
                ).filter(function (el) {
                    return el.offsetParent !== null;
                });
            }

            function openDrawer() {
                if (!isMobile()) return;
                lastFocused = document.activeElement;
                sidebar.classList.remove('hidden');
                sidebar.classList.add('fixed', 'inset-y-0', 'left-0', 'z-40', 'w-[260px]', 'overflow-y-auto', 'shadow-lg');
                if (overlay) overlay.classList.remove('hidden');
                toggle.setAttribute('aria-expanded', 'true');
                toggle.setAttribute('aria-label', 'Fechar menu de fóruns');
                var targets = focusableIn(sidebar);
                if (closeBtn) closeBtn.focus();
                else if (targets.length) targets[0].focus();
                document.addEventListener('keydown', onKeydown);
            }

            function closeDrawer(returnFocus) {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('fixed', 'inset-y-0', 'left-0', 'z-40', 'w-[260px]', 'overflow-y-auto', 'shadow-lg');
                if (overlay) overlay.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Abrir menu de fóruns');
                document.removeEventListener('keydown', onKeydown);
                if (returnFocus === false) return;
                if (lastFocused && lastFocused.focus) lastFocused.focus();
                else toggle.focus();
            }

            function onKeydown(e) {
                if (e.key === 'Escape') {
                    closeDrawer();
                    return;
                }
                if (e.key !== 'Tab') return;
                var targets = focusableIn(sidebar);
                if (!targets.length) return;
                var first = targets[0];
                var last = targets[targets.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }

            toggle.addEventListener('click', function () {
                var expanded = toggle.getAttribute('aria-expanded') === 'true';
                if (expanded) closeDrawer();
                else openDrawer();
            });
            if (closeBtn) closeBtn.addEventListener('click', function () { closeDrawer(); });
            if (overlay) overlay.addEventListener('click', function () { closeDrawer(); });
            window.addEventListener('resize', function () {
                if (!isMobile() && toggle.getAttribute('aria-expanded') === 'true') closeDrawer(false);
            });
        })();
    </script>

    <script>
        (function () {
            function triggerFor(formId) {
                return document.querySelector('[data-toggle-reply][data-target="' + formId + '"]');
            }

            function openReplyForm(form, trigger) {
                if (!form) return;
                form.removeAttribute('hidden');
                var btn = trigger || (form.id ? triggerFor(form.id) : null);
                if (btn) btn.setAttribute('aria-expanded', 'true');
                var field = form.querySelector('textarea[name="comment"]');
                if (field && field.focus) field.focus();
            }

            function closeReplyForm(form, trigger) {
                if (!form || form.hasAttribute('hidden')) return;
                form.setAttribute('hidden', '');
                var btn = trigger || (form.id ? triggerFor(
                    form.id) : null);
                if (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                    if (btn.focus) btn.focus();
                }
            }

            document.addEventListener('click', function (e) {
                var toggle = e.target.closest('[data-toggle-reply]');
                if (toggle) {
                    var form = document.getElementById(toggle.getAttribute('data-target'));
                    if (!form) return;
                    if (form.hasAttribute('hidden')) openReplyForm(form, toggle);
                    else closeReplyForm(form, toggle);
                    return;
                }

                var hider = e.target.closest('[data-hide-comments]');
                if (hider) {
                    var section = document.getElementById(hider.getAttribute('data-target'));
                    var shower = hider.getAttribute('data-show') ? document.getElementById(hider.getAttribute('data-show')) : null;
                    if (section) section.setAttribute('hidden', '');
                    hider.setAttribute('aria-expanded', 'false');
                    hider.setAttribute('hidden', '');
                    if (shower) {
                        shower.removeAttribute('hidden');
                        shower.setAttribute('aria-expanded', 'true');
                        if (shower.focus) shower.focus();
                    }
                    return;
                }

                var shower = e.target.closest('[data-show-comments]');
                if (shower) {
                    var sectionShow = document.getElementById(shower.getAttribute('data-target'));
                    var hiderBtn = shower.getAttribute('data-hide') ? document.getElementById(shower.getAttribute('data-hide')) : null;
                    if (sectionShow) sectionShow.removeAttribute('hidden');
                    shower.setAttribute('aria-expanded', 'false');
                    shower.setAttribute('hidden', '');
                    if (hiderBtn) {
                        hiderBtn.removeAttribute('hidden');
                        hiderBtn.setAttribute('aria-expanded', 'true');
                        if (hiderBtn.focus) hiderBtn.focus();
                    }
                    return;
                }

                var loader = e.target.closest('[data-load-comments]');
                if (loader) {
                    var postId = loader.getAttribute('data-post');
                    var next = loader.getAttribute('data-next') || '2';
                    var list = document.getElementById(loader.getAttribute('data-target'));
                    if (!loader.dataset.label) loader.dataset.label = loader.textContent;
                    loader.setAttribute('disabled', '');
                    fetch('/posts/' + postId + '/comments?page=' + next, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(function (res) {
                        if (!res.ok) throw new Error('http ' + res.status);
                        return res.json();
                    }).then(function (data) {
                        if (list && data.html) {
                            var tmp = document.createElement('div');
                            tmp.innerHTML = data.html;
                            var node = tmp.firstChild;
                            while (node) {
                                var current = node;
                                node = node.nextSibling;
                                // Anti-drift: ignora nós já presentes (ids comment-/reply-).
                                if (current.id && document.getElementById(current.id)) continue;
                                list.appendChild(current);
                            }
                        }
                        if (data.has_more && data.next_page) {
                            loader.setAttribute('data-next', String(data.next_page));
                            loader.textContent = loader.dataset.label;
                            loader.removeAttribute('disabled');
                        } else {
                            try { list.focus({ preventScroll: true }); } catch (err) {}
                            loader.remove();
                        }
                    }).catch(function () {
                        loader.removeAttribute('disabled');
                        loader.textContent = 'Não foi possível carregar. Tentar de novo.';
                    });
                    return;
                }

                var closer = e.target.closest('[data-close-reply]');
                if (closer) {
                    var parent = closer.closest('[data-comment-form]');
                    closeReplyForm(parent, parent && parent.id ? triggerFor(parent.id) : null);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                var active = document.activeElement;
                var openForm = active && active.closest ? active.closest('[data-comment-form]') : null;
                if (openForm && !openForm.hasAttribute('hidden')) {
                    e.preventDefault();
                    closeReplyForm(openForm, openForm.id ? triggerFor(openForm.id) : null);
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                var autoOpen = document.querySelector('[data-comment-form][data-auto-open="true"]');
                if (!autoOpen) return;
                autoOpen.removeAttribute('hidden');
                var btn = autoOpen.id ? triggerFor(autoOpen.id) : null;
                if (btn) btn.setAttribute('aria-expanded', 'true');
                var field = autoOpen.querySelector('textarea[name="comment"]');
                if (field && field.focus) field.focus();
            });

            function syncCounter(textarea) {
                var counterId = textarea.getAttribute('data-char-counter');
                if (!counterId) return;
                var counter = document.getElementById(counterId);
                if (!counter) return;
                var max = parseInt(textarea.getAttribute('maxlength') || '300', 10);
                counter.textContent = String(textarea.value.length) + '/' + String(max);
            }

            document.addEventListener('input', function (e) {
                var t = e.target && e.target.closest ? e.target.closest('textarea[data-char-counter]') : null;
                if (t) syncCounter(t);
            });

            document.addEventListener('DOMContentLoaded', function () {
                Array.prototype.forEach.call(document.querySelectorAll('textarea[data-char-counter]'), function (t) {
                    syncCounter(t);
                });
            });
        })();
    </script>

    <script>
        (function () {
            const searchField = document.querySelectorAll('[id^="global-search"]');

            let timer =  null;
            let abortController = null;
            
            searchField.forEach(element => {
                element.addEventListener('input', function (e) {
                    clearTimeout(timer);

                    timer = setTimeout(async () => {
                        if (abortController) {
                            abortController.abort();
                        }

                        abortController = new AbortController();

                        const feedContainer = document.querySelector('#feed-container');
                        const feedList = document.querySelector('#feed-list');
                        const messageNotFound = document.querySelector('#message-not-found');
                        const searchFeedback = document.querySelector('#search-feedback');

                        try {
                            const response = await fetch(`/?q=${encodeURIComponent(e.target.value)}`, {
                                headers: {'X-requested-With': 'XMLHttpRequest'}, 
                                signal: abortController.signal
                            });

                            if (!response.ok) {
                                throw new Error("Falha na resposta do servidor."); 
                            }

                            const data = await response.json();

                            feedContainer.innerHTML = data.html;

                            if (data.q && data.q.trim() !== '') {
                                const rotulo = data.total === 1 ? 'post' : 'posts';
                                searchFeedback.textContent = `Resultados para “${data.q}” · ${data.total} ${rotulo}`;
                            } else {
                                searchFeedback.textContent = 'Acompanhe as novidades da comunidade.';
                            }

                        } catch (error) {
                            if (error.name === 'AbortError') {
                                return;
                            }
                            else {
                                messageNotFound.toggleAttribute('hidden');
                                feedList.toggleAttribute('hidden');
                            }
                        } finally {
                            abortController = null;
                        }
                        
                    }, 600);
                })
            });
        })()
    </script>
</body>
</html>
