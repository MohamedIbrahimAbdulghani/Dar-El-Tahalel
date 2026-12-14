/**
 * Dar El-Tahalel Live Pulse Module
 *
 * Polls `/dashboard/pulse` every 10 seconds while the browser tab is visible,
 * pauses when hidden, polls immediately on tab return, and backs off on errors.
 *
 * How future modules register for live updates:
 *   document.addEventListener('DOMContentLoaded', function () {
 *       if (window.DarElTahalelPulse) {
 *           window.DarElTahalelPulse.register('my_resource_key', function (payload) {
 *               // Reload DataTable, refresh cards, etc.
 *           });
 *       }
 *   });
 */
(function () {
    'use strict';

    var BASE_INTERVAL_MS = 10000;
    var MAX_INTERVAL_MS = 60000;
    var SOUND_STORAGE_KEY = 'dar_el_tahalel_sound_muted';

    var configEl = document.getElementById('livePulseConfig');
    if (!configEl) {
        return;
    }

    var pulseUrl = configEl.getAttribute('data-pulse-url');
    var notificationsIndexUrl = configEl.getAttribute('data-notifications-url');
    var groupedTitleTemplate = configEl.getAttribute('data-grouped-title') || ':count new notifications';
    var groupedBody = configEl.getAttribute('data-grouped-body') || '';
    var soundOnLabel = configEl.getAttribute('data-sound-on') || 'Sound On';
    var soundMutedLabel = configEl.getAttribute('data-sound-muted') || 'Sound Muted';
    var initialCursor = configEl.getAttribute('data-initial-cursor') || '';

    var currentDelay = BASE_INTERVAL_MS;
    var pollTimer = null;
    var cursor = initialCursor;
    var lastMarkers = null;
    var seenIds = new Set();
    var registry = new Map();
    var pendingKeys = new Set();

    var audioCtx = null;
    var audioUnlocked = false;

    function isMuted() {
        return localStorage.getItem(SOUND_STORAGE_KEY) === 'true';
    }

    function setMuted(muted) {
        localStorage.setItem(SOUND_STORAGE_KEY, muted ? 'true' : 'false');
        syncSoundButton();
    }

    function syncSoundButton() {
        var btn = document.getElementById('bellSoundToggleBtn');
        var icon = document.getElementById('bellSoundIcon');
        var label = document.getElementById('bellSoundLabel');
        if (!btn) {
            return;
        }
        var muted = isMuted();
        if (icon) {
            icon.className = muted ? 'fa-solid fa-volume-xmark text-muted-brand' : 'fa-solid fa-volume-high text-brand-blue';
        }
        if (label) {
            label.textContent = muted ? soundMutedLabel : soundOnLabel;
        }
        btn.setAttribute('aria-pressed', muted ? 'true' : 'false');
    }

    function unlockAudio() {
        if (audioUnlocked) {
            return;
        }
        try {
            var AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) {
                return;
            }
            if (!audioCtx) {
                audioCtx = new AudioCtx();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            audioUnlocked = true;
        } catch (e) {
            // Ignore audio restrictions
        }
    }

    function playNotificationSound() {
        if (isMuted()) {
            return;
        }
        try {
            var AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) {
                return;
            }
            if (!audioCtx) {
                audioCtx = new AudioCtx();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            var now = audioCtx.currentTime;
            var tones = [587.33, 880.0];
            tones.forEach(function (freq, idx) {
                var osc = audioCtx.createOscillator();
                var gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, now + idx * 0.12);
                gain.gain.setValueAtTime(0.001, now + idx * 0.12);
                gain.gain.exponentialRampToValueAtTime(0.08, now + idx * 0.12 + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.12 + 0.14);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now + idx * 0.12);
                osc.stop(now + idx * 0.12 + 0.15);
            });
        } catch (e) {
            // Audio blocked or unsupported
        }
    }

    function isUserBusy() {
        if (document.querySelector('.modal.show')) {
            return true;
        }
        var active = document.activeElement;
        if (!active) {
            return false;
        }
        var tag = active.tagName;
        return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || active.isContentEditable;
    }

    function runOrQueueCallback(key, payload) {
        if (!registry.has(key)) {
            return;
        }
        if (isUserBusy()) {
            pendingKeys.add(key);
            return;
        }
        registry.get(key).forEach(function (cb) {
            try {
                cb(payload);
            } catch (e) {
                // Keep other callbacks running
            }
        });
    }

    function flushPending() {
        if (pendingKeys.size === 0 || isUserBusy()) {
            return;
        }
        var keys = Array.from(pendingKeys);
        pendingKeys.clear();
        keys.forEach(function (key) {
            runOrQueueCallback(key, null);
        });
    }

    function escapeText(value) {
        var div = document.createElement('div');
        div.textContent = value == null ? '' : String(value);
        return div.innerHTML;
    }

    function showBootstrapToast(iconClass, colorClass, title, message, targetUrl) {
        var container = document.getElementById('liveToastContainer');
        if (!container || typeof bootstrap === 'undefined') {
            return;
        }

        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var toastEl = document.createElement('div');
        toastEl.className = 'toast lab-card border-0 shadow-lg mb-2';
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');
        toastEl.style.cursor = 'pointer';

        toastEl.innerHTML =
            '<div class="toast-header border-bottom bg-transparent">' +
                '<i class="fa-solid ' + escapeText(iconClass) + ' ' + escapeText(colorClass) + ' me-2"></i>' +
                '<strong class="me-auto small">' + escapeText(title) + '</strong>' +
                '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>' +
            '</div>' +
            '<div class="toast-body small text-muted-brand">' + escapeText(message) + '</div>';

        container.appendChild(toastEl);

        var toastInstance = new bootstrap.Toast(toastEl, {
            animation: !reducedMotion,
            autohide: false
        });

        var hideTimeout = null;
        function scheduleHide() {
            clearTimeout(hideTimeout);
            hideTimeout = setTimeout(function () {
                toastInstance.hide();
            }, 6000);
        }

        toastEl.addEventListener('mouseenter', function () {
            clearTimeout(hideTimeout);
        });
        toastEl.addEventListener('mouseleave', function () {
            scheduleHide();
        });
        toastEl.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('btn-close')) {
                return;
            }
            if (targetUrl) {
                window.location.href = targetUrl;
            }
        });
        toastEl.addEventListener('hidden.bs.toast', function () {
            clearTimeout(hideTimeout);
            toastEl.remove();
        });

        toastInstance.show();
        scheduleHide();
    }

    function handleNewNotifications(items) {
        if (!Array.isArray(items) || items.length === 0) {
            return;
        }

        var unseen = items.filter(function (item) {
            if (!item || !item.id || seenIds.has(item.id)) {
                return false;
            }
            seenIds.add(item.id);
            return true;
        });

        if (unseen.length === 0) {
            return;
        }

        playNotificationSound();

        if (unseen.length > 3) {
            var groupedTitle = groupedTitleTemplate.replace(':count', String(unseen.length));
            showBootstrapToast('fa-bell', 'text-brand-blue', groupedTitle, groupedBody, notificationsIndexUrl);
            return;
        }

        unseen.forEach(function (item) {
            showBootstrapToast(
                item.icon || 'fa-bell',
                item.color_class || 'text-brand-blue',
                item.title || '',
                item.message || '',
                item.show_url || notificationsIndexUrl
            );
        });
    }

    function poll() {
        if (document.visibilityState !== 'visible' || !pulseUrl) {
            return;
        }

        var url = new URL(pulseUrl, window.location.origin);
        if (cursor) {
            url.searchParams.set('since', cursor);
        }

        fetch(url.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Pulse failed');
            }
            return response.json();
        })
        .then(function (data) {
            currentDelay = BASE_INTERVAL_MS;

            if (data.cursor) {
                cursor = data.cursor;
            }

            if (Array.isArray(data.new_notifications) && data.new_notifications.length > 0) {
                handleNewNotifications(data.new_notifications);
            }

            if (data.markers) {
                if (lastMarkers !== null) {
                    Object.keys(data.markers).forEach(function (key) {
                        if (lastMarkers[key] !== data.markers[key]) {
                            runOrQueueCallback(key, data);
                        }
                    });
                }
                lastMarkers = data.markers;
            }

            scheduleNext();
        })
        .catch(function () {
            currentDelay = Math.min(currentDelay * 2, MAX_INTERVAL_MS);
            scheduleNext();
        });
    }

    function scheduleNext() {
        clearTimeout(pollTimer);
        if (document.visibilityState === 'visible') {
            pollTimer = setTimeout(poll, currentDelay);
        }
    }

    document.addEventListener('click', unlockAudio, { once: true });
    document.addEventListener('keydown', unlockAudio, { once: true });

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            currentDelay = BASE_INTERVAL_MS;
            poll();
        } else {
            clearTimeout(pollTimer);
        }
    });

    document.addEventListener('hidden.bs.modal', flushPending);
    document.addEventListener('focusout', function () {
        setTimeout(flushPending, 150);
    });

    document.addEventListener('DOMContentLoaded', function () {
        syncSoundButton();
        var soundBtn = document.getElementById('bellSoundToggleBtn');
        if (soundBtn) {
            soundBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                unlockAudio();
                setMuted(!isMuted());
            });
        }
        scheduleNext();
    });

    window.DarElTahalelPulse = {
        register: function (resourceKey, callback) {
            if (!resourceKey || typeof callback !== 'function') {
                return;
            }
            if (!registry.has(resourceKey)) {
                registry.set(resourceKey, []);
            }
            registry.get(resourceKey).push(callback);
        }
    };
})();
