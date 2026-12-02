document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Toast notification
    window.ptlToast = (message) => {
        let toast = document.getElementById('ptlToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'ptlToast';
            toast.className = 'ptl-toast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(window.__ptlToastTimer);
        window.__ptlToastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
    };

    // 1. Hero Carousel (Desktop Transform + Mobile Touch Scroll-Snap)
    const heroTrack = document.getElementById('ptlHeroTrack');
    if (heroTrack) {
        const slides = Array.from(heroTrack.querySelectorAll('.ptl-hero-slide'));
        const dots = document.querySelectorAll('.ptl-hero-dot');
        let current = 0;
        let timer = null;
        const isMobileHero = () => window.innerWidth <= 1024;

        const updateDots = (idx) => {
            current = idx;
            dots.forEach((d, i) => d.classList.toggle('active', i === current));
        };

        const goTo = (index) => {
            if (!slides.length) return;
            const targetIdx = (index + slides.length) % slides.length;
            updateDots(targetIdx);
            if (isMobileHero()) {
                const targetSlide = slides[targetIdx];
                if (targetSlide) {
                    heroTrack.scrollTo({ left: Math.max(0, targetSlide.offsetLeft - 12), behavior: 'smooth' });
                }
            } else {
                heroTrack.style.transform = `translateX(-${targetIdx * 100}%)`;
            }
        };

        const startAuto = () => {
            clearInterval(timer);
            timer = setInterval(() => goTo(current + 1), 5000);
        };

        heroTrack.addEventListener('scroll', () => {
            if (!isMobileHero() || !slides.length) return;
            const slideWidth = slides[0].getBoundingClientRect().width + 10;
            const idx = Math.min(slides.length - 1, Math.max(0, Math.round(heroTrack.scrollLeft / Math.max(1, slideWidth))));
            if (idx !== current) updateDots(idx);
        }, { passive: true });

        document.getElementById('ptlHeroPrev')?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
        document.getElementById('ptlHeroNext')?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
        dots.forEach((dot, idx) => dot.addEventListener('click', () => { goTo(idx); startAuto(); }));
        startAuto();
    }

    // 2. Exact One-Card-At-A-Time Horizontal Sliders (Story Strip, Just In, Brands You Love, Fresh Finds, Best Sellers, Microsites)
    document.querySelectorAll('[data-scroll-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-scroll-target');
            const dir = Number(btn.getAttribute('data-scroll-dir') || 1);
            const track = document.getElementById(targetId);
            if (!track) return;

            const visibleItems = Array.from(track.children).filter(
                (el) => window.getComputedStyle(el).display !== 'none'
            );
            if (!visibleItems.length) return;

            const style = window.getComputedStyle(track);
            const gap = parseFloat(style.columnGap || style.gap || '0') || 0;
            const firstItem = visibleItems[0];
            const cardStep = Math.round(firstItem.getBoundingClientRect().width + gap);
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);

            // Find the current snapped card index based on scrollLeft
            const currentIndex = Math.round(track.scrollLeft / Math.max(1, cardStep));
            let targetLeft = (currentIndex + dir) * cardStep;

            if (dir > 0) {
                if (track.scrollLeft >= maxScroll - 4) {
                    targetLeft = 0; // Loop smoothly back to first card
                } else {
                    targetLeft = Math.min(maxScroll, targetLeft);
                }
            } else {
                if (track.scrollLeft <= 4) {
                    targetLeft = maxScroll; // Loop smoothly to last card
                } else {
                    targetLeft = Math.max(0, targetLeft);
                }
            }

            track.scrollTo({ left: targetLeft, behavior: 'smooth' });
        });
    });

    // 3. Season's Standout Looks 5-Card Interactive Coverflow Slider
    const standoutStage = document.getElementById('ptlStandoutStage');
    const standoutDataEl = document.getElementById('ptlStandoutData');
    if (standoutStage && standoutDataEl) {
        const items = JSON.parse(standoutDataEl.textContent || '[]');
        let centerIdx = 2 % Math.max(1, items.length);

        const renderCoverflow = () => {
            if (!items.length) return;
            const offsets = [-2, -1, 0, 1, 2];
            standoutStage.innerHTML = '';

            offsets.forEach((offset) => {
                const idx = (centerIdx + offset + items.length * 10) % items.length;
                const item = items[idx];
                const slotClass = offset === 0 ? 'pos-center' : (Math.abs(offset) === 1 ? 'pos-inner' : 'pos-outer');

                const el = document.createElement('div');
                el.className = `ptl-standout-slot ${slotClass}`;
                el.innerHTML = `
                    <img src="${item.image}" alt="${item.title}">
                    <a href="${item.url}" class="ptl-standout-shop-pill" onclick="event.stopPropagation()">
                        <span>🛍</span> <span>${item.cta || 'Shop All'}</span>
                    </a>
                `;
                el.addEventListener('click', () => {
                    if (offset === 0) {
                        window.location.href = item.url;
                    } else {
                        centerIdx = idx;
                        renderCoverflow();
                    }
                });
                standoutStage.appendChild(el);
            });
        };

        document.getElementById('ptlStandoutPrev')?.addEventListener('click', () => {
            centerIdx = (centerIdx - 1 + items.length) % items.length;
            renderCoverflow();
        });
        document.getElementById('ptlStandoutNext')?.addEventListener('click', () => {
            centerIdx = (centerIdx + 1) % items.length;
            renderCoverflow();
        });
        renderCoverflow();
    }

    // 4. Just In Gender Filter Tabs
    const justInTabs = document.querySelectorAll('[data-justin-tab]');
    const justInCards = document.querySelectorAll('[data-justin-card]');
    justInTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const gender = tab.getAttribute('data-justin-tab');
            justInTabs.forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            justInCards.forEach((card) => {
                const cardGender = card.getAttribute('data-justin-card');
                card.style.display = (gender === 'All' || cardGender === gender) ? 'flex' : 'none';
            });
            const track = document.getElementById('ptlJustInTrack');
            if (track) track.scrollTo({ left: 0, behavior: 'smooth' });
        });
    });

    // 5. Instore Tooltip Dismiss
    const instoreTip = document.getElementById('ptlInstoreTooltip');
    if (instoreTip) {
        if (sessionStorage.getItem('ptl_tip_closed') === '1') {
            instoreTip.style.display = 'none';
        }
        instoreTip.querySelector('.ptl-tooltip-close')?.addEventListener('click', () => {
            instoreTip.style.display = 'none';
            sessionStorage.setItem('ptl_tip_closed', '1');
        });
    }

    // 6. Mobile Navigation Drawer
    const drawer = document.getElementById('ptlMobileDrawer');
    const drawerOverlay = document.getElementById('ptlDrawerOverlay');
    const toggleDrawer = (open) => {
        drawer?.classList.toggle('open', open);
        drawerOverlay?.classList.toggle('open', open);
    };
    document.getElementById('ptlMobileMenuOpen')?.addEventListener('click', () => toggleDrawer(true));
    document.getElementById('ptlMobileMenuClose')?.addEventListener('click', () => toggleDrawer(false));
    drawerOverlay?.addEventListener('click', () => toggleDrawer(false));

    document.querySelectorAll('.ptl-drawer-cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const sub = btn.nextElementSibling;
            if (sub) sub.classList.toggle('open');
        });
    });

    // 7. Modals
    window.ptlOpenModal = (id) => document.getElementById(id)?.classList.add('open');
    window.ptlCloseModal = (id) => document.getElementById(id)?.classList.remove('open');

    document.querySelectorAll('[data-open-modal]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            window.ptlOpenModal(el.getAttribute('data-open-modal'));
        });
    });
    document.querySelectorAll('[data-close-modal]').forEach((el) => {
        el.addEventListener('click', () => window.ptlCloseModal(el.getAttribute('data-close-modal')));
    });
    document.querySelectorAll('.ptl-modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    // 8. Wishlist AJAX Toggle
    document.querySelectorAll('[data-wishlist-toggle]').forEach((btn) => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const url = btn.getAttribute('data-wishlist-toggle');
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (data.ok) {
                    btn.classList.toggle('active', data.added);
                    const svg = btn.querySelector('svg');
                    if (svg) svg.setAttribute('fill', data.added ? 'currentColor' : 'none');
                    document.querySelectorAll('.js-wishlist-count').forEach((b) => {
                        b.textContent = data.wishlist_count;
                        b.style.display = data.wishlist_count > 0 ? 'inline-flex' : 'none';
                    });
                    window.ptlToast(data.message);
                }
            } catch (err) {
                console.error(err);
            }
        });
    });

    // 9. Video Banner Play/Mute Controls (Desktop Only — Avoids Mobile Bandwidth Waste)
    const videoEl = document.getElementById('ptlCampaignVideo');
    const playBtn = document.getElementById('ptlVideoPlayToggle');
    if (videoEl) {
        if (window.innerWidth > 1024) {
            videoEl.preload = 'metadata';
            videoEl.play?.().catch(() => {});
        }
        playBtn?.addEventListener('click', () => {
            if (videoEl.paused) {
                videoEl.play();
                playBtn.innerHTML = '❚❚';
                playBtn.style.opacity = '0.35';
            } else {
                videoEl.pause();
                playBtn.innerHTML = '▶';
                playBtn.style.opacity = '1';
            }
        });
        document.getElementById('ptlVideoMuteToggle')?.addEventListener('click', () => {
            videoEl.muted = !videoEl.muted;
            window.ptlToast(videoEl.muted ? 'Video muted' : 'Video unmuted');
        });
    }

    // 10. Footer Teal Sitemap Toggle
    const sitemapToggle = document.getElementById('ptlSitemapToggle');
    const sitemapBody = document.getElementById('ptlSitemapBody');
    sitemapToggle?.addEventListener('click', () => {
        const isHidden = sitemapBody.style.display === 'none';
        sitemapBody.style.display = isHidden ? 'block' : 'none';
        sitemapToggle.querySelector('span:last-child').textContent = isHidden ? '−' : '+';
    });

    // 11. Floating Chatbot
    const chatFab = document.getElementById('ptlChatFab');
    const chatBox = document.getElementById('ptlChatBox');
    chatFab?.addEventListener('click', () => chatBox?.classList.toggle('open'));
    document.getElementById('ptlChatClose')?.addEventListener('click', () => chatBox?.classList.remove('open'));

    // 12. Copy Coupon Code
    document.querySelectorAll('[data-copy-code]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const code = btn.getAttribute('data-copy-code');
            navigator.clipboard?.writeText(code);
            window.ptlToast(`Coupon code ${code} copied!`);
        });
    });

    // 13. Pincode Checker
    const pincodeForm = document.getElementById('ptlPincodeForm');
    pincodeForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pin = document.getElementById('ptlPincodeInput')?.value || '';
        const out = document.getElementById('ptlPincodeResult');
        const res = await fetch(`/api/check-pincode?pincode=${encodeURIComponent(pin)}`);
        const data = await res.json();
        if (out) {
            out.style.display = 'block';
            if (data.ok) {
                out.innerHTML = `<div style="color:#0c6b58;font-weight:600;font-size:12.5px;margin-top:8px;">✓ ${data.delivery_text}<br><span style="color:#555;font-weight:400;">Store Pickup: ${data.pickup_store}</span></div>`;
            } else {
                out.innerHTML = `<div style="color:#b91c1c;font-size:12.5px;margin-top:8px;">${data.message}</div>`;
            }
        }
    });

    // 14. PLP Hover QUICK VIEW Modal
    document.querySelectorAll('[data-quickview-url]').forEach((btn) => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const url = btn.getAttribute('data-quickview-url');
            const modal = document.getElementById('ptlQuickViewModal');
            const body = document.getElementById('ptlQuickViewBody');
            if (!modal || !body) return;
            body.innerHTML = '<div style="padding:40px;text-align:center;color:#666;">Loading product details...</div>';
            modal.classList.add('open');

            try {
                const res = await fetch(url);
                const p = await res.json();
                const imgs = (p.images && p.images.length) ? p.images : [p.image];
                const thumbsHtml = imgs.map((src, i) => `
                    <button type="button" class="ptl-qv-thumb ${i === 0 ? 'active' : ''}"
                            onclick="this.parentElement.querySelectorAll('.ptl-qv-thumb').forEach(b=>b.classList.remove('active'));this.classList.add('active');document.getElementById('ptlQvMainImg').src='${src}';">
                        <img src="${src}" alt="">
                    </button>
                `).join('');

                const sizesHtml = (p.sizes || ['XS', 'S', 'M', 'L', 'XL']).map((sz, i) => `
                    <button type="button" class="ptl-size-btn ${i === 0 ? 'active' : ''}" style="border-radius:999px;min-width:44px;height:40px;"
                            onclick="this.parentElement.querySelectorAll('.ptl-size-btn').forEach(b=>b.classList.remove('active'));this.classList.add('active');document.getElementById('ptlQvSizeInput').value='${sz}';">
                        ${sz}
                    </button>
                `).join('');

                const mrpHtml = p.mrp > p.price ? `<span style="color:#888;text-decoration:line-through;font-size:15px;">₹ ${Math.round(p.mrp)}</span>` : '';
                const offHtml = p.discount > 0 ? `<span style="color:var(--ptl-teal);font-weight:700;font-size:14px;">${p.discount}% OFF</span>` : '';

                body.innerHTML = `
                    <div class="ptl-qv-layout">
                        <div class="ptl-qv-thumbs">${thumbsHtml}</div>
                        <div>
                            <div style="aspect-ratio:2/3;background:#f5f5f5;border-radius:4px;overflow:hidden;">
                                <img id="ptlQvMainImg" src="${imgs[0]}" alt="${p.name}" style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <div style="display:flex;justify-content:space-between;gap:10px;font-size:11.5px;color:#555;margin-top:10px;padding-top:8px;border-top:1px solid #eee;">
                                <span>↺ 30 Days Return</span>
                                <span>🚚 All India Free Shipping above ₹ 999</span>
                            </div>
                        </div>
                        <div style="padding-top:4px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <span style="font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;">${p.brand}</span>
                                <button type="button" onclick="navigator.clipboard?.writeText('${p.url}');ptlToast('Link copied!');" style="background:none;border:none;color:var(--ptl-teal);cursor:pointer;font-size:13px;font-weight:600;">Share ↗</button>
                            </div>
                            <h3 style="font-family:var(--font-serif);font-size:21px;font-weight:500;margin:6px 0 10px;line-height:1.3;">${p.name}</h3>
                            <div style="display:flex;gap:8px;align-items:baseline;">
                                <span style="font-size:22px;font-weight:700;">₹ ${Math.round(p.price)}</span>
                                ${mrpHtml} ${offHtml}
                            </div>
                            <div style="font-size:11.5px;color:#777;margin:2px 0 12px;">Inclusive of all taxes</div>
                            <p style="font-size:13px;color:#555;margin:0 0 16px;line-height:1.5;">${p.description || ''}</p>

                            <form action="/cart/add" method="POST">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="product_id" value="${p.id}">
                                <input type="hidden" name="size" id="ptlQvSizeInput" value="${(p.sizes && p.sizes[0]) || 'M'}">

                                <div style="font-size:12px;font-weight:700;letter-spacing:0.8px;margin-bottom:8px;">SELECT SIZE</div>
                                <div class="ptl-size-box-row" style="margin-bottom:18px;">${sizesHtml}</div>

                                <div style="display:flex;align-items:center;gap:14px;margin-bottom:22px;">
                                    <span style="font-size:12px;font-weight:700;letter-spacing:0.8px;">QUANTITY</span>
                                    <div class="ptl-qv-qty-box">
                                        <button type="button" class="ptl-qv-qty-btn" onclick="const el=document.getElementById('ptlQvQtyInput');el.value=Math.max(1,Number(el.value)-1);">−</button>
                                        <input type="text" id="ptlQvQtyInput" name="quantity" value="1" readonly style="width:26px;text-align:center;border:none;background:transparent;font-weight:700;font-size:14px;">
                                        <button type="button" class="ptl-qv-qty-btn" onclick="const el=document.getElementById('ptlQvQtyInput');el.value=Math.min(10,Number(el.value)+1);">+</button>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:12px;">
                                    <a href="${p.url}" class="ptl-btn-pill ptl-btn-outline" style="padding:11px 14px;font-size:12px;">VIEW DETAILS</a>
                                    <button type="submit" class="ptl-btn-pill" style="padding:11px 14px;font-size:12px;">ADD TO BAG</button>
                                </div>
                            </form>
                        </div>
                    </div>
                `;
            } catch (err) {
                body.innerHTML = '<div style="padding:30px;text-align:center;color:#b91c1c;">Unable to load quick view.</div>';
            }
        });
    });

    // 15. Brand Filter Live Search inside PLP Sidebar
    document.getElementById('ptlBrandSearchInput')?.addEventListener('input', (e) => {
        const q = (e.target.value || '').toLowerCase();
        document.querySelectorAll('[data-brand-option]').forEach((row) => {
            const txt = (row.getAttribute('data-brand-option') || '').toLowerCase();
            row.style.display = txt.includes(q) ? 'flex' : 'none';
        });
    });

    // 16. Quick Add-to-Bag Icon on Product Cards (Mobile & Desktop)
    document.querySelectorAll('[data-quick-bag]').forEach((btn) => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const url = btn.getAttribute('data-quick-bag');
            const productId = btn.getAttribute('data-product-id');
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ product_id: productId, quantity: 1 }),
                });
                const data = await res.json();
                if (data.ok) {
                    document.querySelectorAll('.js-cart-count').forEach((b) => {
                        b.textContent = data.cart_count;
                        b.style.display = data.cart_count > 0 ? 'inline-flex' : 'none';
                    });
                    window.ptlToast(data.message || 'Added to your Pantaloons Bag!');
                }
            } catch (err) {
                console.error(err);
            }
        });
    });

    // 17. Mobile 2-Row Category Grid Progress Indicator Sync
    const storyTrack = document.getElementById('ptlStoryTrack');
    const storyThumb = document.getElementById('ptlStoryProgressThumb');
    if (storyTrack && storyThumb) {
        storyTrack.addEventListener('scroll', () => {
            const max = Math.max(1, storyTrack.scrollWidth - storyTrack.clientWidth);
            const pct = Math.min(1, Math.max(0, storyTrack.scrollLeft / max));
            storyThumb.style.transform = `translateX(${pct * 150}%)`;
        }, { passive: true });
    }

    // 18. Mobile Search Bar Focus Overlay (Video 00:35-00:42)
    const mobileSearchBar = document.getElementById('ptlMobileSearchBar');
    const mobileSearchInput = document.getElementById('ptlMobileSearchInput');
    const mobileSearchTrigger = document.getElementById('ptlMobileSearchTrigger');
    const mobileSearchClose = document.getElementById('ptlMobileSearchClose');
    const mobileSearchBackdrop = document.getElementById('ptlMobileSearchBackdrop');

    const openMobileSearch = (focusInput = true) => {
        if (!mobileSearchBar) return;
        mobileSearchBar.classList.add('is-open', 'is-focused');
        mobileSearchBackdrop?.classList.add('open');
        if (focusInput && mobileSearchInput) {
            setTimeout(() => mobileSearchInput.focus(), 40);
        }
    };

    const closeMobileSearch = () => {
        if (!mobileSearchBar) return;
        mobileSearchBar.classList.remove('is-open', 'is-focused');
        mobileSearchBackdrop?.classList.remove('open');
        mobileSearchInput?.blur();
    };

    mobileSearchTrigger?.addEventListener('click', () => openMobileSearch(true));
    mobileSearchInput?.addEventListener('focus', () => openMobileSearch(false));
    mobileSearchBackdrop?.addEventListener('click', closeMobileSearch);
    mobileSearchClose?.addEventListener('click', () => {
        if (mobileSearchInput && mobileSearchInput.value.trim() !== '') {
            mobileSearchInput.value = '';
            mobileSearchInput.focus();
        } else {
            closeMobileSearch();
        }
    });

    // 19. Mobile PLP Floating Scroll Counter Pill (Video 01:06 & 01:10)
    const plpGrid = document.getElementById('ptlPlpProductGrid');
    const scrollPill = document.getElementById('ptlMobileScrollPill');
    const scrollCountEl = document.getElementById('ptlMobileScrollCount');
    if (plpGrid && scrollPill && scrollCountEl) {
        const total = Number(plpGrid.getAttribute('data-total-count') || 0);
        const cards = Array.from(plpGrid.querySelectorAll('.ptl-product-card'));
        const updateScrollPill = () => {
            if (window.innerWidth > 1024 || total <= 0) {
                scrollPill.classList.remove('show');
                return;
            }
            const y = window.scrollY;
            if (y > 220) {
                let seen = 1;
                const viewportMid = window.innerHeight * 0.55;
                cards.forEach((card, idx) => {
                    if (card.getBoundingClientRect().top <= viewportMid) {
                        seen = idx + 1;
                    }
                });
                scrollCountEl.textContent = `${Math.min(seen, total)}/${total}`;
                scrollPill.classList.add('show');
            } else {
                scrollPill.classList.remove('show');
            }
        };
        window.addEventListener('scroll', updateScrollPill, { passive: true });
    }

    // 20. Mobile PDP Swipeable Gallery <-> Thumbnail Strip Two-Way Sync (Video 01:15-01:26 & 01:40-01:49)
    const pdpGallery = document.getElementById('ptlPdpGallery');
    const pdpThumbs = Array.from(document.querySelectorAll('[data-pdp-thumb]'));
    const pdpCounter = document.getElementById('ptlPdpSlideCounter');
    if (pdpGallery && pdpThumbs.length) {
        const slides = Array.from(pdpGallery.querySelectorAll('[data-pdp-slide]'));
        const totalSlides = slides.length;

        const setActiveThumb = (idx) => {
            pdpThumbs.forEach((btn, i) => {
                const active = i === idx;
                btn.classList.toggle('active', active);
                if (active) {
                    btn.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
                }
            });
            if (pdpCounter) {
                pdpCounter.textContent = `${idx + 1} / ${totalSlides}`;
            }
        };

        pdpThumbs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.getAttribute('data-pdp-thumb') || 0);
                const target = slides[idx];
                if (target) {
                    pdpGallery.scrollTo({ left: Math.max(0, target.offsetLeft - 12), behavior: 'smooth' });
                    setActiveThumb(idx);
                }
            });
        });

        let pdpScrollTick = null;
        pdpGallery.addEventListener('scroll', () => {
            if (window.innerWidth > 1024 || !slides.length) return;
            clearTimeout(pdpScrollTick);
            pdpScrollTick = setTimeout(() => {
                const center = pdpGallery.scrollLeft + pdpGallery.clientWidth * 0.35;
                let closest = 0;
                let minDist = Infinity;
                slides.forEach((slide, idx) => {
                    const dist = Math.abs(slide.offsetLeft - center);
                    if (dist < minDist) {
                        minDist = dist;
                        closest = idx;
                    }
                });
                setActiveThumb(closest);
            }, 60);
        }, { passive: true });
    }
});
