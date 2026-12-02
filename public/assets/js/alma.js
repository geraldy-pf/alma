/**
 * ALMA Interactive Workspace Script
 * Handles custom dropdown selects (zero native OS dropdown), scrollable modals,
 * dropdown popovers, tabs, live table search, and toast notifications.
 */
(function () {
    'use strict';

    // 1. Custom ALMA Select Enhancer (replaces native browser <select> menus cleanly)
    function closeAllCustomSelects(exceptWrap) {
        document.querySelectorAll('.alma-select-wrap.open').forEach(function (w) {
            if (w !== exceptWrap) {
                w.classList.remove('open', 'drop-up');
            }
        });
    }

    function syncSingleSelect(selectEl) {
        const wrap = selectEl.closest('.alma-select-wrap');
        if (!wrap) return;
        const labelEl = wrap.querySelector('.alma-select-label');
        const optionBtns = wrap.querySelectorAll('.alma-select-option');
        const selectedOpt = selectEl.options[selectEl.selectedIndex] || selectEl.options[0];

        if (labelEl && selectedOpt) {
            labelEl.textContent = selectedOpt.textContent;
        }
        optionBtns.forEach(function (btn) {
            const isSel = btn.getAttribute('data-value') === selectEl.value;
            btn.classList.toggle('selected', isSel);
        });
    }

    window.syncAlmaSelects = function (root) {
        const container = root || document;
        container.querySelectorAll('select.alma-select-native-hidden').forEach(syncSingleSelect);
    };

    function initCustomSelects() {
        document.querySelectorAll('select.form-control').forEach(function (selectEl) {
            if (selectEl.dataset.almaEnhanced === '1') return;
            selectEl.dataset.almaEnhanced = '1';

            const wrap = document.createElement('div');
            wrap.className = 'alma-select-wrap';
            // Preserve custom inline width if set on the <select> (e.g. width:190px)
            if (selectEl.style.width) {
                wrap.style.width = selectEl.style.width;
            }

            selectEl.parentNode.insertBefore(wrap, selectEl);
            wrap.appendChild(selectEl);
            selectEl.classList.add('alma-select-native-hidden');

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'alma-select-trigger';
            trigger.innerHTML =
                '<span class="alma-select-label"></span>' +
                '<svg class="alma-select-chevron" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>';

            const menu = document.createElement('div');
            menu.className = 'alma-select-menu';

            Array.from(selectEl.options).forEach(function (opt) {
                const optBtn = document.createElement('button');
                optBtn.type = 'button';
                optBtn.className = 'alma-select-option';
                optBtn.setAttribute('data-value', opt.value);

                const txtSpan = document.createElement('span');
                txtSpan.textContent = opt.textContent;

                const checkSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                checkSvg.setAttribute('class', 'alma-select-check');
                checkSvg.setAttribute('fill', 'none');
                checkSvg.setAttribute('stroke', 'currentColor');
                checkSvg.setAttribute('stroke-width', '2.5');
                checkSvg.setAttribute('viewBox', '0 0 24 24');
                checkSvg.innerHTML = '<polyline points="20 6 9 17 4 12"/>';

                optBtn.appendChild(txtSpan);
                optBtn.appendChild(checkSvg);

                optBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    selectEl.value = opt.value;
                    syncSingleSelect(selectEl);
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                    wrap.classList.remove('open', 'drop-up');
                });

                menu.appendChild(optBtn);
            });

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const willOpen = !wrap.classList.contains('open');
                closeAllCustomSelects(wrap);
                document.querySelectorAll('.dropdown-menu.open').forEach(function (el) {
                    el.classList.remove('open');
                });

                if (willOpen) {
                    syncSingleSelect(selectEl);
                    // Detect whether menu should open upward (inside modal-body or near viewport bottom)
                    const rect = trigger.getBoundingClientRect();
                    const scrollParent = trigger.closest('.modal-body');
                    const boundaryBottom = scrollParent
                        ? scrollParent.getBoundingClientRect().bottom
                        : window.innerHeight;
                    const spaceBelow = boundaryBottom - rect.bottom;
                    const spaceAbove = rect.top - (scrollParent ? scrollParent.getBoundingClientRect().top : 0);

                    if (spaceBelow < 210 && spaceAbove > spaceBelow) {
                        wrap.classList.add('drop-up');
                    } else {
                        wrap.classList.remove('drop-up');
                    }
                    wrap.classList.add('open');
                } else {
                    wrap.classList.remove('open', 'drop-up');
                }
            });

            selectEl.addEventListener('change', function () {
                syncSingleSelect(selectEl);
            });

            wrap.appendChild(trigger);
            wrap.appendChild(menu);
            syncSingleSelect(selectEl);
        });
    }

    initCustomSelects();

    // 2. Topbar Dropdown toggles (Notification Bell, Period Switcher, Profile Menu)
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.alma-select-wrap')) {
            closeAllCustomSelects(null);
        }

        const trigger = e.target.closest('[data-dropdown-toggle]');
        const insideDropdown = e.target.closest('.dropdown-menu');

        if (trigger) {
            e.stopPropagation();
            closeAllCustomSelects(null);
            const targetId = trigger.getAttribute('data-dropdown-toggle');
            const menu = document.getElementById(targetId);
            document.querySelectorAll('.dropdown-menu.open').forEach(function (el) {
                if (el !== menu) el.classList.remove('open');
            });
            if (menu) menu.classList.toggle('open');
            return;
        }

        if (!insideDropdown) {
            document.querySelectorAll('.dropdown-menu.open').forEach(function (el) {
                el.classList.remove('open');
            });
        }
    });

    // 3. Mobile Sidebar Toggle
    const mobileBtn = document.getElementById('mobileSidebarBtn');
    const sidebar = document.getElementById('almaSidebar');
    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('mobile-open');
        });
        document.addEventListener('click', function (e) {
            if (sidebar.classList.contains('mobile-open') && !e.target.closest('#almaSidebar')) {
                sidebar.classList.remove('mobile-open');
            }
        });
    }

    // 4. Modal Open / Close Helpers (syncs custom selects & resets scroll position)
    window.openAlmaModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            window.syncAlmaSelects(modal);
            modal.classList.add('open');
            const body = modal.querySelector('.modal-body');
            if (body) body.scrollTop = 0;
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeAlmaModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            closeAllCustomSelects(null);
            modal.classList.remove('open');
            if (!document.querySelector('.modal-backdrop.open')) {
                document.body.style.overflow = '';
            }
        }
    };

    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            e.preventDefault();
            window.openAlmaModal(openBtn.getAttribute('data-modal-open'));
            return;
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            e.preventDefault();
            const backdrop = closeBtn.closest('.modal-backdrop');
            if (backdrop) {
                closeAllCustomSelects(null);
                backdrop.classList.remove('open');
                if (!document.querySelector('.modal-backdrop.open')) {
                    document.body.style.overflow = '';
                }
            }
            return;
        }

        if (e.target.classList.contains('modal-backdrop')) {
            closeAllCustomSelects(null);
            e.target.classList.remove('open');
            if (!document.querySelector('.modal-backdrop.open')) {
                document.body.style.overflow = '';
            }
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllCustomSelects(null);
            document.querySelectorAll('.modal-backdrop.open').forEach(function (m) {
                m.classList.remove('open');
            });
            document.body.style.overflow = '';
        }
    });

    // 5. Tabs Switching
    document.querySelectorAll('[data-tab-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = btn.getAttribute('data-tab-group') || 'default';
            const target = btn.getAttribute('data-tab-target');

            document.querySelectorAll('[data-tab-group="' + group + '"]').forEach(function (b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');

            document.querySelectorAll('[data-tab-pane-group="' + group + '"]').forEach(function (p) {
                p.classList.toggle('active', p.id === target);
            });
        });
    });

    // 6. Auto-dismiss Flash Toasts
    document.querySelectorAll('.alma-toast').forEach(function (toast) {
        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-6px)';
            toast.style.transition = 'all 0.25s ease';
            setTimeout(function () {
                toast.remove();
            }, 260);
        }, 5000);
    });

    // 7. Live Table Search Filter
    document.querySelectorAll('[data-table-search]').forEach(function (input) {
        const tableId = input.getAttribute('data-table-search');
        const table = document.getElementById(tableId);
        if (!table) return;

        input.addEventListener('input', function () {
            const q = input.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr[data-searchable]');
            let visible = 0;
            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                const show = q === '' || text.indexOf(q) !== -1;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            const emptyRow = table.querySelector('tbody tr.empty-search-row');
            if (emptyRow) {
                emptyRow.style.display = visible === 0 ? '' : 'none';
            }
        });
    });
})();
