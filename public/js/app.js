// Callback dijalankan setelah struktur HTML selesai dimuat agar elemen menu dapat ditemukan.
document.addEventListener('DOMContentLoaded', () => {
    const sessionCheckUrl = document.body.dataset.sessionCheck;

    if (sessionCheckUrl) {
        let checkingSession = false;
        const checkAdminSession = async () => {
            if (checkingSession || document.visibilityState === 'hidden') return;
            checkingSession = true;

            try {
                const response = await fetch(sessionCheckUrl, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });

                if (response.redirected || response.url.includes('/admin/login')) {
                    window.location.assign(response.url || '/admin/login');
                }
            } catch (error) {
                // Gangguan jaringan sementara tidak mengeluarkan pengguna dari dashboard.
            } finally {
                checkingSession = false;
            }
        };

        window.setInterval(checkAdminSession, 10000);
        document.addEventListener('visibilitychange', checkAdminSession);
    }

    const confirmDialog = document.querySelector('[data-confirm-dialog]');
    const confirmMessage = document.querySelector('[data-confirm-message]');
    const confirmCancel = document.querySelector('[data-confirm-cancel]');
    const confirmAccept = document.querySelector('[data-confirm-accept]');
    let pendingConfirmation = null;
    let skipNextConfirmation = false;

    const closeConfirmDialog = (restoreFocus = true) => {
        if (!confirmDialog) return;
        confirmDialog.hidden = true;
        document.body.classList.remove('has-confirm-dialog');
        if (restoreFocus) pendingConfirmation?.submitter?.focus();
        pendingConfirmation = null;
    };

    document.addEventListener('submit', (event) => {
        const form = event.target;
        const message = event.submitter?.dataset.confirm || form.dataset.confirm;
        if (!message || !confirmDialog || !confirmMessage) return;
        if (skipNextConfirmation) {
            skipNextConfirmation = false;
            return;
        }

        event.preventDefault();
        pendingConfirmation = { form, submitter: event.submitter };
        confirmMessage.textContent = message;
        confirmDialog.hidden = false;
        document.body.classList.add('has-confirm-dialog');
        confirmCancel?.focus();
    }, true);

    confirmCancel?.addEventListener('click', () => closeConfirmDialog());
    confirmDialog?.addEventListener('click', (event) => {
        if (event.target === confirmDialog) closeConfirmDialog();
    });
    document.addEventListener('keydown', (event) => {
        if (!confirmDialog || confirmDialog.hidden) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeConfirmDialog();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = [confirmCancel, confirmAccept].filter(Boolean);
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    confirmAccept?.addEventListener('click', () => {
        if (!pendingConfirmation) return;
        const { form, submitter } = pendingConfirmation;
        closeConfirmDialog(false);
        skipNextConfirmation = true;

        if (typeof form.requestSubmit === 'function') {
            submitter ? form.requestSubmit(submitter) : form.requestSubmit();
            skipNextConfirmation = false;
        } else {
            skipNextConfirmation = false;
            form.submit();
        }
    });

    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');

    if (toggle && menu) {
        // Callback membuka/menutup menu dan memperbarui status aksesibilitas tombol.
        toggle.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    const scrollNavLinks = Array.from(document.querySelectorAll('[data-scroll-nav]'));
    const anchorSections = Array.from(document.querySelectorAll('.home-anchor-section[id]'));

    if (scrollNavLinks.length > 0 && anchorSections.length > 0) {
        const setActiveNav = (activeId) => {
            scrollNavLinks.forEach((link) => {
                link.classList.toggle('is-pill-active', link.dataset.scrollNav === activeId);
            });
        };

        scrollNavLinks.forEach((link) => {
            link.addEventListener('click', () => {
                setActiveNav(link.dataset.scrollNav || 'beranda');
                if (menu && toggle && menu.classList.contains('is-open')) {
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });

        const observer = new IntersectionObserver((entries) => {
            const visible = entries
                .filter((entry) => entry.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

            if (visible?.target?.id) {
                setActiveNav(visible.target.id);
            }
        }, {
            rootMargin: '-25% 0px -55% 0px',
            threshold: [0.1, 0.35, 0.6],
        });

        anchorSections.forEach((section) => observer.observe(section));
    }

    const dropdown = document.querySelector('[data-nav-dropdown]');
    const dropdownToggle = document.querySelector('[data-nav-dropdown-toggle]');
    const dropdownMenu = document.querySelector('[data-nav-dropdown-menu]');

    if (dropdown && dropdownToggle && dropdownMenu) {
        const setDropdownOpen = (open) => {
            dropdownMenu.hidden = !open;
            dropdownToggle.setAttribute('aria-expanded', String(open));
        };

        dropdownToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            setDropdownOpen(dropdownMenu.hidden);
        });

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                setDropdownOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setDropdownOpen(false);
            }
        });
    }

    const modeBar = document.querySelector('[data-admin-mode-bar]');
    const floatingBar = document.querySelector('[data-admin-mode-floating]');
    const hideBtn = document.querySelector('[data-admin-bar-hide]');
    const showBtn = document.querySelector('[data-admin-bar-show]');

    if (modeBar && floatingBar) {
        const storageKey = 'portal_admin_mode_bar_hidden';

        const setBarHidden = (hidden) => {
            modeBar.hidden = hidden;
            floatingBar.hidden = !hidden;
            try {
                sessionStorage.setItem(storageKey, hidden ? '1' : '0');
            } catch (e) {
                // Abaikan jika sessionStorage tidak tersedia di browser.
            }
        };

        try {
            if (sessionStorage.getItem(storageKey) === '1') {
                setBarHidden(true);
            }
        } catch (e) {
            // Abaikan jika sessionStorage tidak tersedia.
        }

        hideBtn?.addEventListener('click', () => setBarHidden(true));
        showBtn?.addEventListener('click', () => setBarHidden(false));
    }

    const popupAlert = document.querySelector('[data-popup-alert]');
    const popupClose = document.querySelector('[data-popup-alert-close]');

    if (popupAlert) {
        let hideTimer;

        const closePopupAlert = () => {
            if (popupAlert.hidden || popupAlert.classList.contains('is-closing')) {
                return;
            }
            popupAlert.classList.add('is-closing');
            window.setTimeout(() => {
                popupAlert.hidden = true;
            }, 200);
        };

        const startHideTimer = () => {
            window.clearTimeout(hideTimer);
            hideTimer = window.setTimeout(closePopupAlert, 5000);
        };

        startHideTimer();

        popupAlert.addEventListener('mouseenter', () => window.clearTimeout(hideTimer));
        popupAlert.addEventListener('mouseleave', startHideTimer);
        popupClose?.addEventListener('click', closePopupAlert);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closePopupAlert();
            }
        });
    }

    const carousel = document.querySelector('[data-featured-carousel]');

    if (carousel) {
        const track = carousel.querySelector('[data-carousel-track]');
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        const counter = carousel.querySelector('[data-carousel-counter]');

        if (track && slides.length > 1) {
            let currentIndex = 0;
            let autoTimer;
            let touchStartX = null;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const updateCarousel = (targetIndex) => {
                currentIndex = (targetIndex + slides.length) % slides.length;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;

                slides.forEach((slide, index) => {
                    const isActive = index === currentIndex;
                    slide.setAttribute('aria-hidden', String(!isActive));
                    slide.querySelectorAll('a, button').forEach((focusable) => {
                        focusable.setAttribute('tabindex', isActive ? '0' : '-1');
                    });
                });

                dots.forEach((dot, index) => {
                    const isActive = index === currentIndex;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-pressed', String(isActive));
                });

                if (counter) {
                    counter.textContent = `${currentIndex + 1} / ${slides.length}`;
                }
            };

            const startAutoPlay = () => {
                if (reduceMotion) {
                    return;
                }
                window.clearInterval(autoTimer);
                autoTimer = window.setInterval(() => updateCarousel(currentIndex + 1), 6000);
            };

            const stopAutoPlay = () => {
                window.clearInterval(autoTimer);
            };

            prevBtn?.addEventListener('click', () => {
                updateCarousel(currentIndex - 1);
                startAutoPlay();
            });

            nextBtn?.addEventListener('click', () => {
                updateCarousel(currentIndex + 1);
                startAutoPlay();
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const index = Number(dot.dataset.carouselDot || 0);
                    updateCarousel(index);
                    startAutoPlay();
                });
            });

            carousel.addEventListener('mouseenter', stopAutoPlay);
            carousel.addEventListener('mouseleave', startAutoPlay);
            carousel.addEventListener('focusin', stopAutoPlay);
            carousel.addEventListener('focusout', startAutoPlay);

            carousel.addEventListener('touchstart', (event) => {
                touchStartX = event.touches[0]?.clientX ?? null;
            }, { passive: true });

            carousel.addEventListener('touchend', (event) => {
                if (touchStartX === null) {
                    return;
                }
                const touchEndX = event.changedTouches[0]?.clientX ?? touchStartX;
                const diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 40) {
                    updateCarousel(diff > 0 ? currentIndex + 1 : currentIndex - 1);
                    startAutoPlay();
                }
                touchStartX = null;
            }, { passive: true });

            startAutoPlay();
        }
    }

    document.querySelectorAll('[data-auto-submit]').forEach((control) => {
        control.addEventListener('change', () => {
            if (!control.form) return;
            if (typeof control.form.requestSubmit === 'function') {
                control.form.requestSubmit();
            } else {
                control.form.submit();
            }
        });
    });

    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterPanel = document.querySelector('[data-filter-panel]');

    if (filterToggle && filterPanel) {
        const setFilterPanelOpen = (open) => {
            filterPanel.classList.toggle('is-open', open);
            filterPanel.setAttribute('aria-hidden', String(!open));
            if (open) {
                filterPanel.removeAttribute('inert');
            } else {
                filterPanel.setAttribute('inert', '');
            }
            filterToggle.setAttribute('aria-expanded', String(open));
            filterToggle.classList.toggle('is-active', open);
        };

        filterToggle.addEventListener('click', () => {
            const willOpen = !filterPanel.classList.contains('is-open');
            setFilterPanelOpen(willOpen);
        });
    }

    const readMoreToggle = document.querySelector('[data-read-more-toggle]');
    const readMoreContent = document.querySelector('[data-read-more-content]');

    if (readMoreToggle && readMoreContent) {
        readMoreToggle.addEventListener('click', () => {
            const willOpen = readMoreContent.hidden;
            readMoreContent.hidden = !willOpen;
            readMoreToggle.setAttribute('aria-expanded', String(willOpen));
            readMoreToggle.textContent = willOpen ? 'sembunyikan' : 'selengkapnya';
        });
    }

    document.querySelectorAll('[data-copy-link]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-copy-link');
            const label = button.querySelector('[data-copy-label]');
            if (!url) {
                return;
            }
            try {
                await navigator.clipboard.writeText(url);
                button.classList.add('is-copied');
                if (label) {
                    label.textContent = 'Disalin';
                }
                window.setTimeout(() => {
                    button.classList.remove('is-copied');
                    if (label) {
                        label.textContent = 'Bagikan';
                    }
                }, 2000);
            } catch (e) {
                // Abaikan jika clipboard tidak diizinkan browser.
            }
        });
    });

    const coverInput = document.querySelector('[data-cover-input]');
    const coverPreviewBox = document.querySelector('[data-cover-preview-box]');
    const coverPreviewImg = document.querySelector('[data-cover-preview-img]');
    const coverModeInputs = Array.from(document.querySelectorAll('[data-cover-mode-input]'));
    const gallerySortList = document.querySelector('[data-gallery-sort-list]');
    const galleryDropHint = document.querySelector('[data-gallery-drop-hint]');
    const galleryDropZone = document.querySelector('[data-gallery-drop-zone]');

    if (coverInput && coverPreviewBox && coverPreviewImg && gallerySortList && galleryDropZone) {
        let draggedGalleryItem = null;
        const objectUrls = new Set();

        const syncCoverPreviewMode = () => {
            const selected = coverModeInputs.find((input) => input.checked)?.value ?? 'original';
            coverPreviewImg.classList.toggle('is-full', selected === 'full');
            coverPreviewImg.classList.toggle('is-original', selected !== 'full');
        };

        coverModeInputs.forEach((input) => {
            input.addEventListener('change', syncCoverPreviewMode);
        });

        const syncGalleryOrder = () => {
            const galleryItems = Array.from(gallerySortList.querySelectorAll('[data-gallery-item]'));
            const newItems = Array.from(gallerySortList.querySelectorAll('[data-gallery-kind="new"]'));
            const transfer = new DataTransfer();

            newItems.forEach((item, index) => {
                transfer.items.add(item._galleryFile);
                item.querySelector('[data-gallery-order]').value = `new:${index}`;
            });

            coverInput.files = transfer.files;
            const firstImage = gallerySortList.querySelector('[data-gallery-item] img');
            const originalSrc = coverPreviewImg.dataset.originalSrc || '';
            if (galleryDropHint) galleryDropHint.hidden = galleryItems.length > 0;
            gallerySortList.hidden = false;

            if (firstImage) {
                coverPreviewImg.src = firstImage.src;
                coverPreviewBox.hidden = false;
                gallerySortList.hidden = false;
            } else if (originalSrc) {
                coverPreviewImg.src = originalSrc;
                coverPreviewBox.hidden = false;
                gallerySortList.hidden = true;
            } else {
                coverPreviewImg.removeAttribute('src');
                coverPreviewBox.hidden = true;
            }

            syncCoverPreviewMode();
        };

        const makeNewGalleryItem = (file) => {
            const item = document.createElement('div');
            item.className = 'existing-gallery-item gallery-sort-item';
            item.dataset.galleryItem = '';
            item.dataset.galleryKind = 'new';
            item.draggable = true;
            item.title = 'Seret untuk mengubah urutan';
            item._galleryFile = file;

            const image = document.createElement('img');
            const objectUrl = URL.createObjectURL(file);
            objectUrls.add(objectUrl);
            image.src = objectUrl;
            image.alt = file.name;

            const order = document.createElement('input');
            order.type = 'hidden';
            order.name = 'gallery_order[]';
            order.dataset.galleryOrder = '';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'existing-gallery-remove gallery-new-remove';
            remove.textContent = 'Hapus';
            remove.setAttribute('aria-label', `Hapus ${file.name}`);
            remove.addEventListener('click', () => {
                item.remove();
                syncGalleryOrder();
            });

            item.append(image, order, remove);
            return item;
        };

        gallerySortList.addEventListener('dragstart', (event) => {
            const item = event.target.closest('[data-gallery-item]');
            if (!item) return;
            draggedGalleryItem = item;
            item.classList.add('is-dragging');
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', 'gallery-item');
        });

        gallerySortList.addEventListener('dragover', (event) => {
            if (!draggedGalleryItem) return;
            event.preventDefault();
            const target = event.target.closest('[data-gallery-item]');
            if (!target || target === draggedGalleryItem) return;

            const bounds = target.getBoundingClientRect();
            const horizontal = Math.abs(event.clientX - (bounds.left + bounds.width / 2)) > Math.abs(event.clientY - (bounds.top + bounds.height / 2));
            const before = horizontal
                ? event.clientX < bounds.left + bounds.width / 2
                : event.clientY < bounds.top + bounds.height / 2;
            gallerySortList.insertBefore(draggedGalleryItem, before ? target : target.nextElementSibling);
        });

        const addDroppedFiles = (files) => {
            const transfer = new DataTransfer();
            [...Array.from(coverInput.files || []), ...Array.from(files)]
                .filter((file) => /image\/(jpeg|png|webp)/.test(file.type))
                .slice(0, 5)
                .forEach((file) => transfer.items.add(file));
            coverInput.files = transfer.files;
            coverInput.dispatchEvent(new Event('change', { bubbles: true }));
        };

        galleryDropZone.addEventListener('dragover', (event) => {
            if (!Array.from(event.dataTransfer.types).includes('Files')) return;
            event.preventDefault();
            galleryDropZone.classList.add('is-file-dragover');
            event.dataTransfer.dropEffect = 'copy';
        });

        galleryDropZone.addEventListener('dragleave', (event) => {
            if (!galleryDropZone.contains(event.relatedTarget)) galleryDropZone.classList.remove('is-file-dragover');
        });

        galleryDropZone.addEventListener('drop', (event) => {
            galleryDropZone.classList.remove('is-file-dragover');
            if (!event.dataTransfer.files.length) return;
            event.preventDefault();
            addDroppedFiles(event.dataTransfer.files);
        });

        gallerySortList.addEventListener('dragend', () => {
            if (draggedGalleryItem) draggedGalleryItem.classList.remove('is-dragging');
            draggedGalleryItem = null;
            syncGalleryOrder();
        });

        coverInput.addEventListener('change', () => {
            gallerySortList.querySelectorAll('[data-gallery-kind="new"]').forEach((item) => item.remove());
            objectUrls.forEach((url) => URL.revokeObjectURL(url));
            objectUrls.clear();

            Array.from(coverInput.files || []).slice(0, 5).forEach((file) => {
                gallerySortList.appendChild(makeNewGalleryItem(file));
            });
            syncGalleryOrder();
        });

        syncGalleryOrder();
        syncCoverPreviewMode();
    }

    const articleCarousel = document.querySelector('[data-article-carousel]');

    if (articleCarousel) {
        const track = articleCarousel.querySelector('[data-media-track]');
        const slides = Array.from(articleCarousel.querySelectorAll('[data-media-slide]'));
        const prevBtn = articleCarousel.querySelector('[data-media-prev]');
        const nextBtn = articleCarousel.querySelector('[data-media-next]');
        const counter = articleCarousel.querySelector('[data-media-counter]');
        const dots = Array.from(document.querySelectorAll('[data-media-dot]'));

        if (track && slides.length > 1) {
            let current = 0;
            let autoTimer;
            let touchStartX = null;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const goTo = (index) => {
                current = (index + slides.length) % slides.length;
                track.style.transform = `translateX(-${current * 100}%)`;
                if (counter) {
                    counter.textContent = `${current + 1}/${slides.length}`;
                }
                dots.forEach((dot, idx) => {
                    const active = idx === current;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-pressed', String(active));
                });
            };

            const startAuto = () => {
                if (reduceMotion) {
                    return;
                }
                window.clearInterval(autoTimer);
                autoTimer = window.setInterval(() => goTo(current + 1), 4500);
            };

            const stopAuto = () => window.clearInterval(autoTimer);

            prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
            nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goTo(Number(dot.dataset.mediaDot || 0));
                    startAuto();
                });
            });

            articleCarousel.addEventListener('mouseenter', stopAuto);
            articleCarousel.addEventListener('mouseleave', startAuto);
            articleCarousel.addEventListener('touchstart', (e) => {
                touchStartX = e.touches[0]?.clientX ?? null;
            }, { passive: true });
            articleCarousel.addEventListener('touchend', (e) => {
                if (touchStartX === null) {
                    return;
                }
                const diff = touchStartX - (e.changedTouches[0]?.clientX ?? touchStartX);
                if (Math.abs(diff) > 40) {
                    goTo(diff > 0 ? current + 1 : current - 1);
                    startAuto();
                }
                touchStartX = null;
            }, { passive: true });

            startAuto();
        }
    }

    const heroVideo = document.querySelector('[data-hero-video]');
    const heroVolumeBtn = document.querySelector('[data-hero-volume-btn]');

    if (heroVideo && heroVolumeBtn) {
        heroVideo.volume = 0.6;

        heroVolumeBtn.addEventListener('click', () => {
            heroVideo.muted = !heroVideo.muted;
            if (!heroVideo.muted) {
                heroVideo.volume = 0.6;
            }
            const unmuted = !heroVideo.muted;
            heroVolumeBtn.classList.toggle('is-unmuted', unmuted);
            heroVolumeBtn.setAttribute('aria-label', unmuted ? 'Matikan suara' : 'Nyalakan suara');
            heroVolumeBtn.setAttribute('title', unmuted ? 'Matikan suara' : 'Nyalakan suara');
        });
    }

    const bulkForm = document.querySelector('[data-bulk-form]');
    const bulkModeToggle = document.querySelector('[data-bulk-mode-toggle]');
    if (bulkForm) {
        const toolbar = bulkForm.querySelector('[data-bulk-toolbar]');
        const selectAll = bulkForm.querySelector('[data-select-all]');
        const items = Array.from(bulkForm.querySelectorAll('[data-select-item]'));
        const countEl = bulkForm.querySelector('[data-bulk-count]');
        const buttons = Array.from(bulkForm.querySelectorAll('[data-bulk-btn]'));
        const statusSelect = bulkForm.querySelector('[data-bulk-status-select]');
        const applyBtn = bulkForm.querySelector('[data-bulk-apply]');

        const syncBulkState = () => {
            const checkedCount = items.filter((cb) => cb.checked).length;
            if (countEl) {
                countEl.textContent = String(checkedCount);
            }
            buttons.forEach((btn) => {
                btn.disabled = checkedCount === 0;
            });
            if (statusSelect && applyBtn) {
                applyBtn.value = statusSelect.value;
                applyBtn.disabled = checkedCount === 0 || !statusSelect.value;
            }
            if (selectAll && items.length > 0) {
                selectAll.checked = checkedCount === items.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < items.length;
            }
        };

        bulkModeToggle?.addEventListener('click', () => {
            const isSelecting = bulkForm.classList.toggle('is-selecting');
            if (toolbar) {
                toolbar.hidden = !isSelecting;
            }
            bulkModeToggle.textContent = isSelecting ? 'Batal Pilih' : 'Pilih Artikel';
            if (!isSelecting) {
                items.forEach((cb) => {
                    cb.checked = false;
                });
                if (statusSelect) {
                    statusSelect.value = '';
                }
                syncBulkState();
            }
        });

        statusSelect?.addEventListener('change', syncBulkState);

        selectAll?.addEventListener('change', () => {
            items.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            syncBulkState();
        });

        items.forEach((cb) => {
            cb.addEventListener('change', syncBulkState);
        });

        syncBulkState();
    }

    const adminUserDropdown = document.querySelector('[data-admin-user-dropdown]');
    const adminUserToggle = document.querySelector('[data-admin-user-toggle]');
    const adminUserMenu = document.querySelector('[data-admin-user-menu]');

    if (adminUserDropdown && adminUserToggle && adminUserMenu) {
        const setOpen = (open) => {
            adminUserMenu.hidden = !open;
            adminUserToggle.setAttribute('aria-expanded', String(open));
        };

        adminUserToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            setOpen(adminUserMenu.hidden);
        });

        document.addEventListener('click', (event) => {
            if (!adminUserDropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
    }

    // Preferensi aksesibilitas pengguna untuk mengurangi gerakan/animasi.
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let prefersReducedMotion = reducedMotionQuery.matches;
    const handleMotionPreferenceChange = (event) => {
        prefersReducedMotion = event.matches;
        if (prefersReducedMotion) {
            document.querySelectorAll('.reveal-item').forEach((el) => el.classList.add('is-revealed'));
        }
    };
    if (typeof reducedMotionQuery.addEventListener === 'function') {
        reducedMotionQuery.addEventListener('change', handleMotionPreferenceChange);
    }

    // Toast notifikasi ringan yang dapat dipakai ulang.
    let toastTimer;
    const showToast = (message) => {
        if (!message) return;
        let toast = document.querySelector('[data-app-toast]');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'app-toast';
            toast.setAttribute('data-app-toast', '');
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.classList.remove('is-visible');
        // Paksa reflow singkat agar animasi masuk tetap terasa saat dipicu berulang.
        void toast.offsetWidth;
        toast.classList.add('is-visible');

        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 2600);
    };

    // Tombol satu klik Salin Kunci PGP Public Key dengan toast notifikasi.
    document.querySelectorAll('[data-copy-pgp]').forEach((button) => {
        button.addEventListener('click', async () => {
            const container = button.closest('.rfc-preview-box');
            const pgpEl = container?.querySelector('[data-pgp-content]');
            const labelEl = button.querySelector('[data-copy-pgp-label]');
            const pgpText = pgpEl?.textContent ?? '';
            if (!pgpText.trim()) return;

            let copied = false;
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                try {
                    await navigator.clipboard.writeText(pgpText);
                    copied = true;
                } catch (error) {
                    copied = false;
                }
            }

            if (!copied) {
                const textarea = document.createElement('textarea');
                textarea.value = pgpText;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    copied = document.execCommand('copy');
                } catch (error) {
                    copied = false;
                } finally {
                    textarea.remove();
                }
            }

            if (copied) {
                button.classList.add('is-copied');
                if (labelEl) labelEl.textContent = 'Disalin';
                showToast('PGP Key disalin');
                window.setTimeout(() => {
                    button.classList.remove('is-copied');
                    if (labelEl) labelEl.textContent = 'Salin PGP Key';
                }, 2000);
            } else {
                showToast('Gagal menyalin PGP Key');
            }
        });
    });

    // Scroll-Reveal bertahap (stagger) dengan IntersectionObserver.
    const revealSelectors = [
        '#profil .profil-tujuan-card',
        '.article-card',
        '#rfc2350 .rfc-preview-col',
    ];
    let revealObserver = null;

    const initScrollReveal = (root = document) => {
        const targets = Array.from(root.querySelectorAll(revealSelectors.join(', ')))
            .filter((el) => !el.classList.contains('reveal-item'));

        if (targets.length === 0) return;

        // Hitung delay stagger per grup sibling (maksimal 6 langkah agar tetap cepat).
        const groupMap = new Map();
        targets.forEach((el) => {
            const parent = el.parentElement;
            const index = groupMap.get(parent) ?? 0;
            groupMap.set(parent, index + 1);
            el.classList.add('reveal-item');
            el.style.setProperty('--reveal-delay', `${Math.min(index, 6) * 65}ms`);
        });

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            targets.forEach((el) => el.classList.add('is-revealed'));
            return;
        }

        document.documentElement.classList.add('js-reveal-ready');

        if (!revealObserver) {
            revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                });
            }, {
                rootMargin: '0px 0px -32px 0px',
                threshold: 0.08,
            });
        }

        targets.forEach((el) => revealObserver.observe(el));
    };

    initScrollReveal();

    // Animasi Count-Up angka statistik ketika masuk ke layar.
    const countUpElements = Array.from(document.querySelectorAll('[data-count-up]'));
    if (countUpElements.length > 0) {
        const formatNumber = (value, useSeparator) => {
            const rounded = Math.round(value);
            return useSeparator ? new Intl.NumberFormat('id-ID').format(rounded) : String(rounded);
        };

        const runCountUp = (el) => {
            if (el.dataset.countUpDone === '1') return;
            el.dataset.countUpDone = '1';

            const rawTarget = Number(el.dataset.countUp);
            if (!Number.isFinite(rawTarget)) return;

            const originalText = (el.textContent || '').trim();
            const useSeparator = /[.,]/.test(originalText) || rawTarget >= 1000;

            if (prefersReducedMotion || rawTarget === 0) {
                el.textContent = formatNumber(rawTarget, useSeparator);
                return;
            }

            const duration = 850;
            const startTime = performance.now();

            const step = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                // Ease-out cubic agar cepat di awal dan lembut saat berhenti.
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = formatNumber(rawTarget * eased, useSeparator);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = formatNumber(rawTarget, useSeparator);
                }
            };

            el.textContent = formatNumber(0, useSeparator);
            window.requestAnimationFrame(step);
        };

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            countUpElements.forEach(runCountUp);
        } else {
            const countObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    runCountUp(entry.target);
                    obs.unobserve(entry.target);
                });
            }, {
                threshold: 0.25,
            });
            countUpElements.forEach((el) => countObserver.observe(el));
        }
    }

    // Skeleton shimmer + pembaruan AJAX progresif saat mencari/memfilter di /berita.
    const newsResults = document.querySelector('[data-news-results]');
    const skeletonTemplate = document.querySelector('[data-news-skeleton-template]');
    const newsToolbar = document.querySelector('.news-toolbar-wireframe');

    if (newsResults && skeletonTemplate && newsToolbar && window.fetch && window.DOMParser) {
        let activeController = null;

        const showNewsSkeleton = () => {
            newsResults.setAttribute('aria-busy', 'true');
            newsResults.innerHTML = '';
            newsResults.appendChild(skeletonTemplate.content.cloneNode(true));
        };

        const syncNewsToolbarFromDoc = (doc) => {
            const newToolbar = doc.querySelector('.news-toolbar-wireframe');
            if (!newToolbar) return;

            const currentSearchInput = newsToolbar.querySelector('#news-search');
            const newSearchInput = newToolbar.querySelector('#news-search');
            if (currentSearchInput && newSearchInput) {
                currentSearchInput.value = newSearchInput.value;
            }

            const currentSearchForm = newsToolbar.querySelector('.search-form-pill');
            const newSearchForm = newToolbar.querySelector('.search-form-pill');
            if (currentSearchForm && newSearchForm) {
                currentSearchForm.querySelectorAll('input[type="hidden"]').forEach((el) => el.remove());
                newSearchForm.querySelectorAll('input[type="hidden"]').forEach((el) => {
                    currentSearchForm.prepend(el.cloneNode(true));
                });
            }

            const currentFilterLinks = newsToolbar.querySelector('.filter-links');
            const newFilterLinks = newToolbar.querySelector('.filter-links');
            if (currentFilterLinks && newFilterLinks) {
                currentFilterLinks.innerHTML = newFilterLinks.innerHTML;
            }

            const currentSortForm = newsToolbar.querySelector('.sort-control');
            const newSortForm = newToolbar.querySelector('.sort-control');
            if (currentSortForm && newSortForm) {
                currentSortForm.querySelectorAll('input[type="hidden"]').forEach((el) => el.remove());
                newSortForm.querySelectorAll('input[type="hidden"]').forEach((el) => {
                    currentSortForm.prepend(el.cloneNode(true));
                });
                const currentSort = currentSortForm.querySelector('#news-sort');
                const newSort = newSortForm.querySelector('#news-sort');
                if (currentSort && newSort) {
                    currentSort.value = newSort.value;
                }
            }
        };

        const loadNewsUrl = async (rawUrl, { pushHistory = true } = {}) => {
            let targetUrl;
            try {
                targetUrl = new URL(rawUrl, window.location.origin);
            } catch (e) {
                window.location.assign(rawUrl);
                return;
            }

            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            showNewsSkeleton();

            try {
                const response = await fetch(targetUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: activeController.signal,
                });

                if (!response.ok) {
                    window.location.assign(targetUrl.toString());
                    return;
                }

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const freshResults = doc.querySelector('[data-news-results]');

                if (!freshResults) {
                    window.location.assign(targetUrl.toString());
                    return;
                }

                syncNewsToolbarFromDoc(doc);
                newsResults.innerHTML = freshResults.innerHTML;
                newsResults.setAttribute('aria-busy', 'false');
                initScrollReveal(newsResults);

                if (pushHistory) {
                    window.history.pushState({ newsAjax: true }, '', targetUrl.toString());
                }
            } catch (error) {
                if (error.name === 'AbortError') return;
                window.location.assign(targetUrl.toString());
            }
        };

        newsToolbar.addEventListener('submit', (event) => {
            const form = event.target.closest('[data-news-ajax-form]');
            if (!form) return;
            event.preventDefault();
            const params = new URLSearchParams(new FormData(form));
            const url = new URL(form.action, window.location.origin);
            url.search = params.toString();
            loadNewsUrl(url.toString());
        });

        document.addEventListener('click', (event) => {
            const ajaxLink = event.target.closest('[data-news-ajax-link], [data-news-results] .pagination-wrap a');
            if (!ajaxLink) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || ajaxLink.target === '_blank') return;
            const href = ajaxLink.getAttribute('href');
            if (!href) return;
            event.preventDefault();
            loadNewsUrl(href);
        });

        window.addEventListener('popstate', () => {
            loadNewsUrl(window.location.href, { pushHistory: false });
        });
    }
});
