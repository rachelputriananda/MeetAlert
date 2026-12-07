// MeetAlert: menu, mesin suara alarm, dan spanduk alarm untuk semua halaman aplikasi.
// Dulu kode ini tersalin di dashboard, daftar kegiatan, dan halaman notifikasi.
(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // ---------- Menu ----------
    document.querySelectorAll('[data-menu-button]').forEach(function (button) {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        if (!panel) return;

        function close() {
            panel.hidden = true;
            button.setAttribute('aria-expanded', 'false');
        }

        button.addEventListener('click', function (event) {
            event.stopPropagation();
            const open = panel.hidden;
            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
            if (open) panel.querySelector('a, button')?.focus();
        });

        document.addEventListener('click', function (event) {
            if (!panel.hidden && !panel.contains(event.target)) close();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !panel.hidden) {
                close();
                button.focus();
            }
        });
    });

    // ---------- Mesin suara ----------
    const KEY_ENABLED = 'meetAlertSoundEnabled';
    const KEY_CHOICE = 'meetAlertSoundChoice';

    let audioContext = null;
    let loopTimer = null;
    let ringing = false;

    const classic = new Audio('/alarm2.mp3');
    classic.loop = true;

    const preview = new Audio('/alarm2.mp3');
    let previewBus = null;
    let routeBus = null;
    let previewKind = null;
    let previewTimer = null;

    function context() {
        if (!audioContext) {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) throw new Error('Browser tidak mendukung Web Audio API.');
            audioContext = new Ctx();
        }

        if (audioContext.state !== 'running') {
            audioContext.resume();
        }

        return audioContext;
    }

    function tone(freq, at, length, type, volume, sweepTo) {
        const ctx = context();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        const start = ctx.currentTime + at;

        osc.type = type;
        osc.frequency.setValueAtTime(freq, start);

        if (sweepTo) {
            osc.frequency.exponentialRampToValueAtTime(sweepTo, start + length);
        }

        gain.gain.setValueAtTime(0.001, start);
        gain.gain.exponentialRampToValueAtTime(volume, start + 0.04);
        gain.gain.exponentialRampToValueAtTime(0.001, start + length);

        osc.connect(gain);
        gain.connect(routeBus || ctx.destination);

        osc.start(start);
        osc.stop(start + length + 0.05);
    }

    function bell(freq, at, length, volume, ratios) {
        (ratios || [[1, 1], [2.76, 0.35], [5.4, 0.12]]).forEach(function (r, i) {
            tone(freq * r[0], at, length / (i + 1), 'sine', volume * r[1]);
        });
    }

    const LOOP = {
        dingdong: 3000,
        gamelan: 2700,
        sonar: 2600
    };

    function pattern(kind) {
        if (kind === 'denting') {
            tone(1046, 0, 0.9, 'sine', 0.20);
            tone(1318, 0.05, 0.8, 'sine', 0.10);
            tone(1567, 0.65, 0.9, 'sine', 0.17);
            tone(1318, 1.15, 0.9, 'sine', 0.12);

        } else if (kind === 'digital') {
            tone(880, 0, 0.25, 'square', 0.09);
            tone(1174, 0.35, 0.25, 'square', 0.09);
            tone(880, 0.75, 0.25, 'square', 0.09);
            tone(1174, 1.1, 0.4, 'square', 0.09);

        } else if (kind === 'lembut') {
            tone(523, 0, 0.9, 'sine', 0.16);
            tone(659, 0.4, 0.9, 'sine', 0.13);
            tone(784, 0.8, 1.1, 'sine', 0.12);
            tone(659, 1.3, 1.0, 'sine', 0.10);

        } else if (kind === 'marimba') {
            [[523.25, 0], [659.25, 0.18], [783.99, 0.36], [1046.5, 0.54], [783.99, 0.9], [1046.5, 1.08]].forEach(function (n) {
                tone(n[0], n[1], 0.45, 'triangle', 0.2);
                tone(n[0] * 4, n[1], 0.12, 'sine', 0.04);
            });

        } else if (kind === 'gamelan') {
            const slendro = [294, 337, 386, 446, 512, 588];

            [[2, 0], [3, 0.3], [4, 0.6], [3, 0.9], [2, 1.3], [0, 1.6]].forEach(function (n) {
                bell(slendro[n[0]], n[1], 1.6, 0.16);
            });

        } else if (kind === 'dingdong') {
            bell(659.25, 0, 1.6, 0.22, [[1, 1], [2, 0.3], [3, 0.1]]);
            bell(523.25, 0.55, 2.1, 0.22, [[1, 1], [2, 0.3], [3, 0.1]]);

        } else if (kind === 'kicau') {
            [0, 0.14, 0.28, 1.0, 1.14, 1.28, 1.42].forEach(function (t, i) {
                tone(2300 + (i % 2) * 300, t, 0.09, 'sine', 0.09, 3700);
            });

        } else if (kind === 'radar') {
            [0, 0.4, 0.8, 1.2].forEach(function (t) {
                tone(700, t, 0.3, 'triangle', 0.14, 1300);
            });

        } else if (kind === 'kotakmusik') {
            [1318.5, 1568, 2093, 1760, 1568, 1318.5, 1568].forEach(function (f, i) {
                bell(f, i * 0.22, 0.7, 0.1, [[1, 1], [3, 0.15]]);
            });

        } else if (kind === 'sonar') {
            [0, 1.3].forEach(function (t) {
                tone(1200, t, 1.2, 'sine', 0.2);
                tone(1200, t + 0.35, 0.9, 'sine', 0.06);
            });
        }
    }

    const Sound = {
        enabled: function () {
            return localStorage.getItem(KEY_ENABLED) === 'true';
        },

        choice: function () {
            return localStorage.getItem(KEY_CHOICE) || 'klasik';
        },

        setChoice: function (kind) {
            localStorage.setItem(KEY_CHOICE, kind);
        },

        enable: async function () {
            const ctx = context();

            if (ctx.state !== 'running') {
                await ctx.resume();
            }

            localStorage.setItem(KEY_ENABLED, 'true');
            startPolling();
        },

        playing: function () {
            return previewKind;
        },

        stopPreview: function () {
            clearTimeout(previewTimer);
            preview.pause();
            preview.currentTime = 0;

            if (previewBus) {
                const bus = previewBus;
                bus.gain.setTargetAtTime(0, audioContext.currentTime, 0.02);
                setTimeout(function () {
                    bus.disconnect();
                }, 150);

                previewBus = null;
            }

            if (previewKind) {
                previewKind = null;
                document.dispatchEvent(new CustomEvent('meetalert:preview', {
                    detail: null
                }));
            }
        },

        preview: async function (kind) {
            Sound.stop();
            Sound.stopPreview();
            previewKind = kind;

            const announce = function (ms) {
                document.dispatchEvent(new CustomEvent('meetalert:preview', {
                    detail: {
                        kind: kind,
                        duration: ms
                    }
                }));
            };

            const done = function () {
                if (previewKind === kind) Sound.stopPreview();
            };

            try {
                if (kind === 'klasik') {
                    preview.onended = done;
                    await preview.play();
                    announce(isFinite(preview.duration) ? preview.duration * 1000 : 3000);

                } else {
                    announce((LOOP[kind] || 2200) + 400);

                    const ctx = context();
                    previewBus = ctx.createGain();
                    previewBus.connect(ctx.destination);
                    routeBus = previewBus;

                    pattern(kind);

                    routeBus = null;
                    previewTimer = setTimeout(done, (LOOP[kind] || 2200) + 400);
                }

            } catch (error) {
                done();
                throw error;
            }
        },

        start: async function () {
            if (!Sound.enabled() || ringing) return;

            Sound.stopPreview();
            ringing = true;

            try {
                const kind = Sound.choice();

                if (kind === 'klasik') {
                    await classic.play();

                } else {
                    pattern(kind);
                    loopTimer = setInterval(function () {
                        pattern(kind);
                    }, LOOP[kind] || 2200);
                }

            } catch (error) {
                console.log('Alarm belum bisa diputar:', error);
                ringing = false;
            }
        },

        stop: function () {
            classic.pause();
            classic.currentTime = 0;

            if (loopTimer) {
                clearInterval(loopTimer);
                loopTimer = null;
            }

            ringing = false;
        }
    };

    window.MeetAlertSound = Sound;

    // ---------- Konfirmasi aksi berbahaya ----------
    const confirmBox = document.getElementById('confirmDialog');

    if (confirmBox && typeof confirmBox.showModal === 'function') {
        let pending = null;
        const okButton = confirmBox.querySelector('[data-confirm-ok]');

        document.addEventListener('submit', function (event) {
            const form = event.target;

            if (!form.matches('form[data-confirm]') || form.dataset.confirmed === '1') return;

            event.preventDefault();
            pending = form;

            confirmBox.querySelector('#confirmTitle').textContent = form.dataset.confirm;
            confirmBox.querySelector('#confirmText').textContent = form.dataset.confirmText || '';
            okButton.textContent = form.dataset.confirmOk || 'Lanjutkan';
            okButton.disabled = false;

            const icon = form.dataset.confirmIcon || 'trash';
            confirmBox.dataset.tone = icon;

            confirmBox.querySelectorAll('[data-confirm-icon]').forEach(function (el) {
                el.hidden = el.dataset.confirmIcon !== icon;
            });

            confirmBox.showModal();
            confirmBox.querySelector('[data-confirm-cancel]').focus();
        }, true);

        okButton.addEventListener('click', function () {
            if (!pending) return;

            okButton.disabled = true;
            confirmBox.querySelector('[data-confirm-cancel]').disabled = true;
            okButton.innerHTML = '<span class="spinner" aria-hidden="true"></span>';
            okButton.append(pending.dataset.confirmBusy || 'Menghapus...');
            pending.dataset.confirmed = '1';

            pending.requestSubmit ? pending.requestSubmit() : pending.submit();
        });

        confirmBox.querySelector('[data-confirm-cancel]').addEventListener('click', function () {
            confirmBox.close();
        });

        confirmBox.addEventListener('click', function (event) {
            if (event.target === confirmBox) confirmBox.close();
        });

        confirmBox.addEventListener('close', function () {
            pending = null;
            confirmBox.querySelector('[data-confirm-cancel]').disabled = false;
        });
    }

    // ---------- Notifikasi HP (Web Push) ----------
    const body = document.body.dataset;

    function vapidKey(base64) {
        const padding = '='.repeat((4 - base64.length % 4) % 4);
        const raw = atob((base64 + padding).replace(/-/g, '+').replace(/_/g, '/'));

        return Uint8Array.from([...raw].map(function (c) {
            return c.charCodeAt(0);
        }));
    }

    async function saveSubscription(subscription) {
        const response = await fetch(body.pushStore, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify(subscription.toJSON())
        });

        if (!response.ok) {
            throw new Error('Server gagal menyimpan perangkat (HTTP ' + response.status + ').');
        }
    }

    const Push = {
        supported: function () {
            return 'serviceWorker' in navigator &&
                'PushManager' in window &&
                'Notification' in window;
        },

        permission: function () {
            return Push.supported() ? Notification.permission : 'unsupported';
        },

        enable: async function () {
            if (!Push.supported()) {
                throw new Error('Browser ini belum mendukung notifikasi. Di iPhone, pasang MeetAlert ke Layar Utama dulu.');
            }

            if (!body.vapid) {
                throw new Error('Kunci notifikasi server belum diatur. Hubungi admin.');
            }

            let permission = Notification.permission;

            if (permission === 'default') {
                permission = await Notification.requestPermission();
            }

            if (permission !== 'granted') {
                throw new Error('Izin notifikasi ditolak. Buka pengaturan situs di browser untuk mengizinkan.');
            }

            await navigator.serviceWorker.register('/service-worker.js');

            const registration = await navigator.serviceWorker.ready;
            let subscription = await registration.pushManager.getSubscription();

            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: vapidKey(body.vapid)
                });
            }

            await saveSubscription(subscription);
        },

        check: async function () {
            if (Push.permission() !== 'granted') return false;

            const registration = await navigator.serviceWorker.ready;
            const subscription = await registration.pushManager.getSubscription();

            if (!subscription) return false;

            await saveSubscription(subscription);
            return true;
        }
    };

    window.MeetAlertPush = Push;

    // ---------- Status Google Calendar ----------
    const Google = {
        load: async function (fresh) {
            const response = await fetch(body.googleStatus + (fresh ? '?fresh=1' : ''), {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) throw new Error('HTTP ' + response.status);

            return response.json();
        },

        paint: function (status) {
            document.querySelectorAll('[data-google-status]').forEach(function (el) {
                el.dataset.state = status ? (status.connected ? 'on' : 'off') : 'unknown';

                const text = el.querySelector('[data-google-text]');
                if (text) {
                    text.textContent = status
                        ? (status.connected ? 'Terhubung' : 'Tidak terhubung')
                        : 'Belum diperiksa';
                }

                const reason = el.querySelector('[data-google-reason]');
                if (reason) {
                    reason.textContent = status
                        ? status.reason
                        : 'Status belum bisa diperiksa. Coba lagi.';
                }
            });
        },

        refresh: async function (fresh) {
            try {
                const status = await Google.load(fresh);
                Google.paint(status);
                return status;

            } catch (error) {
                Google.paint(null);
                return null;
            }
        }
    };

    window.MeetAlertGoogle = Google;

    if (body.googleStatus && document.querySelector('[data-google-status]')) {
        Google.refresh(false);
    }

    // ---------- Saat aplikasi dibuka ----------
    const welcome = document.getElementById('welcome');

    if (welcome && typeof welcome.showModal === 'function') {
        const askedKey = 'meetAlertGoogleAsked:' + body.user;

        const steps = {
            google: welcome.querySelector('[data-step="google"]'),
            perms: welcome.querySelector('[data-step="perms"]')
        };

        function permsPending() {
            return Push.permission() !== 'granted' || !Sound.enabled();
        }

        function paintPerms() {
            const push = Push.permission();
            const pushRow = welcome.querySelector('[data-perm="push"]');
            const soundRow = welcome.querySelector('[data-perm="sound"]');

            const pushText = {
                granted: 'Sudah diizinkan.',
                default: 'Supaya pengingat tetap masuk walau aplikasi ditutup.',
                denied: 'Diblokir. Buka pengaturan situs di browser, lalu izinkan Notifikasi.',
                unsupported: 'Belum didukung di sini. Di iPhone, pasang MeetAlert ke Layar Utama dulu.'
            }[push];

            pushRow.dataset.state = push === 'granted' ? 'on' : 'off';
            pushRow.querySelector('[data-perm-text]').textContent = pushText;
            pushRow.querySelector('button').hidden = push !== 'default';

            soundRow.dataset.state = Sound.enabled() ? 'on' : 'off';
            soundRow.querySelector('[data-perm-text]').textContent = Sound.enabled()
                ? 'Sudah aktif di perangkat ini.'
                : 'Supaya alarm berbunyi saat halaman MeetAlert terbuka.';

            soundRow.querySelector('button').hidden = Sound.enabled();
        }

        function show(step) {
            steps.google.hidden = step !== 'google';
            steps.perms.hidden = step !== 'perms';

            if (step === 'perms') paintPerms();
            if (!welcome.open) welcome.showModal();

            const first = welcome.querySelector('[data-step="' + step + '"] .btn-primary:not([hidden])');
            if (first) first.focus();
        }

        function nextAfterGoogle() {
            localStorage.setItem(askedKey, 'yes');

            if (permsPending() && !sessionStorage.getItem('meetAlertPermsLater')) {
                show('perms');
            } else {
                welcome.close();
            }
        }

        welcome.querySelector('[data-google-connect]').addEventListener('click', function () {
            localStorage.setItem(askedKey, 'yes');
        });

        welcome.querySelector('[data-google-later]').addEventListener('click', nextAfterGoogle);

        welcome.querySelector('[data-perm="push"] button').addEventListener('click', async function (event) {
            const button = event.currentTarget;
            button.disabled = true;

            try {
                await Push.enable();

            } catch (error) {
                welcome.querySelector('[data-perm="push"] [data-perm-text]').textContent = error.message;
                button.disabled = false;
                return;
            }

            button.disabled = false;
            paintPerms();
        });

        welcome.querySelector('[data-perm="sound"] button').addEventListener('click', async function (event) {
            const button = event.currentTarget;
            button.disabled = true;

            try {
                await Sound.enable();

            } catch (error) {
                welcome.querySelector('[data-perm="sound"] [data-perm-text]').textContent =
                    'Gagal mengaktifkan suara. Coba ketuk lagi.';
            }

            button.disabled = false;
            paintPerms();
        });

        welcome.querySelector('[data-perms-done]').addEventListener('click', function () {
            if (permsPending()) {
                sessionStorage.setItem('meetAlertPermsLater', 'yes');
            }

            welcome.close();
        });

        welcome.addEventListener('cancel', function () {
            if (!steps.google.hidden) {
                localStorage.setItem(askedKey, 'yes');
            }

            sessionStorage.setItem('meetAlertPermsLater', 'yes');
        });

        if (body.googleReady === '1' && body.hasGoogle !== '1' && !localStorage.getItem(askedKey)) {
            show('google');

        } else if (permsPending() && !sessionStorage.getItem('meetAlertPermsLater')) {
            show('perms');
        }
    }

    // ---------- Spanduk alarm ----------
    const banner = document.getElementById('ringing');
    const checkUrl = document.body.dataset.checkAlarm;

    let current = [];
    let checking = false;
    let pollTimer = null;

    function showBanner(items) {
        if (!banner) return;

        current = items;

        if (!items.length) {
            banner.hidden = true;
            return;
        }

        banner.querySelector('[data-ringing-msg]').textContent =
            items.length > 1
                ? items[0].message + ' (dan ' + (items.length - 1) + ' pengingat lain)'
                : items[0].message;

        if (banner.hidden) {
            banner.hidden = false;
            banner.querySelector('[data-ringing-stop]').focus({ preventScroll: true });
        }
    }

    async function act(kind) {
        const buttons = banner.querySelectorAll('button');
        buttons.forEach(function (b) {
            b.disabled = true;
        });

        try {
            await Promise.all(current.map(function (item) {
                return fetch('/notifications/' + item.id + '/' + kind, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'text/html'
                    }
                });
            }));

            Sound.stop();
            showBanner([]);

        } catch (error) {
            banner.querySelector('[data-ringing-msg]').textContent =
                'Gagal menghubungi server. Periksa koneksi lalu coba lagi.';

        } finally {
            buttons.forEach(function (b) {
                b.disabled = false;
            });
        }
    }

    if (banner) {
        banner.querySelector('[data-ringing-stop]').addEventListener('click', function () {
            act('matikan');
        });

        banner.querySelector('[data-ringing-snooze]').addEventListener('click', function () {
            act('tunda');
        });
    }

    async function check() {
        if (checking || !checkUrl) return;

        checking = true;

        try {
            const response = await fetch(checkUrl, {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('HTTP ' + response.status);

            const items = await response.json();
            showBanner(items);

            if (items.length) {
                await Sound.start();
            } else {
                Sound.stop();
            }

        } catch (error) {
            console.log('Pemeriksaan alarm gagal:', error);

        } finally {
            checking = false;
        }
    }

    function startPolling() {
        if (!checkUrl) return;

        clearInterval(pollTimer);
        check();

        pollTimer = setInterval(check, Sound.enabled() ? 3000 : 5000);
    }

    if (checkUrl) {
        startPolling();

        // Coba pulihkan suara ketika aplikasi kembali dibuka.
        document.addEventListener('visibilitychange', async function () {
            if (!document.hidden) {
                try {
                    if (audioContext && audioContext.state !== 'running') {
                        await audioContext.resume();
                    }
                } catch (error) {
                    console.log('AudioContext gagal dipulihkan:', error);
                }

                check();
            }
        });
    }

    // ---------- Pesan dari Service Worker ----------
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.addEventListener('message', function (event) {
            if (event.data && event.data.type === 'MEETALERT_ALARM') {
                Sound.start();
                check();
            }
        });
    }
})();